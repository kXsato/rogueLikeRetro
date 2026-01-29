<?php
namespace App\Core;

use App\World\Map;
use App\Entities\Player;
use App\Items\Item;
use App\World\LevelManager;
use App\Managers\TimeManager;
use App\Systems\CombatManager;

class GameWorld {
    public Map $map;
    public Player $player;
    public array $monsters = [];
    public array $items = [];
    public TimeManager $timeManager;
    public CombatManager $combatManager;

    public function __construct() {
        $levelManager = LevelManager::getInstance();
        $this->map = $levelManager->generateLevel(40, 15);
        $this->player = new Player(new Position(20, 7), "Héros");
        $this->monsters = $levelManager->placeEntities($this->map, 1);
        $this->items = $levelManager->placeItems($this->map, 5);
        
        $this->timeManager = new TimeManager();
        $this->combatManager = new CombatManager();
    }

    public function isWalkable(Position $pos): bool {
        return !$this->map->getTile($pos->x, $pos->y)->isObstacle;
    }

    public function removeItem(Item $itemToRemove): void {
        foreach ($this->items as $key => $item) {
            if ($item === $itemToRemove) {
                unset($this->items[$key]);
                $this->items = array_values($this->items);
                return;
            }
        }
    }
}