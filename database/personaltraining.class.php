<?php

declare(strict_types=1);

require_once __DIR__ . '/enrollment.class.php';

class PersonalTraining
{
    public static function syncAutomaticStatuses(PDO $db): void
    {
        $stmt = $db->prepare('
            UPDATE personal_training_bookings
            SET status = \'completed\'
            WHERE status IN (\'pending\', \'confirmed\')
              AND end_time <= CURRENT_TIMESTAMP
        ');
        $stmt->execute();
    }

    public static function normalizeDateTimeInput(string $value): string
    {
        return str_replace('T', ' ', trim($value));
    }

    public static function getOpenSlots(PDO $db, int $trainerId): array
    {
        $stmt = $db->prepare('
            SELECT s.id, s.start_time, s.end_time
            FROM trainer_availability_slots s
            WHERE s.trainer_id = ?
              AND s.is_active = 1
              AND s.start_time > CURRENT_TIMESTAMP
              AND NOT EXISTS (
                  SELECT 1 FROM personal_training_bookings b
                  WHERE b.availability_slot_id = s.id
                    AND b.status IN (\'pending\', \'confirmed\')
              )
            ORDER BY s.start_time ASC
        ');
        $stmt->execute(array($trainerId));
        return $stmt->fetchAll();
    }

    public static function getTrainerSlots(PDO $db, int $trainerId): array
    {
        $stmt = $db->prepare('
            SELECT s.id, s.start_time, s.end_time, s.is_active,
                   b.status AS booking_status, member.name AS member_name
            FROM trainer_availability_slots s
            LEFT JOIN personal_training_bookings b ON b.id = (
                SELECT id FROM personal_training_bookings
                WHERE availability_slot_id = s.id
                  AND status IN (\'pending\', \'confirmed\')
                ORDER BY created_at DESC LIMIT 1
            )
            LEFT JOIN users member ON member.id = b.member_id
            WHERE s.trainer_id = ?
            ORDER BY s.start_time DESC
        ');
        $stmt->execute(array($trainerId));
        return $stmt->fetchAll();
    }

    public static function addSlot(PDO $db, int $trainerId, string $startTime, string $endTime): string
    {
        if (strtotime($startTime) <= time() || strtotime($endTime) <= strtotime($startTime)) {
            return 'invalid';
        }

        $stmt = $db->prepare('
            SELECT 1 FROM trainer_availability_slots
            WHERE trainer_id = ? AND is_active = 1
              AND start_time < ? AND end_time > ?
            LIMIT 1
        ');
        $stmt->execute(array($trainerId, $endTime, $startTime));
        if ($stmt->fetch()) {
            return 'availability_conflict';
        }

        $stmt = $db->prepare('
            SELECT 1 FROM class_sessions
            WHERE trainer_id = ? AND status != \'cancelled\'
              AND start_time < ? AND end_time > ?
            LIMIT 1
        ');
        $stmt->execute(array($trainerId, $endTime, $startTime));
        if ($stmt->fetch()) {
            return 'class_conflict';
        }

        $stmt = $db->prepare('
            SELECT 1 FROM personal_training_bookings
            WHERE trainer_id = ? AND status IN (\'pending\', \'confirmed\')
              AND start_time < ? AND end_time > ?
            LIMIT 1
        ');
        $stmt->execute(array($trainerId, $endTime, $startTime));
        if ($stmt->fetch()) {
            return 'booking_conflict';
        }

        $stmt = $db->prepare('
            INSERT INTO trainer_availability_slots (trainer_id, start_time, end_time)
            VALUES (?, ?, ?)
        ');
        $stmt->execute(array($trainerId, $startTime, $endTime));
        return 'created';
    }

    public static function deactivateSlot(PDO $db, int $trainerId, int $slotId): bool
    {
        $stmt = $db->prepare('
            UPDATE trainer_availability_slots
            SET is_active = 0
            WHERE id = ? AND trainer_id = ? AND is_active = 1
              AND NOT EXISTS (
                  SELECT 1 FROM personal_training_bookings b
                  WHERE b.availability_slot_id = trainer_availability_slots.id
                    AND b.status IN (\'pending\', \'confirmed\')
              )
        ');
        $stmt->execute(array($slotId, $trainerId));
        return $stmt->rowCount() === 1;
    }

    public static function bookSlot(PDO $db, int $memberId, int $slotId, ?string $notes): string
    {
        $plan = Enrollment::getActivePlan($db, $memberId);
        if ($plan === null) {
            return 'no_active_plan';
        }

        if ($plan['access_level'] !== 'premium' && $plan['access_level'] !== 'vip') {
            return 'pt_not_in_plan';
        }

        $stmt = $db->prepare('
            SELECT s.trainer_id, s.start_time, s.end_time
            FROM trainer_availability_slots s
            WHERE s.id = ? AND s.is_active = 1 AND s.start_time > CURRENT_TIMESTAMP
              AND NOT EXISTS (
                  SELECT 1 FROM personal_training_bookings b
                  WHERE b.availability_slot_id = s.id
                    AND b.status IN (\'pending\', \'confirmed\')
              )
        ');
        $stmt->execute(array($slotId));
        $slot = $stmt->fetch();
        if (!$slot) {
            return 'unavailable';
        }

        $stmt = $db->prepare('
            SELECT 1 FROM personal_training_bookings
            WHERE member_id = ? AND status IN (\'pending\', \'confirmed\')
              AND start_time < ? AND end_time > ?
            LIMIT 1
        ');
        $stmt->execute(array($memberId, $slot['end_time'], $slot['start_time']));
        if ($stmt->fetch()) {
            return 'member_conflict';
        }

        $stmt = $db->prepare('
            SELECT COUNT(*)
            FROM personal_training_bookings
            WHERE member_id = ?
              AND status IN (\'pending\', \'confirmed\', \'completed\')
              AND strftime(\'%Y-%m\', start_time) = strftime(\'%Y-%m\', ?)
        ');
        $stmt->execute(array($memberId, $slot['start_time']));
        if ((int)$stmt->fetchColumn() >= 1) {
            return 'pt_limit_reached';
        }

        $stmt = $db->prepare('
            INSERT INTO personal_training_bookings
                (member_id, trainer_id, availability_slot_id, start_time, end_time, status, notes)
            VALUES (?, ?, ?, ?, ?, \'pending\', ?)
        ');
        $stmt->execute(array(
            $memberId,
            (int)$slot['trainer_id'],
            $slotId,
            $slot['start_time'],
            $slot['end_time'],
            $notes
        ));
        return 'booked';
    }

    public static function getTrainerBookings(PDO $db, int $trainerId): array
    {
        $stmt = $db->prepare('
            SELECT b.id, b.start_time, b.end_time, b.status, b.notes, member.name AS member_name
            FROM personal_training_bookings b
            JOIN users member ON member.id = b.member_id
            WHERE b.trainer_id = ?
            ORDER BY CASE b.status WHEN \'pending\' THEN 0 WHEN \'confirmed\' THEN 1 ELSE 2 END,
                     b.start_time ASC
        ');
        $stmt->execute(array($trainerId));
        return $stmt->fetchAll();
    }

    public static function getMemberBookingsForWeek(PDO $db, int $memberId, string $weekStart): array
    {
        $weekEnd = date('Y-m-d', strtotime($weekStart . ' +6 days'));
        $stmt = $db->prepare('
            SELECT b.id, b.start_time, b.end_time, b.status, b.notes,
                   u.name AS trainer_name, u.photo AS trainer_photo, u.id AS trainer_id
            FROM personal_training_bookings b
            JOIN users u ON u.id = b.trainer_id
            WHERE b.member_id = ?
              AND b.start_time >= ? AND b.start_time <= ?
              AND b.status IN (\'pending\', \'confirmed\', \'completed\')
            ORDER BY b.start_time ASC
        ');
        $stmt->execute(array($memberId, $weekStart . ' 00:00:00', $weekEnd . ' 23:59:59'));
        return $stmt->fetchAll();
    }

    public static function getMemberBookingsForTrainer(PDO $db, int $memberId, int $trainerId): array
    {
        $stmt = $db->prepare('
            SELECT id, start_time, end_time, status, notes
            FROM personal_training_bookings
            WHERE member_id = ? AND trainer_id = ?
              AND status != \'cancelled\'
            ORDER BY start_time DESC
        ');
        $stmt->execute(array($memberId, $trainerId));
        return $stmt->fetchAll();
    }

    public static function manageTrainerBooking(PDO $db, int $trainerId, int $bookingId, string $newStatus): bool
    {
        $stmt = $db->prepare('
            SELECT status, availability_slot_id
            FROM personal_training_bookings
            WHERE id = ? AND trainer_id = ?
        ');
        $stmt->execute(array($bookingId, $trainerId));
        $booking = $stmt->fetch();
        if (!$booking) {
            return false;
        }

        $allowed = array(
            'pending' => array('confirmed', 'cancelled'),
            'confirmed' => array('completed', 'cancelled'),
        );
        if (!isset($allowed[$booking['status']]) || !in_array($newStatus, $allowed[$booking['status']], true)) {
            return false;
        }

        $stmt = $db->prepare('UPDATE personal_training_bookings SET status = ? WHERE id = ? AND trainer_id = ?');
        $stmt->execute(array($newStatus, $bookingId, $trainerId));

        if ($newStatus === 'cancelled' && $booking['availability_slot_id'] !== null) {
            $stmt = $db->prepare('UPDATE trainer_availability_slots SET is_active = 0 WHERE id = ? AND trainer_id = ?');
            $stmt->execute(array((int)$booking['availability_slot_id'], $trainerId));
        }
        return true;
    }

    public static function cancelMemberBooking(PDO $db, int $memberId, int $bookingId): bool
    {
        $stmt = $db->prepare('
            SELECT availability_slot_id
            FROM personal_training_bookings
            WHERE id = ? AND member_id = ? AND status IN (\'pending\', \'confirmed\')
              AND end_time > CURRENT_TIMESTAMP
        ');
        $stmt->execute(array($bookingId, $memberId));
        $booking = $stmt->fetch();
        if (!$booking) {
            return false;
        }

        $stmt = $db->prepare('
            UPDATE personal_training_bookings
            SET status = \'cancelled\'
            WHERE id = ? AND member_id = ? AND status IN (\'pending\', \'confirmed\')
              AND end_time > CURRENT_TIMESTAMP
        ');
        $stmt->execute(array($bookingId, $memberId));
        $cancelled = $stmt->rowCount() === 1;

        if ($cancelled && $booking['availability_slot_id'] !== null) {
            $stmt = $db->prepare('UPDATE trainer_availability_slots SET is_active = 1 WHERE id = ?');
            $stmt->execute(array((int)$booking['availability_slot_id']));
        }

        return $cancelled;
    }
}
