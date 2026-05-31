<?php

declare(strict_types=1);

class Enrollment
{
    public static function enroll(PDO $db, int $memberId, int $sessionId): string
    {
        $plan = self::getActivePlan($db, $memberId);
        if ($plan === null) {
            return 'no_active_plan';
        }

        $stmt = $db->prepare('
            SELECT cs.capacity, cs.status, cs.start_time,
                   (SELECT COUNT(*) FROM class_enrollments WHERE class_session_id = cs.id AND status = \'enrolled\') AS enrolled
            FROM class_sessions cs WHERE cs.id = ?
        ');
        $stmt->execute(array($sessionId));
        $session = $stmt->fetch();
        if (!$session) return 'error';
        if ($session['status'] !== 'scheduled' || strtotime($session['start_time']) <= time()) return 'unavailable';

        $stmt = $db->prepare('
            SELECT status FROM class_enrollments
            WHERE member_id = ? AND class_session_id = ?
        ');
        $stmt->execute(array($memberId, $sessionId));
        $existing = $stmt->fetch();
        if ($existing && $existing['status'] !== 'cancelled') return $existing['status'];

        $limit = self::getClassLimitFromPlan($plan);
        if ($limit !== null) {
            $used = self::getMonthlyEnrolledCount($db, $memberId, $session['start_time']);
            if ($used >= $limit) {
                return 'limit_reached';
            }
        }

        if ((int)$session['enrolled'] < (int)$session['capacity']) {
            self::saveEnrollmentStatus($db, $memberId, $sessionId, 'enrolled', null);
            return 'enrolled';
        }

        $stmt = $db->prepare('SELECT COUNT(*) FROM class_enrollments WHERE class_session_id = ? AND status = \'waitlist\'');
        $stmt->execute(array($sessionId));
        $pos = (int)$stmt->fetchColumn() + 1;

        self::saveEnrollmentStatus($db, $memberId, $sessionId, 'waitlist', $pos);
        return 'waitlist';
    }

    public static function cancel(PDO $db, int $memberId, int $sessionId): array
    {
        $stmt = $db->prepare('
            SELECT ce.status, cs.status AS session_status, cs.start_time
            FROM class_enrollments ce
            JOIN class_sessions cs ON cs.id = ce.class_session_id
            WHERE ce.member_id = ? AND ce.class_session_id = ? AND ce.status != \'cancelled\'
        ');
        $stmt->execute(array($memberId, $sessionId));
        $enrollment = $stmt->fetch();

        if (!$enrollment) {
            return array(
                'cancelled' => false,
                'reason' => 'not_found',
                'promoted' => null,
                'spots_left' => self::getSpotsLeft($db, $sessionId),
            );
        }

        if ($enrollment['session_status'] !== 'scheduled' || strtotime($enrollment['start_time']) <= time()) {
            return array(
                'cancelled' => false,
                'reason' => 'class_started',
                'promoted' => null,
                'spots_left' => self::getSpotsLeft($db, $sessionId),
            );
        }

        $previousStatus = $enrollment['status'];

        $stmt = $db->prepare('
            UPDATE class_enrollments
            SET status = \'cancelled\', waitlist_position = NULL
            WHERE member_id = ? AND class_session_id = ? AND status != \'cancelled\'
        ');
        $stmt->execute(array($memberId, $sessionId));
        $cancelled = $stmt->rowCount() === 1;
        $promoted = null;

        if ($cancelled && $previousStatus === 'enrolled') {
            $promotions = self::promoteWaitlist($db, $sessionId, 1);
            $promoted = $promotions[0] ?? null;
        }

        self::reorderWaitlist($db, $sessionId);

        return array(
            'cancelled' => $cancelled,
            'reason' => $cancelled ? null : 'not_found',
            'promoted' => $promoted,
            'spots_left' => self::getSpotsLeft($db, $sessionId),
        );
    }

    public static function getActivePlan(PDO $db, int $memberId): ?array
    {
        $stmt = $db->prepare('
            SELECT mp.id, mp.name, mp.access_level, mp.monthly_class_limit
            FROM subscriptions s
            JOIN membership_plans mp ON mp.id = s.membership_plan_id
            WHERE s.member_id = ? AND s.status = \'active\'
              AND s.start_date <= DATE(\'now\') AND s.end_date >= DATE(\'now\')
            ORDER BY s.end_date DESC, mp.monthly_class_limit DESC
            LIMIT 1
        ');
        $stmt->execute(array($memberId));
        $row = $stmt->fetch();
        if (!$row) return null;
        return array(
            'id' => (int)$row['id'],
            'name' => $row['name'],
            'access_level' => $row['access_level'],
            'monthly_class_limit' => $row['monthly_class_limit'] !== null ? (int)$row['monthly_class_limit'] : null,
        );
    }

    public static function getMemberClassLimit(PDO $db, int $memberId): ?int
    {
        $plan = self::getActivePlan($db, $memberId);
        return $plan !== null ? self::getClassLimitFromPlan($plan) : null;
    }

    public static function getMonthlyEnrolledCount(PDO $db, int $memberId, ?string $monthDate = null): int
    {
        $monthExpr = $monthDate !== null ? strftime('%Y-%m', strtotime($monthDate)) : date('Y-m');
        $stmt = $db->prepare('
            SELECT COUNT(*) FROM class_enrollments ce
            JOIN class_sessions cs ON cs.id = ce.class_session_id
            WHERE ce.member_id = ?
              AND ce.status = \'enrolled\'
              AND strftime(\'%Y-%m\', cs.start_time) = ?
        ');
        $stmt->execute(array($memberId, $monthExpr));
        return (int)$stmt->fetchColumn();
    }

    public static function getStatusForWeek(PDO $db, int $memberId, string $mondayDate): array
    {
        $sundayDate = date('Y-m-d', strtotime($mondayDate . ' +6 days'));
        $stmt = $db->prepare('
            SELECT ce.class_session_id, ce.status
            FROM class_enrollments ce
            JOIN class_sessions cs ON ce.class_session_id = cs.id
            WHERE ce.member_id = ?
              AND cs.start_time >= ? AND cs.start_time <= ?
              AND ce.status != \'cancelled\'
        ');
        $stmt->execute(array($memberId, $mondayDate . ' 00:00:00', $sundayDate . ' 23:59:59'));

        $result = array();
        while ($row = $stmt->fetch()) {
            $result[(int)$row['class_session_id']] = $row['status'];
        }
        return $result;
    }

    public static function getStatusForSession(PDO $db, int $memberId, int $sessionId): ?string
    {
        $stmt = $db->prepare('
            SELECT status FROM class_enrollments
            WHERE member_id = ? AND class_session_id = ? AND status != \'cancelled\'
        ');
        $stmt->execute(array($memberId, $sessionId));
        $row = $stmt->fetch();
        return $row ? $row['status'] : null;
    }

    public static function getSpotsLeft(PDO $db, int $sessionId): int
    {
        $stmt = $db->prepare('
            SELECT cs.capacity - (SELECT COUNT(*) FROM class_enrollments WHERE class_session_id = cs.id AND status = \'enrolled\') AS spots_left
            FROM class_sessions cs WHERE cs.id = ?
        ');
        $stmt->execute(array($sessionId));
        $row = $stmt->fetch();
        return $row ? max(0, (int)$row['spots_left']) : 0;
    }

    public static function promoteWaitlist(PDO $db, int $sessionId, ?int $maxPromotions = null): array
    {
        $promotions = array();
        while (self::getSpotsLeft($db, $sessionId) > 0 && ($maxPromotions === null || count($promotions) < $maxPromotions)) {
            $promoted = self::promoteWaitlistedMember($db, $sessionId);
            if ($promoted === null) {
                break;
            }
            $promotions[] = $promoted;
        }

        self::reorderWaitlist($db, $sessionId);
        return $promotions;
    }

    private static function getClassLimitFromPlan(array $plan): ?int
    {
        return $plan['monthly_class_limit'] !== null ? (int)$plan['monthly_class_limit'] : null;
    }

    private static function saveEnrollmentStatus(PDO $db, int $memberId, int $sessionId, string $status, ?int $waitlistPosition): void
    {
        $stmt = $db->prepare('
            INSERT INTO class_enrollments (member_id, class_session_id, status, waitlist_position, enrolled_at)
            VALUES (?, ?, ?, ?, CURRENT_TIMESTAMP)
            ON CONFLICT(member_id, class_session_id) DO UPDATE SET
                status = excluded.status,
                waitlist_position = excluded.waitlist_position,
                enrolled_at = CURRENT_TIMESTAMP
        ');
        $stmt->execute(array($memberId, $sessionId, $status, $waitlistPosition));
    }

    private static function promoteWaitlistedMember(PDO $db, int $sessionId): ?array
    {
        if (self::getSpotsLeft($db, $sessionId) <= 0) {
            return null;
        }

        $stmt = $db->prepare('
            SELECT ce.member_id, ce.waitlist_position, u.name AS member_name,
                   mp.name AS plan_name, mp.access_level, mp.monthly_class_limit,
                   cs.start_time
            FROM class_enrollments ce
            JOIN users u ON u.id = ce.member_id
            JOIN class_sessions cs ON cs.id = ce.class_session_id
            JOIN subscriptions sub ON sub.id = (
                SELECT id
                FROM subscriptions
                WHERE member_id = ce.member_id
                  AND status = \'active\'
                  AND start_date <= DATE(\'now\')
                  AND end_date >= DATE(\'now\')
                ORDER BY end_date DESC
                LIMIT 1
            )
            JOIN membership_plans mp ON mp.id = sub.membership_plan_id
            WHERE ce.class_session_id = ? AND ce.status = \'waitlist\'
            ORDER BY CASE mp.access_level WHEN \'premium\' THEN 0 WHEN \'vip\' THEN 0 ELSE 1 END,
                     ce.waitlist_position ASC,
                     ce.enrolled_at ASC
        ');
        $stmt->execute(array($sessionId));

        while ($candidate = $stmt->fetch()) {
            $limit = $candidate['monthly_class_limit'] !== null ? (int)$candidate['monthly_class_limit'] : null;
            if ($limit !== null && self::getMonthlyEnrolledCount($db, (int)$candidate['member_id'], $candidate['start_time']) >= $limit) {
                continue;
            }

            $stmtUpdate = $db->prepare('
                UPDATE class_enrollments
                SET status = \'enrolled\', waitlist_position = NULL, enrolled_at = CURRENT_TIMESTAMP
                WHERE member_id = ? AND class_session_id = ? AND status = \'waitlist\'
            ');
            $stmtUpdate->execute(array((int)$candidate['member_id'], $sessionId));
            return array(
                'member_id' => (int)$candidate['member_id'],
                'member_name' => $candidate['member_name'],
                'plan_name' => $candidate['plan_name'],
            );
        }

        return null;
    }

    private static function reorderWaitlist(PDO $db, int $sessionId): void
    {
        $stmt = $db->prepare('
            SELECT id
            FROM class_enrollments
            WHERE class_session_id = ? AND status = \'waitlist\'
            ORDER BY waitlist_position ASC, enrolled_at ASC
        ');
        $stmt->execute(array($sessionId));
        $position = 1;
        while ($row = $stmt->fetch()) {
            $update = $db->prepare('UPDATE class_enrollments SET waitlist_position = ? WHERE id = ?');
            $update->execute(array($position, (int)$row['id']));
            $position++;
        }
    }
}
