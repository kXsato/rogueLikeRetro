<?php

namespace App\Items\Effects;

use App\Entities\Entity;
use PhpParser\Lexer\TokenEmulator\VoidCastEmulator;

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
        $oldHp = $target->hp;
        $target->heal($this->amount);
        
        // Calcul du gain réel après plafonnement (maxHp)
        $actualGain = $target->hp - $oldHp;

        if ($actualGain <= 0) {
            echo "Vos PV sont déjà au maximum !";
        }

        echo "Vous récupérez " . $actualGain . " PV.";
    }

    public function getDescription(): string {
        return "Une potion qui soigne entre 5 et 20 PV.";
    }

    // Optionnel : un getter pour tester la valeur
    public function getAmount(): int {
        return $this->amount;
    }
}