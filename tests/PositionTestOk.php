<?php
use App\Core\Position;

class PositionTest {
    private Position $sharedPos;

    public function __construct() {
        // On crée une position de référence (ex: le centre d'une petite grille)
        $this->sharedPos = new Position(5, 5);
    }

    public function run(): void {
        $this->it("doit retourner les bonnes coordonnées initiales", function() {
            return $this->sharedPos->x === 5 && $this->sharedPos->y === 5;
        });

        $this->it("doit valider que deux positions identiques sont égales", function() {
            $anotherPos = new Position(5, 5);
            return $this->sharedPos->equals($anotherPos) === true;
        });

        $this->it("doit valider que deux positions différentes ne sont pas égales", function() {
            $differentPos = new Position(0, 0);
            return $this->sharedPos->equals($differentPos) === false;
        });

        $this->it("doit calculer correctement la distance entre deux points", function() {
            // Distance entre (0,0) et (3,4) doit être 5 (théorème de Pythagore)
            $p1 = new Position(0, 0);
            $p2 = new Position(3, 4);
            return $p1->distanceTo($p2) == 5.0;
        });
    }

    /**
     * Méthode utilitaire pour l'affichage des tests
     */
    private function it(string $description, callable $test): void {
        echo "  - Test : $description ";
        if ($test()) {
            echo "✅\n";
        } else {
            throw new Exception("Échec : $description");
        }
    }
}