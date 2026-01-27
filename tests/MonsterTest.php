<?php

use App\Core\Position;
use App\Factories\MonsterFactory;
use App\Strategies\DijkstraMoveStrategy;
use App\Strategies\RandomMoveStrategy;
use App\World\Map;
use App\Entities\Player;

class MonsterTest {
    
    /**
     * Point d'entrée pour ton TestRunner
     */
    public function run(): void {
        $this->testExistence();
        $this->testStrategies();
        $this->testRendering();
    }

    private function testExistence(): void {
        echo "  [TEST] Vérification de la Factory... ";
        $factory = new MonsterFactory();
        $pos = new Position(0, 0);

        $orc = $factory->createMonster('orc', $pos);
        $slime = $factory->createMonster('slime', $pos);

        if ($orc->name !== "Orc Guerrier" || $slime->name !== "Slime visqueux") {
            throw new Exception("Noms de monstres incorrects.");
        }
        echo "✅\n";
    }

    private function testStrategies(): void {
        echo "  [TEST] Patterns de mouvement... ";
        $factory = new MonsterFactory();
        $pos = new Position(0, 0);

        $orc = $factory->createMonster('orc', $pos);
        $slime = $factory->createMonster('slime', $pos);

        if (!($orc->getMoveStrategy() instanceof DijkstraMoveStrategy)) {
            throw new Exception("L'Orc n'a pas la stratégie Dijkstra.");
        }
        if (!($slime->getMoveStrategy() instanceof RandomMoveStrategy)) {
            throw new Exception("Le Slime n'a pas la stratégie Random.");
        }
        echo "✅\n";
    }

    private function testRendering(): void {
        echo "  [TEST] Rendu visuel (Couleurs/Symboles)... ";
        $map = new Map(5, 5);
        $player = new Player(new Position(0, 0), "Hero");
        $orc = (new MonsterFactory())->createMonster('orc', new Position(1, 1));

        $output = $map->renderRow(1, $player, [$orc]);

        // Vérifie la présence du symbole et du code couleur rouge
        if (strpos($output, 'O') === false || strpos($output, "\033[1;31m") === false) {
            throw new Exception("L'Orc ne s'affiche pas correctement en rouge.");
        }
        echo "✅\n";
    }
}