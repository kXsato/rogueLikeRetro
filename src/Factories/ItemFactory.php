<?php

namespace App\Factories;

use App\Items\Item; // Nouveau chemin : src/Items/Item.php
use App\Items\Effects\HealEffect;
use App\Items\Effects\DamageEffect;
use App\Items\Effects\ArmorEffect;
use App\Items\Effects\SpeedEffect;
use App\Core\Position;

class ItemFactory {
    // Couleurs ANSI
    private const CLR_HEALTH   = "\033[1;32m"; // Vert
    private const CLR_STRENGTH = "\033[1;31m"; // Rouge
    private const CLR_ARMOR    = "\033[1;34m"; // Bleu
    private const CLR_SPEED    = "\033[1;33m"; // Jaune

    public function createItem(string $type, Position $pos): Item {
        return match (strtolower($type)) {
            'health' => new Item(
                $pos,
                "Potion de Soin",
                "\u{2719}", // ✙
                self::CLR_HEALTH,
                'healPotion',
                new HealEffect()
            ),
            'strength' => new Item(
                $pos,
                "Potion de Force",
                "!",
                self::CLR_STRENGTH,
                'strengthPotion',
                new DamageEffect()
            ),
            'armor' => new Item(
                $pos,
                "Potion d'Armure",
                "!",
                self::CLR_ARMOR,
                'armorPotion',
                new ArmorEffect()
            ),
            'speed' => new Item(
                $pos,
                "Potion de Rapidité",
                "!",
                self::CLR_SPEED,
                'speedPotion',
                new SpeedEffect()
            ),
            default => throw new \InvalidArgumentException("Type d'item inconnu : $type")
        };
    }

    public function createRandomItem(Position $pos): Item {
        $types = ['health', 'strength', 'armor', 'speed'];
        return $this->createItem($types[array_rand($types)], $pos);
    }
}