<?php

namespace App\Entities;

use App\Core\Position;
use App\Strategies\IBossMoveStrategy;

class Boss extends Monster {
    
    // --- Configuration des règles de mouvement ---
    public int $initialIdleTicks = 10;      // Règle 1
    public int $huntStepsBeforeRandom = 4; // Règle 2 (Phase Chasse)
    public int $randomStepsDuringHunt = 2; // Règle 2 (Phase Survie)

    // --- État interne (Compteurs) ---
    private int $huntCounter = 0;
    private int $randomCounter = 0;
    private int $sleepCounter = 0;         // Règle 3 (Sommeil post-fuite)

    /**
     * Le Boss reçoit sa stratégie via le constructeur comme le Monster
     */
    public function __construct(
        Position $pos, 
        string $name,
        IBossMoveStrategy $moveStrategy 
    ) {
        // 1. On appelle le constructeur de Monster (qui lui-même appelle Entity)
        // On passe des valeurs élevées par défaut pour un Boss
        parent::__construct(
            pos: $pos,
            name: $name,
            symbol: "\033[1;35m#\033[0m", // Symbole distinctif
            hp: 100,
            damage: 20,
            moveStrategy: $moveStrategy
        );

        $this->armor = 5;
    }

    // --- Interface pour la stratégie (Getters/Setters) ---

    public function isCurrentlyInRandomPhase(): bool {
        return $this->randomCounter > 0;
    }

    public function startRandomPhase(): void {
        $this->randomCounter = $this->randomStepsDuringHunt;
        $this->huntCounter = 0;
    }

    public function decrementRandomPhase(): void {
        $this->randomCounter = max(0, $this->randomCounter - 1);
    }

    public function incrementHuntStep(): void {
        $this->huntCounter++;
    }

    public function shouldStartRandomPhase(): bool {
        return $this->huntCounter >= $this->huntStepsBeforeRandom;
    }

    // --- Règle 3 : Sommeil post-fuite ---

    public function startSleepPhase(): void {
        $this->sleepCounter = rand(3, 6);
    }

    public function isCurrentlySleeping(): bool {
        return $this->sleepCounter > 0;
    }

    public function decrementSleep(): void {
        $this->sleepCounter = max(0, $this->sleepCounter - 1);
    }

    /**
     * Surcharge de performMove pour utiliser les règles spécifiques du Boss
     */
    public function performMove(Player $player, $map): void {
        // Ici, ta IBossMoveStrategy utilisera les méthodes ci-dessus
        // pour décider si elle fait du Dijkstra ou du Random
        $this->getMoveStrategy()->walkTowardPlayer($this, $player, $map);
    }
}