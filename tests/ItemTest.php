<?php

use App\Core\Position;
use App\Items\Item;
use App\Items\HealEffect;
use App\Entities\Player;
use App\World\Map;
use App\Factories\ItemFactory;

class ItemTest {

    public function run(): void {
        $this->testVisualBufferWithAllItems();
        // $this->testHealLogic();
    }

    /**
     * Teste le rendu complet de la carte via le buffer getFullFrame
     */
    private function testVisualBufferWithAllItems(): void {
        echo "  [TEST] Affichage du BUFFER complet (Joueur + 4 Items) :\n\n";
        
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

//     /**
//      * Teste la logique de soin (Normal et Plafond MaxHP)
//      */
//     private function testHealLogic(): void {
//         echo "\n  [TEST] Vérification de la logique de soin... ";
        
//         $player = new Player(new Position(2, 2), "TestHero");
//         $effect = new HealEffect(25);

//         // Test 1 : Soin classique (70 -> 95)
//         $player->hp = 70;
//         $effect->apply($player);
//         if ($player->hp !== 95) {
//             throw new Exception("Erreur Soin : Attendu 95, Reçu {$player->hp}");
//         }

//         // Test 2 : Plafonnement MaxHP (95 -> 100)
//         $effect->apply($player);
//         if ($player->hp > 100) {
//             throw new Exception("Erreur MaxHP : A dépassé 100 ! Reçu {$player->hp}");
//         }

//         echo "✅ Logique validée.\n";
//     }
}