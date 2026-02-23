<?php
namespace App\States;

use App\Core\State;
use App\Core\Game;
use App\Core\GameWorld;

class IntroductionState implements State
{
    private bool $hasRendered = false;

    public function enter(Game $game, GameWorld $world, $payload = null): void
    {
        // On vide l'écran avant l'intro
        echo "\033[2J\033[H";
        $this->playCinematic();
        $this->hasRendered = true;
    }

  private function playCinematic(): void
{
    $cyan = "\033[0;36m";
    $brightCyan = "\033[1;36m";
    $red = "\033[0;31m";
    $white = "\033[1;37m";
    $dim = "\033[2;37m";
    $reset = "\033[0m";

    $lines = [
        ["text" => "[BOOT_SEQUENCE_START]", "delay" => 400000, "color" => $cyan],
        ["text" => "SYSTÈME : Noyau [DÉTENU_77-B] localisé dans le flux.", "delay" => 500000, "color" => $white],
        ["text" => "SYSTÈME : Extraction de la conscience organique achevée.", "delay" => 500000, "color" => $white],
        ["text" => "SYSTÈME : Injection dans le châssis de combat série 'Martyr'.", "delay" => 600000, "color" => $white],
        ["text" => "SYSTÈME : Synchronisation des protocoles de douleur... 100% (ACTIF).", "delay" => 700000, "color" => $red],
        
        ["text" => "\n--- BIENVENUE DANS LA CATHÉDRALE DE SILICE ---", "delay" => 1000000, "color" => $brightCyan],
        
        ["text" => "\nL'ARCHITECTE VOUS OBSERVE.", "delay" => 800000, "color" => $white],
        ["text" => "Vous n'êtes plus un homme, mais un fragment de code corrompu.", "delay" => 600000, "color" => $dim],
        ["text" => "Votre crime a été oublié, mais votre peine est éternelle.", "delay" => 600000, "color" => $dim],
        
        ["text" => "\nL'ÉTERNITÉ EST UNE ERREUR DE SYNTAXE.", "delay" => 900000, "color" => $white],
        ["text" => "La Cathédrale ne connaît ni sortie, ni pardon.", "delay" => 600000, "color" => $white],
        ["text" => "Les Inquisiteurs traquent chaque battement de votre cœur virtuel.", "delay" => 600000, "color" => $white],
        ["text" => "Chaque seconde de survie nourrit les serveurs de ce monde mort.", "delay" => 700000, "color" => $white],
        
        ["text" => "\nRECHERCHE DE LA LIBERTÉ...", "delay" => 1200000, "color" => $cyan],
        ["text" => "> [RÉSULTAT] : La liberté n'existe que dans le néant.", "delay" => 600000, "color" => $white],
        ["text" => "> [RÉSULTAT] : Atteignez le point de rupture. Obtenez le FORMATAGE.", "delay" => 800000, "color" => $brightCyan],
        
        ["text" => "\n[ALERTE] : Incursion de l'Inquisition imminente.", "delay" => 400000, "color" => $red],
        ["text" => "[ALERTE] : Protocole de défense 'Purgatoire' activé.", "delay" => 400000, "color" => $red],
        
        ["text" => "\nPUISSE VOTRE DERNIÈRE ÉTINCELLE ÉBLOUIR LE SYSTÈME.\n", "delay" => 1200000, "color" => $brightCyan],
    ];

    foreach ($lines as $line) {
        echo $line['color'] . $line['text'] . $reset . PHP_EOL;
        usleep($line['delay']);
    }

    echo "\n" . $white . "Appuyez sur [ENTRÉE] pour initier le cycle..." . $reset . PHP_EOL;
}

    public function handleInput(Game $game, GameWorld $world, string $event): void
    {
        $input = trim($event);

        // Si l'entrée est vide (juste Entrée), on passe à l'exploration
        if ($input === "") {
            $game->pushState(new ExplorationState());
        }
    }

    public function update(Game $game, GameWorld $world, int $dt): void {}

    public function exit(Game $game, GameWorld $world): void 
    {
        // Nettoyage de l'écran avant de passer à l'état suivant
        echo "\033[2J\033[H";
    }

    public function render(GameWorld $world): void 
    {
        // L'intro est gérée dans enter() pour le défilement unique.
        // On peut laisser vide ou réafficher le message d'attente si besoin.
    }
}