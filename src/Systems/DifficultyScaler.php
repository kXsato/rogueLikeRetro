<?php
namespace App\Systems;

final class DifficultyScaler
{
    /**
     * Retourne un multiplicateur de dégâts pour les monstres en fonction du jour.
     * Jour 1  -> 1.0
     * Jour 5  -> 1.2
     * Jour 10 -> 1.45, etc.
     */
    public static function damageMultiplierForDay(int $day): float
    {
        $day = max(1, $day);
        // +5% par jour, cap x3
        $mult = 1.0 + 0.05 * ($day - 1);
        return min($mult, 3.0);
    }
}

