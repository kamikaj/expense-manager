<?php

namespace App\Enums;

use Carbon\CarbonInterface;

enum BillingCycle: string
{
    case Weekly = 'weekly';
    case Monthly = 'monthly';
    case Quarterly = 'quarterly';
    case Yearly = 'yearly';

    public function label(): string
    {
        return match ($this) {
            self::Weekly => 'Tygodniowo',
            self::Monthly => 'Miesięcznie',
            self::Quarterly => 'Kwartalnie',
            self::Yearly => 'Rocznie',
        };
    }

    public function nextDate(CarbonInterface $date): CarbonInterface
    {
        return match ($this) {
            self::Weekly => $date->copy()->addWeek(),
            self::Monthly => $date->copy()->addMonthNoOverflow(),
            self::Quarterly => $date->copy()->addMonthsNoOverflow(3),
            self::Yearly => $date->copy()->addYearNoOverflow(),
        };
    }

    public function monthlyFactor(): float
    {
        return match ($this) {
            self::Weekly => 52 / 12,
            self::Monthly => 1,
            self::Quarterly => 1 / 3,
            self::Yearly => 1 / 12,
        };
    }
}