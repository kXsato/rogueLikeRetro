<?php
namespace App\Core;

use App\World\Map;
use App\Entities\Player;
use App\Items\Item;
use App\Core\Position;
use App\World\LevelManager;
use App\Managers\TimeManager;
use App\Managers\CombatManager;

class GameWorld {

    // Composants de la simulation
    public Map $map;
    public Player $player;
    public array $monsters = [];
    public TimeManager $timeManager;
    public array $items = [];
    // public CombatManager $combatManager;

    // Gestion de la Machine à États (FSM)
    private array $stateStack = [];
    private ?State $currentState = null;

    public function __construct() {
        $levelManager = LevelManager::getInstance();
        // Initialisation via les Managers/Factories
        $this->map = $levelManager->generateLevel(40, 15);
        $this->player = new Player(new Position(20, 7), "Héros");
        $this->monsters = $levelManager->placeEntities($this->map, 1);
        $this->items = $levelManager->placeItems($this->map, 5);
        
        $this->timeManager = new TimeManager();
        // $this->combatManager = new CombatManager();
    }

    // --- GESTION DES ÉTATS ---

    public function changeState(State $nextState, Game $game): void {
        if ($this->currentState) {
            $this->currentState->exit($game, $this);
        }
        $this->stateStack = [$nextState];
        $this->currentState = $nextState;
        $this->currentState->enter($game, $this);
    }

    public function pushState(State $state, Game $game, $payload = null): void {
        $this->stateStack[] = $state;
        $this->currentState = $state;
        $this->currentState->enter($game, $this, $payload);
    }

    public function popState(Game $game): void {
        if (count($this->stateStack) > 1) {
            $this->currentState->exit($game, $this);
            array_pop($this->stateStack);
            $this->currentState = end($this->stateStack);
        }
    }

    public function getCurrentState(): ?State {
        return $this->currentState;
    }

    // --- CYCLE DE VIE ---

    public function update(Game $game, int $dt): void {
        if ($this->currentState !== null) {
            $this->currentState->update($game, $this, $dt);
        }
    }

    /**
     * Utilitaire pour vérifier les collisions dans le monde
     */
    public function isWalkable(Position $pos): bool {
        return !$this->map->getTile($pos->x, $pos->y)->isObstacle;
    }

    /**
 * Supprime un item spécifique du monde
 */
    public function removeItem(Item $itemToRemove): void {
        foreach ($this->items as $key => $item) {
            // On compare les objets (références)
            if ($item === $itemToRemove) {
                unset($this->items[$key]);
                
                // Réindexation du tableau pour éviter les trous dans les clés
                // (Important pour les boucles for et l'affichage)
                $this->items = array_values($this->items);
                return;
            }
        }
    }
}