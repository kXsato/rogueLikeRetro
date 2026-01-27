# ⚔️ RogueLikeRetro — Projet de cours

## Description

- Projet de cours : un rogue-like rétro développé dans le cadre du module CDA.
- Objectif : implémenter les mécaniques de base d'un rogue-like (génération procédurale, système de combat, inventaire, sauvegarde).
- Language : PHP

## Liens utiles

- Diagrammes de conception : ./diagram/
- Doc Mermaid : https://docs.mermaidchart.com/mermaid-oss/intro/index.html
- mail du prof j.eritzing@gmail.com
- linkedin [Jonathan Eritzian](https://www.linkedin.com/in/jeritzian/)

## Auteurs

- Équipe CDA — Hentsch Cécile

## Notes

- Mettre à jour les chemins relatifs vers ./diagram/ si l'organisation des fichiers change.
- Mettre à jour la doc
- Pour lancer les sripts de test il faut retirer les noms des scripts finissent par Test.
- Commande de test sous docker : docker compose exec game php tests/TestRunner.php

# 🚀 Installation

## 1. Prérequis

Docker et Docker Compose installés sur votre machine.

Un terminal (Bash, Zsh ou PowerShell).

## 2. Clonage et configuration

### Cloner le projet

```Bash
git clone <url-du-repo>
cd php-rogue-game
```

### Lancer les conteneurs

```
docker compose up -d
```

## 3. Dépendances

### Installez les bibliothèques (PHPUnit, etc.) directement via le conteneur :

```Bash

docker compose exec game composer install
```

## 🎮 Lancer le jeu

Pour démarrer l'aventure dans votre console :

```Bash

docker compose exec game php bin/game.php
```

## Commandes de jeu :

Z, Q, S, D : Se déplacer sur la carte.

Q : Quitter le jeu proprement.

Le jeu utilise un système de Buffer String pour un affichage fluide sans clignotement.

# 🧪 Tests Unitaires

Le projet utilise PHPUnit pour valider la logique des entités et des algorithmes (comme le pathfinding Dijkstra).

### Lancer tous les tests

```Bash

docker compose exec game ./vendor/bin/phpunit tests
```

### Lancer un test spécifique (ex: Monster)

```Bash
docker compose exec game ./vendor/bin/phpunit tests/Unit/Entity/MonsterTest.php
```

# 🏗️ Architecture du projet

Le projet suit une architecture découplée pour faciliter l'évolution :

Core/ : Le moteur (Game, GameWorld, Position).

States/ : Gestion des états du jeu (Exploration, Combat).

Entity/ : Personnages et Monstres (Héritage d'Entity).

Strategies/ : Comportements interchangeables (Mouvement Dijkstra, Attack Patterns).

Managers/ : Logique métier globale (CombatManager, TimeManager).

# 🛠️ Commandes Utiles (Docker)

Recréer l'autoloader (si vous ajoutez des classes) : docker compose exec app composer dump-autoload

Accéder au shell du conteneur :

```Bash
docker compose exec app bash
```

Arrêter les services :

```Bash
docker compose down
```
