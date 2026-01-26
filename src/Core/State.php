<?php
namespace App\Core;

interface State {
    /**
     * Appelé lors de l'activation de l'état.
     */
    public function enter(Game $game, GameWorld $world, $payload = null): void;

    /**
     * Appelé juste avant de quitter ou de changer d'état.
     */
    public function exit(Game $game, GameWorld $world): void;

    /**
     * Logique de mise à jour (simulation).
     */
    public function update(Game $game, GameWorld $world, int $dt): void;

    /**
     * Affichage graphique.
     */
    public function render(GameWorld $world): void;

    /**
     * Gestion des entrées utilisateur.
     */
    public function handleInput(Game $game, GameWorld $world, string $event): void;
}