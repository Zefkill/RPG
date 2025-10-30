<?php

namespace Rpg;

class Rogue extends Character
{
    private int $energy = 100;
    private int $originalEnergy;


    public function __construct(string $name, int $health, int $attack, int $defense, int $range, int $energy = 100)
    {
        parent::__construct($name, "Rogue", $health, $attack, $defense, $range);
        $this->originalEnergy = $energy; // Initialize originalEnergy
        $this->energy = $energy;
        $this->specialAttacks = ['sneakAttack', 'poisonDagger'];
    }

    /**
     * @param int $energy
     */

    public function setEnergy(int $energy): void
    {
        $this->energy = $energy;
    }

    /**
     * @return int
     */
    public function getEnergy(): int
    {
        return $this->energy;
    }
    public function getOriginalEnergy(): int
    {
        return $this->originalEnergy;
    }
    public function performSneakAttack(): string
    {
        if ($this->energy >= 20) {
            $this->energy -= 20;

            $attackMod = (int)round($this->attack * 2);
            $defenseMod = (int)round($this->defense * -0.4);


            $modMessage = $this->modifyTemporaryStats($attackMod, $defenseMod);
            return $modMessage . " {$this->getName()} performed a sneak attack with {$attackMod} power! Defense reduced by 40%.";
        } else {
            return "Not enough energy to perform sneak attack!";
        }
    }


    public function usePoisonDagger(): string
    {
        if ($this->energy < 30) {
            return "Not enough Energy to perform Poison Dagger!";
        }

        // Reduce rage by 35
        $this->energy -= 30;

        // Modify temporary stats
        $originalAttack = $this->getAttack() - $this->tempAttack; // Exclude temporary modifiers
        $originalDefense = $this->getDefense() - $this->tempDefense; // Exclude temporary modifiers

        $attackMod = (int)round($originalAttack * 0.8);
        $defenseMod = (int)round($originalDefense * 0.7);

        $modMessage = $this->modifyTemporaryStats($attackMod, $defenseMod);

        return $modMessage . " {$this->getName()} performed a poison dagger attack with {$attackMod} power! Defense reduced by 30%.";
    }

    public function executeSpecialAttack(string $attackName, Character $opponent): string
    {
        switch ($attackName) {
            case 'sneakAttack':
                $message = $this->performSneakAttack();
                $damage = $this->getAttack();
                $opponent->takeDamage($damage);
                return $message . " Dealt {$damage} damage to {$opponent->getName()}.";
            case 'poisonDagger':
                $message = $this->usePoisonDagger();
                $damage = $this->getAttack();
                $opponent->takeDamage($damage);
                return $message . " Dealt {$damage} damage to {$opponent->getName()}.";
            default:
                return "Unknown special attack: {$attackName}";
        }
    }

    public function resetAttributes(): void
    {
        $this->energy = $this->originalEnergy;
        $this->resetTempStats();
    }

    public function getSummary(): string
    {
        $parentSummary = parent::getSummary();

        $extraInfo = "This agile rogue has {$this->energy} energy points";

        return $parentSummary . " " . $extraInfo;
    }

    /**
     * @return int
     */

}