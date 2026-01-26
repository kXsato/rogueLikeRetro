<?php
namespace App\Items;

use App\Entities\Entity;
use App\Core\TimeManager;

interface ItemEffectInterface {
    /**
     * Applique l'effet de l'objet sur une cible (Player ou Monster)
     */
    public function apply(Entity $target, TimeManager $timeManager): void;
}