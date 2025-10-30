<?php

namespace Rpg;

class Healer extends Character
{
    private int $spirit = 100;
    private int $originalSpirit;

    public function __construct(string $name, int $health, int $attack, int $defense, int $range, int $spirit)
    {
        parent::__construct($name, "Healer", $health, $attack, $defense, $range);
        $this->originalSpirit = $spirit;
        $this->spirit = $spirit;
        $this->specialAttacks = ['healingPrayer', 'divineShield'];
    }

    /**
     * @param int $spirit
     */
    public function setSpirit(int $spirit): void
    {
        $this->spirit = $spirit;
    }

    /**
     * @return int
     */
    public function getSpirit(): int
    {
        return $this->spirit;
    }

    public function performHealingPrayer(): string
    {
        if ($this->spirit >= 30) {
            $this->spirit -= 30;

            $this->setHealth($this->getHealth() + 20);

            $attackMod = 0;
            $defenseMod = (int)round($this->defense * 2);

            $modMessage = $this->modifyTemporaryStats($attackMod, $defenseMod);

            return $modMessage . " {$this->getName()} performed a healing prayer with {$defenseMod} healing! Healing prayer restores 20 health and doubles defense temporarily!";
        } else {
            return "Not enough spirit to perform Healing Prayer!";
        }
    }

    public function castDivineShield(): string
    {
        if ($this->spirit < 60) {
            return "Not enough spirit to cast Divine Shield!";
        }

        $this->spirit -= 60;

        // Bereken originele stats
        $originalAttack = $this->getAttack() - $this->tempAttack; // Exclude temporary modifiers
        $originalDefense = $this->getDefense() - $this->tempDefense; // Exclude temporary modifiers

        // Verhoog defense met 100% en verlaag attack naar 50%
        $attackMod = (int)($originalAttack * 0.3);
        $defenseMod = (int)($originalDefense * 1.5);


        $modMessage = $this->modifyTemporaryStats($attackMod, $defenseMod);

        return $modMessage . " {$this->getName()} cast Divine Shield! Defense doubled, attack reduced by 50%.";
    }

    public function executeSpecialAttack(string $attackName, Character $opponent): string
    {
        switch ($attackName) {
            case 'healingPrayer':
                return $this->performHealingPrayer(); // No direct damage for this ability
            case 'divineShield':
                return $this->castDivineShield(); // No direct damage for this ability
            default:
                return "Unknown special attack: {$attackName}";
        }
    }

    public function resetAttributes(): void
    {
        $this->spirit = $this->originalSpirit;
        $this->resetTempStats();
    }

    public function getSummary(): string
    {
        $parentSummary = parent::getSummary();

        $extraInfo = "This healer possesses {$this->spirit} spirit power";

        return $parentSummary . " " . $extraInfo;
    }

    /**
     * @return int
     */
    public function getOriginalSpirit(): int
    {
        return $this->originalSpirit;
    }
}