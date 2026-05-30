<?php

declare(strict_types=1);

class Enrollment
{
    public static function enroll(PDO $db, int $memberId, int $sessionId): string
    {
        $stmt = $db->prepare('
            SELECT status FROM class_enrollments
            WHERE member_id = ? AND class_session_id = ? AND status != \'cancelled\'
        ');
        $stmt->execute(array($memberId, $sessionId));
        $existing = $stmt->fetch();
        if ($existing) return $existing['status'];

        $limit = self::getMemberClassLimit($db, $memberId);
        if ($limit !== null) {
            $used = self::getMonthlyEnrolledCount($db, $memberId);
            if ($used >= $limit) {
                return 'limit_reached';
            }
        }

        $stmt = $db->prepare('
            SELECT cs.capacity, cs.status, cs.start_time,
                   (SELECT COUNT(*) FROM class_enrollments WHERE class_session_id = cs.id AND status = \'enrolled\') AS enrolled
            FROM class_sessions cs WHERE cs.id = ?
        ');
        $stmt->execute(array($sessionId));
        $row = $stmt->fetch();
        if (!$row) return 'error';
        if ($row['status'] !== 'scheduled' || strtotime($row['start_time']) <= time()) return 'error';

        if ((int)$row['enrolled'] < (int)$row['capacity']) {
            $stmt = $db->prepare('INSERT INTO class_enrollments (member_id, class_session_id, status) VALUES (?, ?, \'enrolled\')');
            $stmt->execute(array($memberId, $sessionId));
            return 'enrolled';
        }

        $stmt = $db->prepare('SELECT COUNT(*) FROM class_enrollments WHERE class_session_id = ? AND status = \'waitlist\'');
        $stmt->execute(array($sessionId));
        $pos = (int)$stmt->fetchColumn() + 1;

        $stmt = $db->prepare('INSERT INTO class_enrollments (member_id, class_session_id, status, waitlist_position) VALUES (?, ?, \'waitlist\', ?)');
        $stmt->execute(array($memberId, $sessionId, $pos));
        return 'waitlist';
    }

    public static function cancel(PDO $db, int $memberId, int $sessionId): void
    {
        $stmt = $db->prepare('UPDATE class_enrollments SET status = \'cancelled\' WHERE member_id = ? AND class_session_id = ?');
        $stmt->execute(array($memberId, $sessionId));
    }

    public static function getMemberClassLimit(PDO $db, int $memberId): ?int
    {
        $stmt = $db->prepare('
            SELECT mp.monthly_class_limit
            FROM subscriptions s
            JOIN membership_plans mp ON mp.id = s.membership_plan_id
            WHERE s.member_id = ? AND s.status = \'active\'
              AND s.start_date <= DATE(\'now\') AND s.end_date >= DATE(\'now\')
            ORDER BY mp.monthly_class_limit DESC
            LIMIT 1
        ');
        $stmt->execute(array($memberId));
        $row = $stmt->fetch();
        if (!$row) return null;
        return $row['monthly_class_limit'] !== null ? (int)$row['monthly_class_limit'] : null;
    }

    public static function getMonthlyEnrolledCount(PDO $db, int $memberId): int
    {
        $stmt = $db->prepare('
            SELECT COUNT(*) FROM class_enrollments ce
            JOIN class_sessions cs ON cs.id = ce.class_session_id
            WHERE ce.member_id = ?
              AND ce.status = \'enrolled\'
              AND strftime(\'%Y-%m\', cs.start_time) = strftime(\'%Y-%m\', \'now\')
        ');
        $stmt->execute(array($memberId));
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
}
