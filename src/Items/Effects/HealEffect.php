<?php
namespace App\Items\Effects;

use App\Items\ItemEffectInterface;
use App\Entities\Entity;
use App\Core\TimeManager;

class HealEffect implements ItemEffectInterface {
    public function __construct(
        private int $healAmount
    ) {}

    public function apply(Entity $target, TimeManager $timeManager): void {
        $target->hp += $this->healAmount;
        // On pourrait ajouter une vérification pour ne pas dépasser les HP max ici
    }
}