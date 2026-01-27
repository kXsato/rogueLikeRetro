<?php

use App\Core\Position;
use App\Items\Item;
use App\Items\Effects\HealEffect;
use App\Items\Effects\ArmorEffect;
use App\Items\Effects\DamageEffect;
use App\Items\Effects\SpeedEffect;
use App\Entities\Player;
use App\World\Map;
use App\Factories\ItemFactory;

class ItemTest {

    public function run(): void {
        $this->testVisualBufferWithAllItems();
        $this->testHealRandomRange();
        $this->testHealLogic();
        $this->testArmorRandomRange();
        $this->testAddArmor();
        $this->testDamageRandomRange();
        $this->testAddDamage();
        $this->testSpeedRandomRange();
        $this->testAddSpeed();
    }

    /**
     * Teste le rendu complet de la carte via le buffer getFullFrame
     */
    private function testVisualBufferWithAllItems(): void {
        echo "  [TEST] Affichage du BUFFER complet (Joueur + 4 Items) :\n";
        
        $map = new Map(20, 6);
        $player = new Player(new Position(2, 2), "TestHero");
        $factory = new ItemFactory();

        // Création d'une collection d'items de chaque type
        $items = [
            $factory->createItem('health',   new Position(5, 2)),
            $factory->createItem('strength', new Position(8, 2)),
            $factory->createItem('armor',    new Position(11, 2)),
            $factory->createItem('speed',    new Position(14, 2)),
        ];

        // Utilisation du buffer getFullFrame (méthode que tu as dans Map.php)
        // Note : Vérifie que ta signature de getFullFrame accepte bien les items
        $buffer = $map->getFullFrame($player, [], $items);

        // Affichage avec une petite indentation pour la lisibilité dans le TestRunner
        $lines = explode("\n", $buffer);
        foreach ($lines as $line) {
            echo "    " . $line . "\n";
        }

        echo "  Légende : \033[1;32m\u{2719}\033[0m Soin | \033[1;31m!\033[0m Force | \033[1;34m!\033[0m Armure | \033[1;33m!\033[0m Vitesse\n";
        echo "  ✅ Buffer rendu avec succès.\n";
    }
    private function testHealRandomRange(): void {
        echo "  [TEST] Vérification du montant aléatoire (5-20)... \n";

        $amounts = [];
        for ($i = 0; $i < 50; $i++) {
            $effect = new HealEffect();
            $val = $effect->getAmount();
            
            if ($val < 5 || $val > 20) {
                throw new Exception("Montant hors limites : $val");
            }
            $amounts[$val] = true;
        }

        // Si on a généré 50 potions, on devrait avoir plusieurs valeurs différentes
        if (count($amounts) < 2) {
            throw new Exception("L'aléatoire semble cassé, une seule valeur générée.");
        }
        
        echo "✅ (" . implode(', ', array_keys($amounts)) . ")\n";
    }

    /**
     * Teste la logique de soin (Normal et Plafond MaxHP)
     */
    private function testHealLogic(): void {
        echo "\n  [TEST] Vérification de la logique de soin... \n";
        
        $player = new Player(new Position(2, 2), "TestHero");
        $effect = new HealEffect();

        // Test 1 : Soin classique (70 -> 95)
        $player->hp = 50;
        $effect->apply($player);
        if ($player->hp <= 51) {
            throw new Exception("Erreur Soin : Attendu supérieur ou égale à , Reçu {$player->hp}");
        }
        echo "✅  Soin classique réussi.\n";

        // Test 2 : Plafonnement MaxHP (95 -> 100)
        $player->hp = 99;
        $effect->apply($player);
        if ($player->hp > 100) {
            throw new Exception("Erreur MaxHP : A dépassé 100 ! Reçu {$player->hp}");
        }
        echo "✅  Soin maximal réussi.\n";

        echo "✅ Logique de heal validée.\n";
    }


