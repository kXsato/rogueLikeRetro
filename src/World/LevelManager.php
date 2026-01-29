<?php
namespace App\World;

use App\Core\Position;
use App\Factories\MonsterFactory;
use App\Factories\ItemFactory;
use App\Factories\BossFactory; // Ajout de la factory Boss

class LevelManager {
    // Symboles Extended ASCII
    private const SYM_OUTER_WALL = "\u{2588}"; // █
    private const SYM_INNER_WALL = "\u{2593}"; // ▓
    private const SYM_FLOOR      = "\u{00B7}"; // ·

    private static ?LevelManager $instance = null;
    private MonsterFactory $monsterFactory;
    private ItemFactory $itemFactory;
    private BossFactory $bossFactory; // Nouvelle propriété

    private function __construct() {
        $this->monsterFactory = new MonsterFactory();
        $this->itemFactory = new ItemFactory();
        $this->bossFactory = new BossFactory(); // Initialisation
    }

    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Génère la structure de la Map (Drunkard's Walk)
     */
    public function generateLevel(int $width, int $height, float $fillPercent = 0.38): Map {
        $map = new Map($width, $height);
        $this->initializeSolidMap($map, $width, $height);

        $targetFloorCount = (int)($width * $height * $fillPercent);
        $currentFloorCount = 0;
        $cx = (int)($width / 2);
        $cy = (int)($height / 2);

        $directions = [[0, 1], [0, -1], [1, 0], [-1, 0]];
        $lastDir = $directions[array_rand($directions)];
        $stepsInSameDir = 0;

        while ($currentFloorCount < $targetFloorCount) {
            $currentTile = $map->getTile($cx, $cy);
            if ($currentTile->isObstacle && $currentTile->symbol === self::SYM_INNER_WALL) {
                $map->setTile($cx, $cy, new Tile(new Position($cx, $cy), false, self::SYM_FLOOR));
                $currentFloorCount++;
            }

            if ($stepsInSameDir >= mt_rand(1, 4)) {
                $lastDir = $directions[array_rand($directions)];
                $stepsInSameDir = 0;
            }

            $cx += $lastDir[0]; $cy += $lastDir[1];
            $stepsInSameDir++;

            if ($cx <= 1 || $cx >= $width - 2 || $cy <= 1 || $cy >= $height - 2) {
                $cx = max(1, min($width - 2, $cx));
                $cy = max(1, min($height - 2, $cy));
                $lastDir = $directions[array_rand($directions)];
                $stepsInSameDir = 0;
            }
        }
        return $map;
    }

    /**
    * Définit manuellement quels jours les Boss apparaissent.
    * Exemple : Jour 1 (tuto), Jour 5 (premier palier), Jour 10, etc.
    */
    private const BOSS_DAYS = [1, 5, 10, 15, 20, 30];

    /**
     * Place un ou plusieurs Boss selon le jour actuel.
     */
    public function placeBoss(Map $map, int $day): array {
        $bosses = [];

        // Définition manuelle du type selon le jour
        $type = match($day) {
            1       => 'tuto',
            5       => 'guardian',
            10, 15  => 'echo',
            20      => 'overlord',
            30      => "L'arbitre",
            default => null // Pas de boss les autres jours
        };

        if ($type !== null) {
            $bosses[] = $this->bossFactory->createBoss($type, $this->getRandomFreePosition($map), $day);
        }

        return $bosses;
    }

        public function placeMonsters(Map $map, int $level): array {
            $monsters = [];
        $slimeCount = rand(2, 5);
        for ($i = 0; $i < $slimeCount; $i++) {
            $monsters[] = $this->monsterFactory->createMonster(
                'slime', 
                $this->getRandomFreePosition($map), 
                $level
            );
        }
        return $monsters;
    }
    
    public function placeItems(Map $map, int $itemCount): array {
        $items = [];
        for ($i = 0; $i < $itemCount; $i++) {
            $items[] = $this->itemFactory->createRandomItem($this->getRandomFreePosition($map));
        }
        return $items;
    }

    private function getRandomFreePosition(Map $map): Position {
        $maxAttempts = 200;
        $attempt = 0;
        while ($attempt < $maxAttempts) {
            $x = rand(1, $map->getWidth() - 2);
            $y = rand(1, $map->getHeight() - 2);
            if (!$map->getTile($x, $y)->isObstacle) {
                return new Position($x, $y);
            }
            $attempt++;
        }
        return new Position((int)($map->getWidth() / 2), (int)($map->getHeight() / 2));
    }

    private function initializeSolidMap(Map $map, int $width, int $height): void {
        for ($y = 0; $y < $height; $y++) {
            for ($x = 0; $x < $width; $x++) {
                $isEdge = ($x === 0 || $x === $width - 1 || $y === 0 || $y === $height - 1);
                $symbol = $isEdge ? self::SYM_OUTER_WALL : self::SYM_INNER_WALL;
                $map->setTile($x, $y, new Tile(new Position($x, $y), true, $symbol));
            }
        }
    }
}