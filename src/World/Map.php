<?php
namespace App\World;

use App\Core\Position;
use App\Entity\Player;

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

    /**
     * Génère une chaîne de caractères représentant une ligne de la map.
     * On peut lui passer le joueur pour qu'il soit "injecté" au bon endroit.
     */
    public function renderRow(int $y, ?Player $player = null): string {
        $output = "";
        for ($x = 0; $x < $this->width; $x++) {
            // Priorité au joueur s'il est sur cette case
            if ($player && $player->pos->x === $x && $player->pos->y === $y) {
                $output .= "\033[1;33m" . $player->symbol . "\033[0m"; // Joueur en Jaune
            } else {
                $output .= $this->tiles[$y][$x]->symbol;
            }
        }
        return $output;
    }
    public function getFullFrame(Player $player): string {
    $buffer = "";
    for ($y = 0; $y < $this->height; $y++) {
        // On réutilise ta logique renderRow mais on concatène
        $buffer .= $this->renderRow($y, $player) . "\n";
    }
    return $buffer;
}
}