    private function testArmorRandomRange(): void {
        echo "  [TEST] Vérification du montant aléatoire Armure (1-5)... \n";

        $amounts = [];
        for ($i = 0; $i < 50; $i++) {
            $effect = new ArmorEffect();
            $val = $effect->getAmount();
            
            if ($val < 1 || $val > 5) {
                throw new Exception("Montant hors limites : $val");
            }
            $amounts[$val] = true;
        }

        // Si on a généré 50 potions, on devrait avoir plusieurs valeurs différentes
        if (count($amounts) < 2) {
            throw new Exception("L'aléatoire semble cassé, une seule valeur générée.");
        }
        
        echo "✅ (" . implode(', ', array_keys($amounts)) . ")\n";
    }
    private function testAddArmor(): void {
        echo "\n  [TEST] Vérification de l'ajout d'armure... \n";
        
        $player = new Player(new Position(2, 2), "TestHero");
        $effect = new ArmorEffect();

        // Test : Ajout d'armure
        $initialArmor = $player->armor;
        $effect->apply($player);
        if ($player->armor <= $initialArmor) {
            throw new Exception("Erreur Ajout Armure : Attendu supérieur à $initialArmor, Reçu {$player->armor}");
        }
        echo "✅  Ajout d'armure réussi.\n";

        echo "✅ Logique d'ajout d'armure validée.\n";
    }

    private function testDamageRandomRange(): void {
        echo "  [TEST] Vérification du montant aléatoire Dégâts (1-5)... ";

        $amounts = [];
        for ($i = 0; $i < 50; $i++) {
            $effect = new DamageEffect();
            $val = $effect->getAmount();
            
            if ($val < 1 || $val > 5) {
                throw new Exception("Montant hors limites : $val");
            }
            $amounts[$val] = true;
        }

        if (count($amounts) < 2) {
            throw new Exception("L'aléatoire semble cassé, une seule valeur générée.");
        }
        
        echo "✅ (" . implode(', ', array_keys($amounts)) . ")\n";
    }
    private function testAddDamage(): void {
        echo "\n  [TEST] Vérification de l'ajout de dégâts... \n";
        
        $player = new Player(new Position(2, 2), "TestHero");
        $effect = new DamageEffect();

        // Test : Ajout de dégâts
        $initialDamage = $player->damage;
        $effect->apply($player);
        if ($player->damage <= $initialDamage) {
            throw new Exception("Erreur Ajout de dégats : Attendu supérieur à $initialDamage, Reçu {$player->damage}");
        }
        echo "✅  Ajout de dégâts réussi.\n";

        echo "✅ Logique d'ajout de dégâts validée.\n";
    }
    private function testSpeedRandomRange(): void {
        echo "  [TEST] Vérification du montant aléatoire Vitesse (1-5)... \n";

        $amounts = [];
        for ($i = 0; $i < 50; $i++) {
            $effect = new SpeedEffect();
            $val = $effect->getAmount();
            
            if ($val < 1 || $val > 5) {
                throw new Exception("Montant hors limites : $val");
            }
            $amounts[$val] = true;
        }

        if (count($amounts) < 2) {
            throw new Exception("L'aléatoire semble cassé, une seule valeur générée.");
        }
        
        echo "✅ (" . implode(', ', array_keys($amounts)) . ")\n";
    }
    private function testAddSpeed(): void {
        echo "\n  [TEST] Vérification de l'ajout de vitesse... \n";
        
        $player = new Player(new Position(2, 2), "TestHero");
        $effect = new SpeedEffect();

        // Test : Ajout de vitesse
        $initialSpeed = $player->speed;
        $effect->apply($player);
        if ($player->speed <= $initialSpeed) {
            throw new Exception("Erreur Ajout de vitesse : Attendu supérieur à $initialSpeed, Reçu {$player->speed}");
        }
        echo "✅  Ajout de vitesse réussi.\n";

        echo "✅ Logique d'ajout de vitesse validée.\n";
    }
}