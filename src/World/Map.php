<?php
namespace App\World;

use App\Core\Position;
use App\Entities\Player;
use App\Entities\Monster; // N'oublie pas l'import

class Map {
    /** @var Tile[][] */
    private array $tiles = [];

    public function __construct(
        private int $width,
        private int $height
    ) {
        $this->initializeGrid();
    }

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
     * @param int $y
     * @param Player|null $player
     * @param Monster[] $monsters <--- Ajout du tableau de monstres
     * @return string
     */
    public function renderRow(int $y, ?Player $player = null, array $monsters = []): string {
        $output = "";
        for ($x = 0; $x < $this->width; $x++) {
            
            // 1. Priorité au joueur (Jaune)
            if ($player && $player->pos->x === $x && $player->pos->y === $y) {
                $output .= "\033[1;33m" . $player->symbol . "\033[0m";
                continue;
            }

            // 2. Priorité aux monstres (Rouge)
            $monsterAtPos = null;
            foreach ($monsters as $monster) {
                if ($monster->pos->x === $x && $monster->pos->y === $y) {
                    $monsterAtPos = $monster;
                    break;
                }
            }

            if ($monsterAtPos) {
                $output .= "\033[1;31m" . $monsterAtPos->symbol . "\033[0m"; // Monstres en rouge
            } else {
                // 3. Sinon, afficher la tuile
                $output .= $this->tiles[$y][$x]->symbol;
            }
        }
        return $output;
    }

    /**
     * @param Player $player
     * @param Monster[] $monsters <--- Ajout du tableau de monstres ici aussi
     * @return string
     */
    public function getFullFrame(Player $player, array $monsters = []): string {
        $buffer = "";
        for ($y = 0; $y < $this->height; $y++) {
            // On passe les monstres à renderRow
            $buffer .= $this->renderRow($y, $player, $monsters) . "\n";
        }
        return $buffer;
    }
}