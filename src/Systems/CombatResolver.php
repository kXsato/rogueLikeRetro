<?php
namespace App\Systems;

use App\Entities\Entity;

final class CombatResolver
{
    public function resolve(Entity $attacker, Entity $defender, IAttackStrategy $strategy, int $day = 1): CombatResult
    {
        $hpBefore  = (int) $defender->hp;
        $rawDamage = max(0, (int) $strategy->computeBaseDamage($attacker, $defender));

        // Multiplicateur de difficulté (uniquement quand l'attaquant est un monstre)
        $multiplier = 1.0;
        if ($attacker instanceof \App\Entities\Monster) {
            $multiplier = DifficultyScaler::damageMultiplierForDay($day);
            $rawDamage  = (int) round($rawDamage * $multiplier);
        }

        $finalDamage = $this->applyMitigation($rawDamage, $defender);

        $defender->hp = max(0, $defender->hp - $finalDamage);

        $killed    = $defender->hp <= 0;
        $expGained = 0;

        // XP simple: on transfère l'xp "valeur" du défenseur si l'attaquant sait gérer l'xp.
        if ($killed) {
            $expValue = max(0, (int) $defender->exp);
            if ($expValue > 0 && method_exists($attacker, 'updateExp')) {
                $attacker->updateExp($expValue);
                $expGained = $expValue;
            }
        }

        // --- Narration simple, style tour par tour ---
        $defenderHpAfter = (int) $defender->hp;
        $defenderArm     = (int) ($defender->armor ?? 0);

        $messages = [];

        $attackerRole = $attacker instanceof \App\Entities\Monster ? 'Ennemi' : 'Héros';
        $defenderRole = $defender instanceof \App\Entities\Monster ? 'Ennemi' : 'Héros';

        $messages[] = "[{$attackerRole}] {$attacker->name} attaque [{$defenderRole}] {$defender->name} ({$strategy->getName()})";
        $messages[] = "   → Dégâts : {$finalDamage} (force {$rawDamage}, armure {$defenderArm}) | HP {$hpBefore} → {$defenderHpAfter}";

        if ($killed) {
            $messages[] = "{$defender->name} est vaincu.";
            $messages[] = "=== VAINQUEUR DU COMBAT : {$attacker->name} ({$attackerRole}) ===";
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
            messages: $messages,
        );
    }

    private function applyMitigation(int $damage, Entity $defender): int
    {
        // Mitigation simple: l'armure absorbe en fixe.
        $reduced = $damage - max(0, (int) $defender->armor);
        return max(0, $reduced);
    }
}

