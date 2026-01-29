<?php
namespace App\Systems;

use App\Entities\Entity;
use App\Entities\Monster;

final class CombatResolver
{
    public function resolve(Entity $attacker, Entity $defender, IAttackStrategy $strategy, int $day = 1): CombatResult
    {
        $hpBefore = (int) $defender->hp;
        
        // 1. Calcul des dégâts de base via la stratégie
        $rawDamage = max(0, (int) $strategy->computeBaseDamage($attacker, $defender));

        // 2. Scaling de difficulté (uniquement si c'est un Monstre qui attaque)
        if ($attacker instanceof Monster) {
            $multiplier = DifficultyScaler::damageMultiplierForDay($day);
            $rawDamage  = (int) round($rawDamage * $multiplier);
        }

        // 3. Réduction par l'armure
        $finalDamage = $this->applyMitigation($rawDamage, $defender);

        // 4. Application des dégâts
        $defender->hp = max(0, $defender->hp - $finalDamage);

        $killed    = $defender->hp <= 0;
        $expGained = 0;

        // 5. Gestion de l'XP en cas de mort
        if ($killed) {
            // On vérifie si l'entité a une propriété 'expValue' ou 'exp'
            $expValue = isset($defender->expValue) ? $defender->expValue : 0;
            
            if ($expValue > 0 && method_exists($attacker, 'updateExp')) {
                $attacker->updateExp($expValue);
                $expGained = $expValue;
            }
        }

        // 6. Construction des messages de log
        $messages = [
            "{$attacker->name} attaque {$defender->name} !",
            "Dégâts infligés : {$finalDamage} (Armure : {$defender->armor})",
        ];

        if ($killed) {
            $messages[] = "{$defender->name} est vaincu !";
            if ($expGained > 0) {
                $messages[] = "{$attacker->name} gagne {$expGained} XP.";
            }
        }

        return new CombatResult(
            attacker: $attacker,
            defender: $defender,
            strategyName: $strategy->getName(),
            rawDamage: $rawDamage,
            finalDamage: $finalDamage,
            defenderHpBefore: $hpBefore,
            defenderHpAfter: (int) $defender->hp,
            defenderKilled: $killed,
            expGained: $expGained,
            messages: $messages
        );
    }

    private function applyMitigation(int $damage, Entity $defender): int
    {
        // L'armure réduit les dégâts de façon fixe (min 0)
        $reduced = $damage - (int)$defender->armor;
        return max(0, $reduced);
    }
}