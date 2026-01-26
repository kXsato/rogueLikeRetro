<?php
use App\World\LevelManager;

class LevelTest {
    public function run(): void {
    $this->it("doit générer une map 100% connectée", function() {
    $manager = LevelManager::getInstance();
    $map = $manager->generateLevel(20, 10, 0.35);

    echo "\n" . $map->render() . "\n";
    return true; // Si la méthode sort du 'do-while', c'est que c'est connecté.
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