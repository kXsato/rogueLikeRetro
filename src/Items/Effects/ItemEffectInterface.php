<?php

namespace App\Items\Effects;

use App\Entities\Entity;

interface ItemEffectInterface {
    /**
     * Applique l'effet de l'item sur une entité.
     * * @param Entity $target L'entité qui subit l'effet (le Joueur en général)
     */
    public function apply(Entity $target): void;

    /**
     * Retourne une description textuelle pour le log de combat/jeu.
     * Ex: "Vous gagnez 20 PV."
     */
    public function getDescription(Entity $target): string;
}