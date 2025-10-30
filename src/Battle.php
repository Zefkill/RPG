<?php

namespace Rpg;

class Battle
{
    private int $maxRounds = 90; // Maximum number of rounds in a battle
    /**
     * @var string[] Array of battle log messages
     */
    private array $battleLog = [];
    private int $fighter1OriginalHealth;
    private int $fighter2OriginalHealth;
    private Character $fighter1;
    private Character $fighter2;
    private int $roundNumber = 0;
    /**
     * @var array<string, string|null> Associative array of selected attacks for each fighter
     */
    private array $selectedAttacks = ['fighter1' => null, 'fighter2' => null];

    public function __construct(Character $fighter1, Character $fighter2)
    {
        $this->fighter1 = $fighter1;
        $this->fighter2 = $fighter2;

        $this->fighter1OriginalHealth = $fighter1->getHealth();
        $this->fighter2OriginalHealth = $fighter2->getHealth();

        $this->fighter1->resetTempStats();
        $this->fighter2->resetTempStats();

        $this->battleLog[] = "Battle Start!";
    }

    public function setAttackForFighter(Character $fighter, ?string $attackName): void
    {
        if ($fighter === $this->fighter1) {
            $this->selectedAttacks['fighter1'] = $attackName;
        } elseif ($fighter === $this->fighter2) {
            $this->selectedAttacks['fighter2'] = $attackName;
        }
    }

    /**
     * Returns the battle log.
     *
     * @return string[] Array of battle log messages
     */
    public function getBattleLog(): array
    {
        return $this->battleLog;
    }

    public function getFighter1(): Character
    {
        return $this->fighter1;
    }

    public function getFighter2(): Character
    {
        return $this->fighter2;
    }

    public function getFighter1OriginalHealth(): int
    {
        return $this->fighter1OriginalHealth;
    }

    public function getFighter2OriginalHealth(): int
    {
        return $this->fighter2OriginalHealth;
    }

    public function executeTurn(): void
    {
        if ($this->roundNumber >= $this->maxRounds) {
            $this->battleLog[] = "Maximum number of rounds ({$this->maxRounds}) reached. The battle ends in a draw.";
            return;
        }

        $this->roundNumber++;

        $attack1 = $this->selectedAttacks['fighter1'];
        if ($attack1 !== null) {
            $this->executeAttack($this->fighter1, $this->fighter2, $attack1);
        } else {
            $this->executeAttack($this->fighter1, $this->fighter2);
        }

        if ($this->fighter2->getHealth() <= 0) {
            $this->battleLog[] = "{$this->fighter2->getName()} has been defeated!";
            return;
        }

        $attack2 = $this->selectedAttacks['fighter2'];
        if ($attack2 !== null) {
            $this->executeAttack($this->fighter2, $this->fighter1, $attack2);
        } else {
            $this->executeAttack($this->fighter2, $this->fighter1);
        }

        if ($this->fighter1->getHealth() <= 0) {
            $this->battleLog[] = "{$this->fighter1->getName()} has been defeated!";
        }

        $this->selectedAttacks = ['fighter1' => null, 'fighter2' => null];
        $this->fighter1->resetTempStats();
        $this->fighter2->resetTempStats();
    }

    public function endBattle(): void
    {
        $this->fighter1->setHealth($this->fighter1OriginalHealth);
        $this->fighter2->setHealth($this->fighter2OriginalHealth);

        $this->fighter1->resetAttributes();
        $this->fighter2->resetAttributes();

        $this->battleLog = [];
        $this->battleLog[] = "Battle ended. Fighters' health and attributes reset.";
    }

    private function executeAttack(Character $attacker, Character $defender, ?string $specialAttack = null): void
    {
        if ($specialAttack !== null) {
            $result = $attacker->executeSpecialAttack($specialAttack, $defender);
            $this->battleLog[] = $result;
        } else {
            $damage = $this->calculateDamage($attacker, $defender);
            $defender->takeDamage($damage);
            $this->battleLog[] = "{$attacker->getName()} attacks {$defender->getName()} for {$damage} damage.";
        }

        if ($defender->getHealth() <= 0) {
            $this->battleLog[] = "{$defender->getName()} has been defeated!";
            $this->battleLog[] = "{$attacker->getName()} has won!";
        }
    }

    private function calculateDamage(Character $attacker, Character $defender): int
    {
        $randomFactor = mt_rand(70, 100) / 100;
        $damageBeforeDefense = $attacker->getAttack() * $randomFactor;
        $damage = max(0, $damageBeforeDefense - $defender->getDefense());
        return (int)round($damage);
    }

    public function getRoundNumber(): int
    {
        return $this->roundNumber;
    }

    public function setRoundNumber(int $roundNumber): void
    {
        $this->roundNumber = $roundNumber;
    }
}