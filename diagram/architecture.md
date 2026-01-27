/rogue-php
├── bin/
│ └── game.php # Point d'entrée (le fichier qu'on lance)
├── src/
│ ├── Core/ # Le "Moteur" du jeu
│ │ ├── Game.php
│ │ ├── GameWorld.php
│ │ ├── State.php # Interface des états
│ │ ├── Position.php # Value Object (Data)
│ │ └── TimeManager.php # Gestion des ticks/temps
│ ├── States/ # Les implémentations de la machine à états
│ │ ├── ExplorationState.php
│ │ └── CombatState.php
│ ├── World/ # Tout ce qui concerne la carte
│ │ ├── Map.php
│ │ ├── Tile.php
│ │ └── LevelManager.php # Singleton / Générateur
│ ├── Entities/ # Les acteurs du jeu
│ │ ├── Entity.php # Classe abstraite parente
│ │ ├── Player.php
│ │ ├── Monster.php
│ │ ├── MonsterFactory.php # Factory Pattern
│ ├── Managers/
│ │ ├── TimeManager.php # Gestion des ticks/temps
│ │ └── LevelManager.php # Singleton / Générateur
│ ├── Factories/
│ │ ├── MonsterFactory.php # Factory Pattern
│ │ └── ItemFactory.php
│ ├── Strategies/
│ │ ├──
│ ├── Items/ # Système d'objets
│ │ ├── Item.php
│ │ └── Effects/ # Stratégies d'effets d'objets
│ ├── Systems/ # Logique métier transverse
│ │ └── CombatManager.php
│ └── UI/ # Rendu Terminal (View)
│ └── TerminalRenderer.php
├── composer.json # Pour l'autoloading
└── vendor/ # Généré par Composernamespace App\Tests;
