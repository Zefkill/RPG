<?php

namespace Rpg;

class Mage extends Character
{
    private int $mana = 100;
    private int $originalMana;

    public function __construct(string $name, int $health, int $attack, int $defense, int $range, int $mana)
    {
        parent::__construct($name, "Mage", $health, $attack, $defense, $range);
        $this->originalMana = $mana;
        $this->mana = $mana;
        $this->specialAttacks = ['fireball', 'frostNova'];
    }

    /**
     * @param int $mana
     */
    public function setMana(int $mana): void
    {
        $this->mana = $mana;
    }


    public function getMana(): int
    {
        return $this->mana;
    }

    public function castFireball(): string
    {
        if ($this->mana >= 30) {
            $this->mana -= 30;

            $attackMod = (int)round($this->attack * 1.5);
            $defenseMod = (int)round($this->defense * -0.2);

            $modMessage = $this->modifyTemporaryStats($attackMod, $defenseMod);
            return $modMessage . " {$this->getName()} cast a fireball with {$attackMod} power! Defense reduced by 20%.";
        } else {
            return "Not enough Mana to perform Fireball attack!";
        }
    }


    public function castFrostNova(): string
    {
        if ($this->mana < 45) {
            return "Not enough Mana to perform Frost Nova!";
        }

        $this->mana -= 45;

        // Bereken originele stats
        $originalAttack = $this->getAttack() - $this->tempAttack;
        $originalDefense = $this->getDefense() - $this->tempDefense;

        // Bereken aanpassingen
        $attackMod = (int)(($originalAttack * 0.4) - $originalAttack);      // -60%
        $defenseMod = (int)(($originalDefense * 1.2) - $originalDefense);   // +20%

        // Pas tijdelijk aan
        $this->modifyTemporaryStats($attackMod, $defenseMod);

        return "Frost Nova cast! Attack set to 40% and defense to 120% of the original.";
    }

    public function executeSpecialAttack(string $attackName, Character $opponent): string
    {
        switch ($attackName) {
            case 'fireball':
                $message = $this->castFireball();
                $damage = $this->getAttack();
                $opponent->takeDamage($damage);
                return $message . " Dealt {$damage} damage to {$opponent->getName()}.";
            case 'frostNova':
                $message = $this->castFrostNova();
                $damage = $this->getAttack();
                $opponent->takeDamage($damage);
                return $message . " Dealt {$damage} damage to {$opponent->getName()}.";
            default:
                return "Unknown special attack: {$attackName}";
        }
    }

    public function resetAttributes(): void
    {
        $this->mana = $this->originalMana;
        $this->resetTempStats();
    }

    public function getSummary(): string
    {
        $parentSummary = parent::getSummary();

        $extraInfo = "This mage commands {$this->mana} mana for casting spells";

        return $parentSummary . " " . $extraInfo;
    }

    /**
     * @return int
     */
    public function getOriginalMana(): int
    {
        return $this->originalMana;
    }
}