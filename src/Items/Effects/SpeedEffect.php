<?php

namespace App\Items\Effects;

use App\Entities\Entity;

class SpeedEffect implements ItemEffectInterface {
    private int $amount;

    public function __construct() {
        // Définit un montant aléatoire entre 5 et 20 à l'instanciation
        $this->amount = rand(1, 5);
    }

    public function apply(Entity $target): void {
        // Utilise la méthode heal de l'entité (qui gère le maxHp)
        $target->addSpeed($this->amount);
    }

    public function getDescription(Entity $target): string {
        $message = "La puce vous donne {$this->amount} points de fréquence.\n
        Vous avez maintenant {$target->speed} points de fréquence.";
        return $message;
    }

    // Optionnel : un getter pour tester la valeur
    public function getAmount(): int {
        return $this->amount;
    }
}