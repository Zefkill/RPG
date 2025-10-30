<?php

namespace Rpg;

class Warrior extends Character
{
    private int $rage = 100;
    private int $originalRage;

    public function __construct(string $name, int $health, int $attack, int $defense, int $range, int $rage)
    {
        parent::__construct($name, "Warrior", $health, $attack, $defense, $range);
        $this->originalRage = $rage;
        $this->rage = $rage;
        $this->specialAttacks = ['rageAttack', 'whirlwind'];
    }

    /**
     * @param int $rage
     */
    public function setRage(int $rage): void
    {
        $this->rage = $rage;
    }

    public function getRage(): int
    {
        return $this->rage;
    }

    public function performRageAttack(): string
    {
        if ($this->rage >= 25) {
            $this->rage -= 25;

            $attackMod = (int)round($this->attack * 0.75);
            $defenseMod = (int)round($this->defense * -0.3);

            $modMessage = $this->modifyTemporaryStats($attackMod, $defenseMod);

            return $modMessage . " {$this->getName()} performed a rage attack with {$attackMod} power! Defense reduced by 30%.";
        } else {
            return "Not enough Rage to perform Rage attack!";
        }
    }


    public function performWhirlwind(): string
    {
        if ($this->rage < 35) {
            return "Not enough Rage to perform Whirlwind!";
        }

        // Reduce rage by 35
        $this->rage -= 35;

        // Modify temporary stats
        $originalAttack = $this->getAttack() - $this->tempAttack; // Exclude temporary modifiers
        $originalDefense = $this->getDefense() - $this->tempDefense; // Exclude temporary modifiers

        $attackMod = (int)round($originalAttack * 0.6);
        $defenseMod = (int)round($originalDefense * 0.5);

        $modMessage = $this->modifyTemporaryStats($attackMod, $defenseMod);

        return $modMessage . " {$this->getName()} performed a whirlwind attack with {$attackMod} power! Defense reduced by 50%.";
    }

    public function executeSpecialAttack(string $attackName, Character $opponent): string
    {
        switch ($attackName) {
            case 'rageAttack':
                $message = $this->performRageAttack();
                $damage = $this->getAttack(); // Calculate damage based on current attack
                $opponent->takeDamage($damage); // Apply damage to the opponent
                return $message . " Dealt {$damage} damage to {$opponent->getName()}.";
            case 'whirlwind':
                $message = $this->performWhirlwind();
                $damage = $this->getAttack();
                $opponent->takeDamage($damage);
                return $message . " Dealt {$damage} damage to {$opponent->getName()}.";
            default:
                return "Invalid special attack!";
        }
    }

    public function resetAttributes(): void
    {
        $this->rage = $this->originalRage; // Reset rage to its original value
        $this->resetTempStats(); // Reset temporary stats
    }

    public function getSummary(): string
    {
        $parentSummary = parent::getSummary();

        $extraInfo = "Additionally, this warrior has {$this->rage} rage points";

        return $parentSummary . " " . $extraInfo;
    }

    /**
     * @return int
     */
    public function getOriginalRage(): int
    {
        return $this->originalRage;
    }
}