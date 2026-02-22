.DEFAULT_GOAL := help
DC = docker compose
EXEC = $(DC) exec game

# ─────────────────────────────────────────────
#  help
# ─────────────────────────────────────────────

.PHONY: help
help: ## Affiche cette aide
	@grep -E '^[a-zA-Z._-]+:.*?## .*$$' $(MAKEFILE_LIST) \
		| awk 'BEGIN {FS = ":.*?## "}; {printf "  \033[36m%-22s\033[0m %s\n", $$1, $$2}'

# ─────────────────────────────────────────────
#  env — environnement Docker
# ─────────────────────────────────────────────

.PHONY: env.build
env.build: ## Construit l'image Docker
	$(DC) build

.PHONY: env.up
env.up: ## Démarre les services en arrière-plan
	$(DC) up -d

.PHONY: env.down
env.down: ## Arrête et supprime les conteneurs
	$(DC) down

.PHONY: env.shell
env.shell: ## Ouvre un shell Bash dans le conteneur
	$(EXEC) bash

.PHONY: env.logs
env.logs: ## Affiche les logs du conteneur
	$(DC) logs -f game

# ─────────────────────────────────────────────
#  game — lancer le jeu
# ─────────────────────────────────────────────

.PHONY: game.run
game.run: ## Lance le jeu (mode interactif)
	$(DC) run --rm game

# ─────────────────────────────────────────────
#  deps — gestion des dépendances Composer
# ─────────────────────────────────────────────

.PHONY: deps.install
deps.install: ## Installe les dépendances Composer (fonctionne sans conteneur actif)
	$(DC) run --rm --entrypoint composer game install

.PHONY: deps.autoload
deps.autoload: ## Régénère l'autoloader PSR-4 (fonctionne sans conteneur actif)
	$(DC) run --rm --entrypoint composer game dump-autoload

# ─────────────────────────────────────────────
#  test — tests PHPUnit & TestRunner
# ─────────────────────────────────────────────

.PHONY: test.all
test.all: ## Lance toute la suite PHPUnit
	$(EXEC) ./vendor/bin/phpunit tests

.PHONY: test.runner
test.runner: ## Lance le TestRunner personnalisé
	$(EXEC) php tests/TestRunner.php

.PHONY: test.file
test.file: ## Lance un fichier de test précis  → make test.file FILE=tests/MonsterTest.php
	$(EXEC) ./vendor/bin/phpunit $(FILE)

.PHONY: test.coverage
test.coverage: ## Génère un rapport de couverture HTML (nécessite Xdebug)
	$(EXEC) ./vendor/bin/phpunit tests --coverage-html coverage/
