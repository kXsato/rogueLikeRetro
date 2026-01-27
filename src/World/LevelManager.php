<?php
namespace App\World;

use App\Core\Position;
use App\Factories\MonsterFactory;
use App\Factories\ItemFactory;

class LevelManager {
    // Symboles Extended ASCII
    private const SYM_OUTER_WALL = "\u{2588}"; // █ - Bordure indestructible
    private const SYM_INNER_WALL = "\u{2593}"; // ▓ - Obstacle destructible/intérieur
    private const SYM_FLOOR      = "\u{00B7}"; // · - Sol (middle dot)

    private static ?LevelManager $instance = null;
    private MonsterFactory $monsterFactory;
    private ItemFactory $itemFactory;

    // Constructeur privé pour le Singleton
    private function __construct() {
        // Initialisation de la factory interne
        $this->monsterFactory = new MonsterFactory();
        $this->itemFactory = new ItemFactory();
    }

    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Génère un niveau complet avec Map et Monstres.
     */
    public function generateLevel(int $width, int $height, float $fillPercent = 0.38): Map {
        $map = new Map($width, $height);

        // 1. Initialisation : On remplit tout de murs
        $this->initializeSolidMap($map, $width, $height);

        // 2. Configuration de l'ivrogne (Drunkard's Walk)
        $targetFloorCount = (int)($width * $height * $fillPercent);
        $currentFloorCount = 0;
        
        $cx = (int)($width / 2);
        $cy = (int)($height / 2);

        $directions = [[0, 1], [0, -1], [1, 0], [-1, 0]];
        $lastDir = $directions[array_rand($directions)];
        $stepsInSameDir = 0;

        // 3. Boucle de creusement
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

            $cx += $lastDir[0];
            $cy += $lastDir[1];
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
     * Place les entités (1 Boss Orc et 2 à 5 Slimes) sur les cases de sol.
     * @return Entity[] Liste des monstres créés
     */
    public function placeEntities(Map $map, int $level): array {
        $monsters = [];

        // 1. Placer le BOSS (Orc)
        $monsters[] = $this->monsterFactory->createMonster(
            'orc', 
            $this->getRandomFreePosition($map), 
            $level + 2
        );

        // 2. Placer entre 2 et 5 Slimes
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
            $position = $this->getRandomFreePosition($map);
            $items[] = $this->itemFactory->createRandomItem($position);
        }
        
        return $items;
        }

        

    /**
     * Trouve une position vide (SYM_FLOOR) aléatoire sur la map.
     */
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

        // Sécurité : retourne le centre si aucune place n'est trouvée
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