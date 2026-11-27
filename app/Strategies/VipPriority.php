<?php

namespace App\Strategies;

class VipPriority implements PriorityStrategy
{
    public function calculateSLA(): string
    {
        return '12 hours';
    }
}
