<?php

namespace Rpg;

/**
 * Class Character
 * Vertegenwoordigt een karakter in het spel met eigenschappen zoals health, attack en defense.
 */
abstract class Character
{
    private string $name;
    private string $role;
    private int $health;
    private int $range;
    private Inventory $inventory;
    protected int $attack = 1;
    protected int $defense = 5;
    protected int $tempDefense = 0;
    protected int $tempAttack = 0;
    /**
     * @var string[] List of special attack names
     */
    protected array $specialAttacks = [];
    public static int $totalCharacters = 0;
    /**
     * @var array<string, int> Associative array of character types and their counts
     */
    public static array $characterTypes = [];
    /**
     * @var array<string, string> Associative array of existing character names
     */
    public static array $existingNames = [];

    /**
     * Character constructor.
     *
     * @param string $name
     * @param string $role
     * @param int $health
     * @param int $attack
     * @param int $defense
     * @param int $range
     */
    public function __construct(string $name, string $role, int $health, int $attack, int $defense = 5, int $range = 1)
    {
        $this->name = $name;
        $this->role = $role;
        $this->health = $health;
        $this->attack = $attack;
        $this->defense = $defense;
        $this->range = $range;
        $this->inventory = new Inventory();

        // Voeg unieke naam toe met rol
        if (!isset(self::$existingNames[$this->name])) {
            self::$existingNames[$this->name] = "{$this->name} ({$this->role})";
        }

        // Verhoog de rol-telling
        if (!isset(self::$characterTypes[$this->role])) {
            self::$characterTypes[$this->role] = 1;
        } else {
            self::$characterTypes[$this->role]++;
        }

        self::$totalCharacters++;
    }

    /**
     * Geeft een overzicht van alle stats van het karakter.
     *
     * @return string
     */
    public function displayStats(): string
    {
        return '<br> Naam: ' . $this->name . "<br>" .
            'Health: ' . $this->health . "<br>" .
            'Attack: ' . $this->attack . "<br>" .
            'Defense: ' . $this->defense . "<br>" .
            'Range: ' . $this->range . "<br>" .
            'Role: ' . $this->role . "<br>";
    }

    /**
     * Past de health aan als de waarde positief is.
     *
     * @param int $newHealth
     * @return string
     */
    public function setHealth(int $newHealth): string
    {
        if ($newHealth >= 0) {
            $this->health = $newHealth;
            return "Health succesvol aangepast.<br>";
        } else {
            return "Health mag niet negatief zijn.<br>";
        }
    }

    /**
     * Geeft de attack-waarde terug.
     *
     * @return int
     */
    public function getAttack(): int
    {
        return $this->attack + $this->tempAttack;
    }

    /**
     * Geeft een korte beschrijving van het karakter.
     *
     * @return string
     */
    public function getSummary(): string
    {
        return "{$this->name} is a {$this->role} with {$this->health} health, {$this->attack} attack and {$this->defense} defense.";
    }

    /**
     * Vermindert de health met een bepaald bedrag
     *
     * @param int $amount
     * @return void
     */
    public function takeDamage(int $amount): void
    {
        $newHealth = $this->health - $amount;
        if ($newHealth < 0) {
            $newHealth = 0;
        }
        $this->setHealth($newHealth);
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @return int
     */
    public function getRange(): int
    {
        return $this->range;
    }

    /**
     * @return int
     */
    public function getDefense(): int
    {
        return $this->defense + $this->tempDefense;
    }

    /**
     * @return int
     */
    public function getHealth(): int
    {
        return $this->health;
    }

    /**
     * @return Inventory
     */
    public function getInventory(): Inventory
    {
        return $this->inventory;
    }

    /**
     * @return string
     */
    public function getRole(): string
    {
        return $this->role;
    }

    /**
     * @param int $range
     */
    public function setRange(int $range): void
    {
        $this->range = $range;
    }

    public function resetTempStats(): void
    {
        $this->tempAttack = 0;
        $this->tempDefense = 0;
    }

    protected function modifyTemporaryStats(int $attackMod, int $defenseMod): string
    {
        $this->tempAttack = $attackMod;
        $this->tempDefense = $defenseMod;

        return "Temporary stats updated: attack modifier set to {$attackMod}, defense modifier set to {$defenseMod}.";
    }

    /**
     * Returns the list of special attacks.
     *
     * @return string[] List of special attack names
     */
    public function getSpecialAttacks(): array
    {
        return $this->specialAttacks;
    }

    /**
     * Executes a special attack.
     *
     * @param string $attackName
     * @return string
     */
    abstract public function executeSpecialAttack(string $attackName, Character $opponent): string;

    /**
     * Resets character attributes.
     *
     * @return void
     */
    abstract public function resetAttributes(): void;


    public static function resetStatistics(): void
    {
        self::$totalCharacters = 0;
        self::$characterTypes = [];
        self::$existingNames = [];
    }

    private static function loadFromSession(): void
    {
        if (isset($_SESSION['characterStats']) && is_array($_SESSION['characterStats'])) {
            self::$totalCharacters = $_SESSION['characterStats']['totalCharacters'] ?? 0;
            self::$characterTypes = $_SESSION['characterStats']['characterTypes'] ?? [];
            self::$existingNames = $_SESSION['characterStats']['existingNames'] ?? [];
        }
        var_dump($_SESSION['characterStats']);
    }

    private static function saveToSession(): void
    {
        $_SESSION['characterStats'] = [
            'totalCharacters' => self::$totalCharacters,
            'characterTypes' => self::$characterTypes,
            'existingNames' => self::$existingNames,
        ];
    }

    public static function getTotalCharacters(): int
    {
        return self::$totalCharacters;
    }

    public static function getAllCharacterNames(): array
    {
        return self::$existingNames;
    }

    public static function getAllCharacterTypes(): array
    {
        return self::$characterTypes;
    }

    public static function resetAllStatistics(): void
    {
        self::$totalCharacters = 0;
        self::$characterTypes = [];
        self::$existingNames = [];
    }

    public static function recalculateStatistics(CharacterList $characterList): void
    {
        self::$totalCharacters = 0;
        self::$characterTypes = [];
        self::$existingNames = [];

        foreach ($characterList->getCharacters() as $character) {
            self::$totalCharacters++;

            $role = $character->getRole();
            if (!isset(self::$characterTypes[$role])) {
                self::$characterTypes[$role] = 1;
            } else {
                self::$characterTypes[$role]++;
            }

            // Add the name to $existingNames
            $name = $character->getName();
            self::$existingNames[$name] = "{$name} ({$role})";
        }
    }
    public static function removeCharacterFromStats(string $name, string $role): void
    {
        if (isset(self::$existingNames[$name]) && isset(self::$characterTypes[$role])) {
            self::$totalCharacters--;

            unset(self::$existingNames[$name]);

            if (--self::$characterTypes[$role] <= 0) {
                unset(self::$characterTypes[$role]);
            }

            self::$existingNames = array_values(self::$existingNames);
            self::$characterTypes = array_values(self::$characterTypes);
        }
    }
    public static function initializeSession(): void
    {
        self::loadFromSession();
    }

    public static function saveSession(): void
    {
        self::saveToSession();
    }
    public static function getCharacterTypeCount(string $type): int
    {
        return self::$characterTypes[$type] ?? 0;
    }
}