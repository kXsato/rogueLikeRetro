<?php
namespace App\Core;

/**
 * Interface State : Définit le contrat pour tous les états du jeu (Menu, Exploration, Combat).
 * Elle permet de séparer la logique de chaque phase de jeu.
 */
interface State {
    /**
     * Exécuté une seule fois lors de l'activation de l'état.
     * @param Game $game Instance du moteur principal (pour changer d'état).
     * @param GameWorld $world Instance des données (pour modifier le joueur, la map).
     * @param mixed $payload Données optionnelles passées à l'état (ex: un Item).
     */
    public function enter(Game $game, GameWorld $world, $payload = null): void;

    /**
     * Exécuté juste avant de détruire l'état ou de passer au suivant.
     */
    public function exit(Game $game, GameWorld $world): void;

    /**
     * Boucle de calcul : mise à jour de la logique (IA, timers).
     * @param int $dt DeltaTime (temps écoulé).
     */
    public function update(Game $game, GameWorld $world, int $dt): void;

    /**
     * Boucle d'affichage : rendu visuel du monde.
     */
    public function render(GameWorld $world): void;

    /**
     * Gestion des interactions clavier / utilisateur.
     * @param string $event La touche pressée.
     */
    public function handleInput(Game $game, GameWorld $world, string $event): void;
}