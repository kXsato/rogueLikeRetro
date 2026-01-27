<?php

namespace App\Items\Effects;

use App\Entities\Entity;

class ArmorEffect implements ItemEffectInterface {
    private int $amount;

    public function __construct() {
        $this->amount = rand(1, 5);
    }

    public function apply(Entity $target): void {
        // Utilise la méthode addArmor de l'entité 
        $target->addArmor($this->amount);
    }

    public function getDescription(): string {
        return "Vous obtenez {$this->amount} de point d'armure.";
    }

    // Optionnel : un getter pour tester la valeur
    public function getAmount(): int {
        return $this->amount;
    }
}