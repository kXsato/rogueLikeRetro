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
    private const CLR_STRENGTH = "\033[0;33m"; // Jaune
    private const CLR_ARMOR    = "\033[1;34m"; // Bleu
    private const CLR_SPEED    = "\033[1;36m"; // Cyan

    public function createItem(string $type, Position $pos): Item {
        return match (strtolower($type)) {
            'health' => new Item(
                $pos,
                "Puce de vitalité",
                "▣", // ▣
                self::CLR_HEALTH,
                'healPotion',
                new HealEffect()
            ),
            'strength' => new Item(
                $pos,
                "Puce de voltage",
                "▣",
                self::CLR_STRENGTH,
                'strengthPotion',
                new DamageEffect()
            ),
            'armor' => new Item(
                $pos,
                "Puce d'intégrité",
                "▣",
                self::CLR_ARMOR,
                'armorPotion',
                new ArmorEffect()
            ),
            'speed' => new Item(
                $pos,
                "Puce de fréquence",
                "▣",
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