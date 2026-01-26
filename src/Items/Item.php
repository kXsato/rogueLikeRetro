<?php
namespace App\Items;

use App\Entities\Entity;
use App\Core\TimeManager;

class Item {
    public function __construct(
        public string $name,
        public int $amount,
        private ItemEffectInterface $effect,
        public string $symbol = '?' // Symbole par défaut sur la map
    ) {}

    /**
     * Utilise l'objet : déclenche l'effet et réduit la quantité
     */
    public function use(Entity $target, TimeManager $timeManager): void {
        if ($this->amount > 0) {
            $this->effect->apply($target, $timeManager);
            $this->amount--;
            
            echo "Utilisation de {$this->name} sur {$target->name}.\n";
        } else {
            echo "{$this->name} est épuisé !\n";
        }
    }
}