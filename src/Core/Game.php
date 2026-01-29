<?php

namespace App\Core;

/**
 * Classe Game : Le "Cerveau" du programme.
 * Cette classe orchestre le cycle de vie du jeu, gère la pile d'états 
 * et assure la liaison entre les entrées utilisateur et la simulation.
 */
class Game {
    /** @var GameWorld Contient toutes les données du monde (joueur, map, items). */
    public GameWorld $world;

    /** @var bool Si false, la boucle run() s'arrête. */
    private bool $running = true;

    /** @var State[] Pile des états (LIFO). Permet de superposer des menus. */
    private array $stateStack = [];

    /** @var State|null L'état actuellement actif au sommet de la pile. */
    private ?State $currentState = null;

    /**
     * Initialise le moteur de jeu et crée le monde de base.
     */
    public function __construct() {
        // Le World est créé ici mais il est indépendant du moteur Game.
        $this->world = new GameWorld();
    }

    // --- GESTION DES ÉTATS (FSM) ---

    /**
     * Ajoute un nouvel état au sommet de la pile et l'active.
     * @param State $state Le nouvel état à charger (ex: PickItemState).
     * @param mixed $payload Données à transmettre au nouvel état.
     */
    public function pushState(State $state, $payload = null): void {
        $this->stateStack[] = $state;
        $this->currentState = $state;

        // On déclenche l'entrée de l'état en lui passant les accès nécessaires.
        $this->currentState->enter($this, $this->world, $payload);
    }

    /**
     * Retire l'état actuel pour revenir à l'état précédent.
     */
    public function popState(): void {
        if (count($this->stateStack) > 1) {
            // Nettoyage de l'état sortant
            $this->currentState->exit($this, $this->world);
            
            array_pop($this->stateStack);
            
            // Le nouvel état actif devient le précédent dans la pile
            $this->currentState = end($this->stateStack);
        }
    }

    /**
     * Remplace toute la pile par un seul nouvel état.
     * Utile pour passer d'un menu principal à une partie.
     */
    public function changeState(State $state, $payload = null): void {
        // On vide proprement la pile actuelle
        foreach ($this->stateStack as $s) {
            $s->exit($this, $this->world);
        }
        
        $this->stateStack = [];
        $this->pushState($state, $payload);
    }

    // --- BOUCLE DE JEU ---

    /**
     * Lance la boucle principale du jeu.
     * Gère le cycle : Entrée -> Mise à jour -> Rendu.
     */
    public function run(): void {
        while ($this->running && $this->currentState !== null) {
            $this->currentState->render($this->world);
            $input = $this->readInput();
            if ($input === 'Q') {
                $this->stop();
                break;
            }
            $this->currentState->handleInput($this, $this->world, $input);
            $this->currentState->update($this, $this->world, 1);
        }
    }

    public function stop(): void {
        $this->running = false;
    }

    /**
     * Capture l'entrée clavier de l'utilisateur.
     */
    private function readInput(): string {
        // Désactive l'attente de la touche Entrée et l'affichage des caractères tapés
        system("stty -icanon -echo");
        
        // Lit exactement 1 caractère sur le flux d'entrée standard
        $char = fread(STDIN, 1);
        
        // Restaure le mode normal (facultatif ici, mais propre)
        system("stty icanon echo");
        
        return $char;
    }

    /**
     * Remplace le monde actuel par un nouveau
     */
    public function setWorld(GameWorld $world): void {
        $this->world = $world;
    }
}