<?php

declare(strict_types=1);

class UserProfile
{
    public int $id;
    public string $name;
    public string $username;
    public string $email;
    public string $role;
    public ?string $date_of_birth;
    public ?string $photo;
    public ?string $phone;
    public string $created_at;
    public ?float $weight_kg;
    public ?float $height_cm;
    public ?float $body_fat_pct;
    public ?string $physical_stats_updated_at;
    public ?string $plan_name;
    public ?string $plan_description;
    public ?string $plan_access_level;
    public ?int $monthly_class_limit;
    public ?string $subscription_end_date;
    public ?string $subscription_status;
    public int $classes_attended;
    public int $active_bookings;
    public int $reviews_left;

    public function __construct(
        int $id,
        string $name,
        string $username,
        string $email,
        string $role,
        ?string $date_of_birth,
        ?string $photo,
        ?string $phone,
        string $created_at,
        ?float $weight_kg,
        ?float $height_cm,
        ?float $body_fat_pct,
        ?string $physical_stats_updated_at,
        ?string $plan_name,
        ?string $plan_description,
        ?string $plan_access_level,
        ?int $monthly_class_limit,
        ?string $subscription_end_date,
        ?string $subscription_status,
        int $classes_attended,
        int $active_bookings,
        int $reviews_left
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->username = $username;
        $this->email = $email;
        $this->role = $role;
        $this->date_of_birth = $date_of_birth;
        $this->photo = $photo;
        $this->phone = $phone;
        $this->created_at = $created_at;
        $this->weight_kg = $weight_kg;
        $this->height_cm = $height_cm;
        $this->body_fat_pct = $body_fat_pct;
        $this->physical_stats_updated_at = $physical_stats_updated_at;
        $this->plan_name = $plan_name;
        $this->plan_description = $plan_description;
        $this->plan_access_level = $plan_access_level;
        $this->monthly_class_limit = $monthly_class_limit;
        $this->subscription_end_date = $subscription_end_date;
        $this->subscription_status = $subscription_status;
        $this->classes_attended = $classes_attended;
        $this->active_bookings = $active_bookings;
        $this->reviews_left = $reviews_left;
    }

    public function getFirstName(): string
    {
        $parts = preg_split('/\s+/', trim($this->name), 2);
        return $parts[0] ?? '';
    }

    public function getLastName(): string
    {
        $parts = preg_split('/\s+/', trim($this->name), 2);
        return $parts[1] ?? '';
    }

    public function formatDate(string $date, string $format): string
    {
        return (new DateTime($date))->format($format);
    }

    public function getPlanDisplayName(): string
    {
        return $this->plan_name ?? 'No active plan';
    }

    public function getPlanTier(): string
    {
        return $this->plan_name ?? 'Member';
    }

    public function getPlanPerks(): array
    {
        if ($this->plan_name === null || $this->subscription_status !== 'active') {
            return array(array('label' => 'No active benefits', 'value' => 'Inactive'));
        }

        $classLimit = $this->monthly_class_limit === null
            ? 'Unlimited'
            : 'Up to ' . $this->monthly_class_limit . ' / month';

        $personalTraining = $this->plan_access_level === 'premium'
            ? '1 / month'
            : 'Not included';

        return array(
            array('label' => 'Group classes', 'value' => $classLimit),
            array('label' => 'Personal training', 'value' => $personalTraining),
            array('label' => 'Cancel anytime', 'value' => 'Included'),
        );
    }

    public function getSubscriptionEndDate(): string
    {
        if ($this->subscription_end_date === null) {
            return 'No renewal scheduled';
        }

        return 'Renews ' . $this->formatDate($this->subscription_end_date, 'j F Y');
    }

    public function getPhysicalStatsUpdatedDate(): string
    {
        if ($this->physical_stats_updated_at === null) {
            return 'Not updated yet';
        }

        return $this->formatDate($this->physical_stats_updated_at, 'j F Y');
    }

    public function getBio(): string
    {
        $memberSince = $this->formatDate($this->created_at, 'F Y');
        if ($this->plan_name === null || $this->subscription_status !== 'active') {
            return 'FlowGym member since ' . $memberSince
                . '. Choose a membership plan when you are ready to book classes or personal training.';
        }

        return 'FlowGym member since ' . $memberSince . '. Training with the ' . $this->getPlanDisplayName()
            . ' plan and keeping progress, classes, and personal sessions in one place.';
    }

    public static function parseOptionalMeasurement(string $value): float|false|null
    {
        $value = trim($value);
        if ($value === '') {
            return null;
        }

        return is_numeric($value) ? (float)$value : false;
    }
}
