<?php

namespace App\Items;

use App\Entities\Entity;

class HealEffect implements ItemEffectInterface {
    public function __construct(private int $amount = 20) {}

    public function apply(Entity $target): void {
        // Utilise la méthode heal de l'entité qui gère déjà le plafond maxHp
        $target->heal($this->amount);
    }

    public function getDescription(): string {
        return "Vous récupérez {$this->amount} PV.";
    }
}