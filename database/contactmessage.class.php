<?php

declare(strict_types=1);

class ContactMessage
{
    public int $id;
    public string $name;
    public string $email;
    public ?string $subject;
    public string $message;
    public string $created_at;

    public function __construct(
        int $id,
        string $name,
        string $email,
        ?string $subject,
        string $message,
        string $created_at
    ) {
        $this->id         = $id;
        $this->name       = $name;
        $this->email      = $email;
        $this->subject    = $subject;
        $this->message    = $message;
        $this->created_at = $created_at;
    }

    /**
     * @return ContactMessage[]
     */
    public static function getAll(PDO $db): array
    {
        $stmt = $db->prepare('
            SELECT id, name, email, subject, message, created_at
            FROM contact_messages
            ORDER BY created_at DESC
        ');
        $stmt->execute();

        $messages = [];
        while ($row = $stmt->fetch()) {
            $messages[] = new ContactMessage(
                (int)$row['id'],
                $row['name'],
                $row['email'],
                $row['subject'],
                $row['message'],
                $row['created_at']
            );
        }

        return $messages;
    }

    public static function insert(
        PDO $db,
        string $name,
        string $email,
        ?string $subject,
        string $message
    ): void {
        $stmt = $db->prepare('
            INSERT INTO contact_messages (name, email, subject, message)
            VALUES (?, ?, ?, ?)
        ');
        $stmt->execute(array($name, $email, $subject, $message));
    }

    /**
     * Returns this message as an associative array for JSON serialization.
     */
    public function toArray(): array
    {
        return array(
            'id'         => $this->id,
            'created_at' => $this->created_at,
            'name'       => $this->name,
            'email'      => $this->email,
            'subject'    => $this->subject,
            'message'    => $this->message
        );
    }
}

