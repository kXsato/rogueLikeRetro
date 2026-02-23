<?php
namespace App\Entities;

use App\Core\Position;
use App\Strategies\IPlayerMoveStrategy;
use App\Strategies\ClassicMoveStrategy;

class Player extends Entity {
    /**
     * @var IPlayerStrategy La stratégie de déplacement (Pattern Strategy)
     */
    private IPlayerMoveStrategy $moveStrategy;

    public function __construct(Position $pos, string $name) {
        // On initialise le parent avec les valeurs par défaut du joueur (@, 100 HP, etc.)
        parent::__construct(
            pos: $pos,
            name: $name,
            symbol: "\033[1;33;100m@", // Un @ inversé pour le joueur
            hp: 100,
            armor: 5,
            lvl: 1,
            speed: 1,
            damage: 10,
            exp: 0
        );

        // Stratégie par défaut au spawn
        $this->moveStrategy = new ClassicMoveStrategy();
    }

    /**
     * Permet de changer la façon dont le joueur se déplace (ex: Confusion, Bonus de vitesse)
     */
    public function setStrategy(IPlayerMoveStrategy $strategy): void {
        $this->moveStrategy = $strategy;
    }

    /**
     * Exécute le déplacement en déléguant à la stratégie actuelle
     */
    public function executeMove(string $direction, \App\World\Map $map): void {
        $this->moveStrategy->move($this, $direction, $map);
        
        // TODO: Une fois le TimeManager créé, chaque mouvement devrait
        // déclencher un tick : $game->timeManager->update();
    }

    /**
     * Logique d'expérience définie dans ton diagramme
     */
    public function updateExp(int $amount): void {
        $this->exp += $amount;
        
        /* TODO: Ajouter la logique de Level Up 
           if ($this->exp >= $this->lvl * 100) { ... } 
        */
    }
}