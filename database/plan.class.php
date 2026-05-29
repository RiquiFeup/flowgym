<?php

declare(strict_types=1);

class Plan
{
    public int $id;
    public string $name;
    public ?string $description;
    public float $price;
    public string $access_level;
    public int $duration_months;

    public function __construct(
        int $id,
        string $name,
        ?string $description,
        float $price,
        string $access_level,
        int $duration_months
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
        $this->price = $price;
        $this->access_level = $access_level;
        $this->duration_months = $duration_months;
    }

    public function getPricePerMonth(): float
    {
        if ($this->duration_months <= 0) return $this->price;
        return $this->price / $this->duration_months;
    }

    public static function getAllPlans(PDO $db): array
    {
        $stmt = $db->prepare('SELECT id, name, description, price, access_level, duration_months FROM membership_plans');
        $stmt->execute();

        $plans = [];
        while ($plan = $stmt->fetch()) {
            $plans[] = new Plan(
                (int)$plan['id'],
                $plan['name'],
                $plan['description'],
                (float)$plan['price'],
                $plan['access_level'],
                (int)$plan['duration_months']
            );
        }

        return $plans;
    }

    public static function getHomePlans(PDO $db): array
    {
        $stmt = $db->prepare('SELECT id, name, description, price, access_level, duration_months FROM membership_plans ORDER BY price DESC');
        $stmt->execute();

        $plans = [];
        while ($plan = $stmt->fetch()) {
            $plans[] = new Plan(
                (int)$plan['id'],
                $plan['name'],
                $plan['description'],
                (float)$plan['price'],
                $plan['access_level'],
                (int)$plan['duration_months']
            );
        }

        return $plans;
    }

    public static function getPlansByAccessLevel(PDO $db): array
    {
        $stmt = $db->prepare('SELECT id, name, description, price, access_level, duration_months FROM membership_plans');
        $stmt->execute();

        $result = array();
        while ($plan = $stmt->fetch()) {
            $result[$plan['access_level']] = new Plan(
                (int)$plan['id'],
                $plan['name'],
                $plan['description'],
                (float)$plan['price'],
                $plan['access_level'],
                (int)$plan['duration_months']
            );
        }
        return $result;
    }

    public static function getPlan(PDO $db, int $id): ?Plan
    {
        $stmt = $db->prepare('SELECT id, name, description, price, access_level, duration_months FROM membership_plans WHERE id = ?');
        $stmt->execute(array($id));

        $plan = $stmt->fetch();
        if (!$plan) {
            return null;
        }

        return new Plan(
            (int)$plan['id'],
            $plan['name'],
            $plan['description'],
            (float)$plan['price'],
            $plan['access_level'],
            (int)$plan['duration_months']
        );
    }
}
