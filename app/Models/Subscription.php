<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;


class Subscription extends Model
{
    protected $fillable = [
        'name',
        'price',
        'billing_cycle',
        'next_payment_date',
        'category',
        'is_trial',
    ];

    protected $casts = [
        'price' => 'float',
        'next_payment_date' => 'date',   
        'is_trial' => 'boolean',
    ];


    public const CATEGORIES = [
        'entertainment' => 'Entertainment',
        'music'         => 'Music',
        'software'      => 'Software',
        'fitness'       => 'Fitness',
        'education'     => 'Education',
        'other'         => 'Other',
    ];

    // How much this costs per month (a yearly plan is split into 12)
    public function monthlyPrice(): float
    {
        if ($this->billing_cycle === 'yearly') {
            return $this->price / 12;
        }

        return $this->price;
    }


    public function upcomingPaymentDate(): Carbon
    {
        $date = $this->next_payment_date->copy();

        while ($date->lt(today())) {
            if ($this->billing_cycle === 'yearly') {
                $date->addYear();
            } else {
                $date->addMonthNoOverflow();
            }
        }

        return $date;
    }

 
    public function daysUntilPayment(): int
    {
        return (int) today()->diffInDays($this->upcomingPaymentDate());
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? 'Other';
    }
}