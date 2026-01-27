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
   // Dans Map.php
public function renderRow(int $y, ?Player $player = null, array $monsters = [], array $items = []): string {
    $output = "";
    for ($x = 0; $x < $this->width; $x++) {
        
        // 1. Priorité Joueur
        if ($player && $player->pos->x === $x && $player->pos->y === $y) {
            $output .= "\033[1;33m" . $player->symbol . "\033[0m";
            continue;
        }

        // 2. Priorité Monstres
        $monsterChar = null;
        foreach ($monsters as $monster) {
            if ($monster->pos->x === $x && $monster->pos->y === $y) {
                $monsterChar = "\033[1;31m" . $monster->symbol . "\033[0m";
                break;
            }
        }
        if ($monsterChar) {
            $output .= $monsterChar;
            continue;
        }

        // 3. NOUVEAU : Priorité Items
        $itemChar = null;
        foreach ($items as $item) {
            if ($item->pos->x === $x && $item->pos->y === $y) {
                // On utilise la méthode de ta classe Item
                $itemChar = $item->getColoredSymbol();
                break;
            }
        }
        if ($itemChar) {
            $output .= $itemChar;
            continue;
        }

        // 4. Par défaut : le sol ou mur
        $output .= $this->tiles[$y][$x]->symbol;
    }
    return $output;
}

    /**
     * @param Player $player
     * @param Monster[] $monsters <--- Ajout du tableau de monstres ici aussi
     * @param Item[] $items <--- Ajout du tableau d'items
     * @return string
     */
    public function getFullFrame(Player $player, array $monsters = [], array $items = []): string {
        $buffer = "";
        for ($y = 0; $y < $this->height; $y++) {
            // On passe les monstres à renderRow
            $buffer .= $this->renderRow($y, $player, $monsters, $items) . "\n";
        }
        return $buffer;
    }
}