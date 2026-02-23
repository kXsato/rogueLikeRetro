<?php

namespace App\Items\Effects;

use App\Entities\Entity;

class HealEffect implements ItemEffectInterface {
    private int $amount;

    public function __construct() {
        // Définit un montant aléatoire entre 5 et 20 à l'instanciation
        $this->amount = rand(5, 20);
    }

    /**
     * On change le retour en string pour informer le State du résultat réel
     */
    public function apply(Entity $target): void {
        $target->heal($this->amount);
        
    }

    public function getDescription(Entity $target): string {
        $message = "La puce vous régénère de {$this->amount} points vitaux.\n
        Vous avez maintenant {$target->hp} / {$target->maxHp} points de noyaux vital.";
        return $message;}

    // Optionnel : un getter pour tester la valeur
    public function getAmount(): int {
        return $this->amount;
    }
}