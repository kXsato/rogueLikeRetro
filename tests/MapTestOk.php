<?php
use App\World\Map;
use App\World\Tile;
use App\Core\Position;

class MapTest {
    private Map $sharedMap;

    public function __construct() {
        // On crée la map une seule fois pour toute la classe
        $this->sharedMap = new Map(10, 5);
    }

    public function run(): void {
        $this->it("doit avoir les bonnes dimensions initiales", function() {
            return $this->sharedMap->getWidth() === 10 && $this->sharedMap->getHeight() === 5;
        });

        $this->it("doit être marchable partout au début", function() {
            $pos = new Position(0, 0);
            return $this->sharedMap->isWalkable($pos) === true;
        });

        $this->it("doit ajouter un mur et bloquer le passage", function() {
            $pos = new Position(5, 2);
            // On modifie l'objet partagé
            $this->sharedMap->setTile(5, 2, new Tile($pos, true, '#'));
            return $this->sharedMap->isWalkable($pos) === false;
        });

        $this->it("doit afficher l'état final de la map unique", function() {
           echo "\n------------Rendu de la map------------\n";
            echo "\n" . $this->sharedMap->render() . "\n";
            echo"---------------------------------------\n";
            return true;
        });
    }

    private function it(string $description, callable $test): void {
        echo "  - Test : $description ";
        if ($test()) {
            echo "✅\n";
        } else {
            throw new Exception("Échec : $description");
        }
    }
}