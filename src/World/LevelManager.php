<?php
namespace App\World;

use App\Core\Position;

class LevelManager {
    // Symboles Extended ASCII
    private const SYM_OUTER_WALL = "\u{2588}"; // █ - Bordure indestructible
    private const SYM_INNER_WALL = "\u{2593}"; // ▓ - Obstacle destructible/intérieur
    private const SYM_FLOOR      = "\u{00B7}"; // · - Sol (middle dot)

    private static ?LevelManager $instance = null;

    private function __construct() {}

    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Génère un niveau en utilisant l'algorithme Drunkard's Walk optimisé.
     * * @param int $width Largeur de la map
     * @param int $height Hauteur de la map
     * @param float $fillPercent Pourcentage de vide souhaité (0.35 = 35%)
     * @return Map
     */
    public function generateLevel(int $width, int $height, float $fillPercent = 0.38): Map {
        $map = new Map($width, $height);

        // 1. Initialisation : On remplit tout de murs en marquant les bords
        $this->initializeSolidMap($map, $width, $height);

        // 2. Configuration de l'ivrogne
        $targetFloorCount = (int)($width * $height * $fillPercent);
        $currentFloorCount = 0;
        
        // Point de départ au centre
        $cx = (int)($width / 2);
        $cy = (int)($height / 2);

        // Paramètres de mouvement (Inertie)
        $directions = [[0, 1], [0, -1], [1, 0], [-1, 0]]; // Bas, Haut, Droite, Gauche
        $lastDir = $directions[array_rand($directions)];
        $stepsInSameDir = 0;

        // 3. Boucle de creusement
        while ($currentFloorCount < $targetFloorCount) {
            $currentTile = $map->getTile($cx, $cy);

            // On creuse uniquement si c'est un mur intérieur
            if ($currentTile->isObstacle && $currentTile->symbol === self::SYM_INNER_WALL) {
                $map->setTile($cx, $cy, new Tile(new Position($cx, $cy), false, self::SYM_FLOOR));
                $currentFloorCount++;
            }

            // --- GESTION DE L'INERTIE ---
            // On change de direction après un nombre de pas aléatoire (entre 1 et 4)
            if ($stepsInSameDir >= mt_rand(1, 4)) {
                $lastDir = $directions[array_rand($directions)];
                $stepsInSameDir = 0;
            }

            // On avance
            $cx += $lastDir[0];
            $cy += $lastDir[1];
            $stepsInSameDir++;

            // --- GESTION DES BORDURES (REBOND) ---
            // On empêche l'ivrogne de toucher ou de creuser la bordure extérieure (index 0 et max)
            if ($cx <= 1 || $cx >= $width - 2 || $cy <= 1 || $cy >= $height - 2) {
                $cx = max(1, min($width - 2, $cx));
                $cy = max(1, min($height - 2, $cy));
                // Changement de direction immédiat après collision
                $lastDir = $directions[array_rand($directions)];
                $stepsInSameDir = 0;
            }
        }

        return $map;
    }

    /**
     * Remplit la map de murs et définit la bordure extérieure.
     */
    private function initializeSolidMap(Map $map, int $width, int $height): void {
        for ($y = 0; $y < $height; $y++) {
            for ($x = 0; $x < $width; $x++) {
                $isEdge = ($x === 0 || $x === $width - 1 || $y === 0 || $y === $height - 1);
                
                $symbol = $isEdge ? self::SYM_OUTER_WALL : self::SYM_INNER_WALL;
                
                $map->setTile($x, $y, new Tile(
                    new Position($x, $y), 
                    true, // Tout est obstacle au début
                    $symbol
                ));
            }
        }
    }
}