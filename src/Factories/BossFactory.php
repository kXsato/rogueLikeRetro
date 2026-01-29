<?php

namespace App\Factories;

use App\Entities\Boss;
use App\Core\Position;
use App\Strategies\ChaseMoveStrategy;

class BossFactory {
    /**
     * Crée un Boss en fonction du jour et du type.
     */
    public function createBoss(string $type, Position $pos, int $day = 1): Boss {
        $strategy = new ChaseMoveStrategy();

        // 1. Déterminer le nom et le profil de stats selon le type
        $config = $this->getBossConfig($type, $day);

        $boss = new Boss(
            pos: $pos,
            name: $config['name'],
            moveStrategy: $strategy
        );

        // 2. Application des statistiques spécifiques du profil
        $boss->hp = $config['hp'];
        $boss->maxHp = $config['hp'];
        $boss->damage = $config['damage'];
        $boss->armor = $config['armor'];
        
        // 3. Application des règles de mouvement spécifiques au type
        $boss->initialIdleTicks = $config['idle']; // Règle 1
        $boss->huntStepsBeforeRandom = $config['hunt']; // Règle 2
        
        return $boss;
    }

    /**
     * Centralise la configuration de chaque type de Boss.
     */
    private function getBossConfig(string $type, int $day): array {
        $id = rand(1000, 9999);

        return match (strtolower($type)) {
            // BOSS J1 : Le tutoriel (Faible, lent à réagir)
            'tuto' => [
                'name'   => "Evolution n°1 - Prototype alpha",
                'hp'     => 50,
                'damage' => 5,
                'armor'  => 0,
                'idle'   => 5, // Il attend 20 ticks avant de bouger
                'hunt'   => 2   // Il décroche après seulement 2 pas
            ],

            // BOSS J5 : Le Tank (Beaucoup d'armure, traque longtemps)
            'guardian' => [
                'name'   => "Gardien du Système {$id}",
                'hp'     => 150 + ($day * 10),
                'damage' => 10,
                'armor'  => 8,
                'idle'   => 5,
                'hunt'   => 6   // Traque pendant 6 pas sans s'arrêter
            ],

            // BOSS J10+ : L'assassin (Gros dégâts, très erratique)
            'echo' => [
                'name'   => "Echo n°{$id}, évolution v" . rand(1, 5),
                'hp'     => 100 + ($day * 5),
                'damage' => 25 + $day,
                'armor'  => 2,
                'idle'   => 2,
                'hunt'   => 3
            ],
            // BOSS J10+ : L'assassin (Gros dégâts, très erratique)
            'overlord' => [
                'name'   => "overlord",
                'hp'     => 100 + ($day * 5),
                'damage' => 25 + $day,
                'armor'  => 2,
                'idle'   => 2,
                'hunt'   => 3
            ],
            // BOSS de fin : Invinsible
            "L'arbitre" => [
                'name'   => "L'Arbitre",
                'hp'     => 100 + ($day * 15),
                'damage' => 40 + $day,
                'armor'  => 20,
                'idle'   => 10,
                'hunt'   => 3
            ],

            default => [
                'name'   => "Entité Inconnue {$id}",
                'hp'     => 100,
                'damage' => 10,
                'armor'  => 0,
                'idle'   => 10,
                'hunt'   => 4
            ]
        };
    }
}