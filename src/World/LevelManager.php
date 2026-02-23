<?php
namespace App\World;

use App\Core\GameWorld;
use App\Core\Position;
use App\Entities\Boss;
use App\Factories\MonsterFactory;
use App\Factories\ItemFactory;
use App\Factories\BossFactory;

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
    public function generateLevel(int $width, int $height, float $fillPercent = 0.47): Map {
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
     */
    private const BOSS_DAYS = [1, 5, 10, 15, 20, 30];

    public static function isBossDay(int $day): bool {
        return in_array($day, self::BOSS_DAYS, true);
    }

    /** Nombre minimum de monstres (hors boss) à maintenir. */
    private const MIN_MONSTERS = 3;
    /** Nombre minimum d'items à maintenir. */
    private const MIN_ITEMS = 5;

    /**
     * Maintient un nombre minimum de monstres, d'items et un boss (les jours prévus).
     * À appeler quand le jour change.
     */
    public function replenish(GameWorld $world): void {
        $map = $world->map;
        $day = $world->timeManager->currentDay();
        $occupied = $this->getOccupiedPositions($world);

        // Monstres normaux (slimes) : au moins MIN_MONSTERS
        $aliveMonsters = array_filter($world->monsters, fn($m) => $m->hp > 0);
        $normalMonsters = array_filter($aliveMonsters, fn($m) => !$m instanceof Boss);
        $toAdd = self::MIN_MONSTERS - count($normalMonsters);
        for ($i = 0; $i < $toAdd; $i++) {
            $pos = $this->getRandomFreePositionForSpawn($map, $occupied);
            $occupied[] = $pos;
            $world->monsters[] = $this->monsterFactory->createMonster('parasites', $pos, $day);
        }

       //$hasBoss =array_any($aliveMonsters, fn($m) => $m instanceof Boss);

        foreach ($aliveMonsters as $monster) {
            if ($monster instanceof Boss) {
                $hasBoss = true;
                break;
            }
        }

        if (self::isBossDay($day) && !$hasBoss) {
            $pos = $this->getRandomFreePositionForSpawn($map, $occupied);
            $occupied[] = $pos;
            $type = $this->getBossTypeForDay($day);
            if ($type !== null) {
                $world->monsters[] = $this->bossFactory->createBoss($type, $pos, $day);
            }
        }

        // Items : au moins MIN_ITEMS
        $toAddItems = self::MIN_ITEMS - count($world->items);
        for ($i = 0; $i < $toAddItems; $i++) {
            $pos = $this->getRandomFreePositionForSpawn($map, $occupied);
            $occupied[] = $pos;
            $world->items[] = $this->itemFactory->createRandomItem($pos);
        }
    }

    private function getOccupiedPositions(GameWorld $world): array {
        $occupied = [$world->player->pos];
        foreach ($world->monsters as $m) {
            $occupied[] = $m->pos;
        }
        foreach ($world->items as $item) {
            $occupied[] = $item->pos;
        }
        return $occupied;
    }

    private function getBossTypeForDay(int $day): ?string {
        return match($day) {
            1       => 'tuto',
            5       => 'j5',
            10, 15  => 'j10-15',
            20      => 'J20',
            30      => "j30",
            default => null
        };
    }

    /**
     * Place un ou plusieurs Boss selon le jour actuel.
     */
    public function placeBoss(Map $map, int $day): array {
        $bosses = [];
        $type = $this->getBossTypeForDay($day);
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
                'parasites', 
                $this->getRandomFreePosition($map), 
                $level
            );
        }
        return $monsters;
    }
    public function getplayerspawn(Map $map): Position {
        return $this->getRandomFreePosition($map);
    }
    
    public function placeItems(Map $map, int $itemCount): array {
        $items = [];
        for ($i = 0; $i < $itemCount; $i++) {
            $items[] = $this->itemFactory->createRandomItem($this->getRandomFreePosition($map));
        }
        return $items;
    }

    private function getRandomFreePosition(Map $map, array $excludePositions = []): Position {
        $maxAttempts = 200;
        $attempt = 0;
        while ($attempt < $maxAttempts) {
            $x = rand(1, $map->getWidth() - 2);
            $y = rand(1, $map->getHeight() - 2);
            if (!$map->getTile($x, $y)->isObstacle && !$this->positionInList($x, $y, $excludePositions)) {
                return new Position($x, $y);
            }
            $attempt++;
        }
        return new Position((int)($map->getWidth() / 2), (int)($map->getHeight() / 2));
    }

    private function positionInList(int $x, int $y, array $positions): bool {
        foreach ($positions as $p) {
            if ($p instanceof Position && $p->x === $x && $p->y === $y) {
                return true;
            }
        }
        return false;
    }

    /**
     * Retourne une position libre sur la map (sol, non occupée).
     * Utilisé par GameWorld pour le respawn.
     */
    public function getRandomFreePositionForSpawn(Map $map, array $excludePositions): Position {
        return $this->getRandomFreePosition($map, $excludePositions);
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