<?php

namespace App\Items;

use App\Core\Position;
use App\Items\Effects\ItemEffectInterface;

class Item {
    /**
     * @param Position $pos        Position sur la carte
     * @param string $name         Nom de l'item (ex: "Potion de Soin")
     * @param string $symbol       Le caractère (ex: "!", "✙")
     * @param string $color        Le code couleur ANSI
     * @param string $type         Le type technique (ex: "heal", "strength")
     * @param ItemEffectInterface|null $effect L'objet gérant la logique de l'effet
     */
    public function __construct(
        public Position $pos,
        public string $name,
        public string $symbol,
        public string $color,
        public string $type,
        private ?ItemEffectInterface $effect = null 
    ) {}

    /**
     * Retourne le symbole coloré pour l'affichage dans la console
     */
    public function getColoredSymbol(): string {
        return $this->color . $this->symbol . "\033[0m";
    }

    /**
     * Déclenche l'effet de l'item sur une entité (souvent le joueur)
     */
    public function useOn(\App\Entities\Entity $target): string {
        if ($this->effect) {
            $this->effect->apply($target);
            return $this->effect->getDescription($target);
        }
        return "L'objet {$this->name} n'a aucun effet.";
    }

    /**
     * Permet de récupérer ou de modifier l'effet dynamiquement
     */
    public function getEffect(): ?ItemEffectInterface {
        return $this->effect;
    }

    public function setEffect(ItemEffectInterface $effect): void {
        $this->effect = $effect;
    }
}