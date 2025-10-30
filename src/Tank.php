<?php

namespace Rpg;

class Tank extends Character
{
    private int $shield = 50;
    private int $originalShield;

    public function __construct(string $name, int $health, int $attack, int $defense = 10, int $range = 1, int $shield = 50)
    {
        parent::__construct($name, 'Tank', $health, $attack, $defense, $range);
        $this->originalShield = $shield;
        $this->shield = $shield;
        $this->specialAttacks = ['barrierShield', 'taunt'];
    }

    /**
     * @param int $shield
     */
    public function setShield(int $shield): void
    {
        $this->shield = $shield;
    }

    /**
     * @return int
     */
    public function getShield(): int
    {
        return $this->shield;
    }


    public function activateBarrierShield(): string
    {
        if ($this->shield < 15) {
            return "Error: Not enough shield durability to activate Barrier Shield.";
        }

        // Verhoog defense met 100% en verlaag attack naar 50%
        $originalDefense = $this->getDefense() - $this->tempDefense; // Exclude temporary modifiers
        $originalAttack = $this->getAttack() - $this->tempAttack;   // Exclude temporary modifiers

        $this->modifyTemporaryStats((int)($originalAttack * 0.5), (int)($originalDefense * 2));

        // Verminder de shield durability
        $this->shield -= 15;

        return $this->getName() . " Raised shield for maximum defense! Attack reduced by 50%.";
    }

    public function performTaunt(): string
    {
        if ($this->shield < 10) {
            return "Not enough Energy to perform Poison Dagger!";
        }

        $this->shield -= 10;

        $originalAttack = $this->getAttack() - $this->tempAttack;
        $originalDefense = $this->getDefense() - $this->tempDefense;

        $attackMod = (int)round($originalAttack * 0.4);
        $defenseMod = (int)round($originalDefense * 1.3);

        $modMessage = $this->modifyTemporaryStats($attackMod, $defenseMod);

        return $modMessage . " {$this->getName()} performed a poison dagger attack with {$attackMod} power! Defense reduced by 30%.";
    }

    public function executeSpecialAttack(string $attackName, Character $opponent): string
    {
        switch ($attackName) {
            case 'barrierShield':
                return $this->activateBarrierShield(); // No direct damage for this ability
            case 'taunt':
                $message = $this->performTaunt();
                $damage = $this->getAttack();
                $opponent->takeDamage($damage);
                return $message . " Dealt {$damage} damage to {$opponent->getName()}.";
            default:
                return "Unknown special attack: {$attackName}";
        }
    }
    public function resetAttributes(): void
    {
        $this->shield = $this->originalShield;
        $this->resetTempStats();
        }

        public function getSummary(): string
        {
            $summary = parent::getSummary();
            $summary .= " This tank has a shield with {$this->shield} durability.";
            return $summary;

        }

    /**
     * @return int
     */
    public function getOriginalShield(): int
    {
        return $this->originalShield;
    }
    }
