<?php

namespace App\Strategies;

class StandardPriority implements PriorityStrategy
{
    public function calculateSLA(): string
    {
        return '48 hours';
    }
}
