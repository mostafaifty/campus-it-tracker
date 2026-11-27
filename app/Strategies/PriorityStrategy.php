<?php

namespace App\Strategies;

interface PriorityStrategy
{
    public function calculateSLA(): string;
}
