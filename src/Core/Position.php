<?php
namespace App\Core;

class Position {
    public function __construct(
        public int $x,
        public int $y
    ) {}

    public function equals(Position $other): bool {
        return $this->x === $other->x && $this->y === $other->y;
    }

    /**
     * Calcule la distance euclidienne (utile pour l'IA ou la portée des sorts)
     */
    public function distanceTo(Position $target): float {
        return sqrt(pow($target->x - $this->x, 2) + pow($target->y - $this->y, 2));
    }
    
}