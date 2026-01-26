<?php
namespace App\World;

use App\Core\Position;

class Map {
    /** @var Tile[][] */
    private array $tiles = [];

    public function __construct(
        private int $width,
        private int $height
    ) {
        $this->initializeGrid();
    }

    /**
     * Remplit la grille avec du sol par défaut
     */
    private function initializeGrid(): void {
        for ($y = 0; $y < $this->height; $y++) {
            for ($x = 0; $x < $this->width; $x++) {
                $this->tiles[$y][$x] = new Tile(new Position($x, $y), false, '.');
            }
        }
    }

    public function setTile(int $x, int $y, Tile $tile): void {
        if ($this->isInside($x, $y)) {
            $this->tiles[$y][$x] = $tile;
        }
    }

    public function getTile(int $x, int $y): ?Tile {
        return $this->tiles[$y][$x] ?? null;
    }

    /**
     * Vérifie si une entité peut marcher sur une position donnée
     */
    public function isWalkable(Position $pos): bool {
        if (!$this->isInside($pos->x, $pos->y)) {
            return false;
        }
        return !$this->tiles[$pos->y][$pos->x]->isObstacle;
    }

    private function isInside(int $x, int $y): bool {
        return $x >= 0 && $x < $this->width && $y >= 0 && $y < $this->height;
    }

    public function getWidth(): int { return $this->width; }
    public function getHeight(): int { return $this->height; }
//TODO: le foutre autre part
    public function render(): string {
        $output = "";
        for ($y = 0; $y < $this->height; $y++) { // Boucle Y
            for ($x = 0; $x < $this->width; $x++) { // Boucle X
                $output .= $this->getTile($x, $y)->symbol . " ";
            }
            $output .= "\n";
        }
        return $output;
    }
}
