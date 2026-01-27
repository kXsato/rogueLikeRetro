<?php

namespace App\Items\Effects;

use App\Entities\Entity;

class HealEffect implements ItemEffectInterface {
    private int $amount;

    public function __construct() {
        // Définit un montant aléatoire entre 5 et 20 à l'instanciation
        $this->amount = rand(5, 20);
    }

    public function apply(Entity $target): void {
        // Utilise la méthode heal de l'entité (qui gère le maxHp)
        $target->heal($this->amount);
    }

    public function getDescription(): string {
        return "Vous récupérez {$this->amount} PV.";
    }

    // Optionnel : un getter pour tester la valeur
    public function getAmount(): int {
        return $this->amount;
    }
}