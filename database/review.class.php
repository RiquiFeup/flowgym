<?php

declare(strict_types=1);

class Review
{
    public static function save(PDO $db, int $memberId, int $sessionId, int $rating, ?string $comment): void
    {
        $stmt = $db->prepare('SELECT id FROM reviews WHERE member_id = ? AND class_session_id = ?');
        $stmt->execute(array($memberId, $sessionId));
        $existing = $stmt->fetch();

        if ($existing) {
            $stmt = $db->prepare('UPDATE reviews SET rating = ?, comment = ? WHERE member_id = ? AND class_session_id = ?');
            $stmt->execute(array($rating, $comment, $memberId, $sessionId));
        } else {
            $stmt = $db->prepare('INSERT INTO reviews (member_id, class_session_id, rating, comment) VALUES (?, ?, ?, ?)');
            $stmt->execute(array($memberId, $sessionId, $rating, $comment));
        }
    }

    public static function getByMemberAndSession(PDO $db, int $memberId, int $sessionId): ?array
    {
        $stmt = $db->prepare('SELECT rating, comment FROM reviews WHERE member_id = ? AND class_session_id = ?');
        $stmt->execute(array($memberId, $sessionId));
        $row = $stmt->fetch();
        return $row ? array('rating' => (int)$row['rating'], 'comment' => $row['comment']) : null;
    }
}
