<?php
namespace App\World;

use App\Core\Position;

class Tile {
    public function __construct(
        private Position $position,
        public bool $isObstacle,
        public string $symbol
    ) {}

    public function getPosition(): Position {
        return $this->position;
    }
}