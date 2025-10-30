<?php

namespace Rpg;

class CharacterList
{
    /** @var array<Character> */
private array $characters= [];

public function addCharacter(Character $character): string
{
    $this->characters[] = $character;
    return "Character {$character->getName()} added to list";
}
    /**
     * @return array<Character>
     */
public function getCharacters(): array
{
return $this->characters;
}
    public function removeCharacter(Character $character): string
    {
        $name = $character->getName();
        $role = $character->getRole();

        $key = array_search($character, $this->characters, true);
        if ($key !== false) {
            unset($this->characters[$key]);

            // Update the statistics after successful removal
            Character::removeCharacterFromStats($name, $role);

            return "Character {$name} removed from list";
        }
        return "Character {$name} not found in list";
    }
    /**
     * Zoekt en retourneert een Character object op naam, of null als het niet wordt gevonden.
     *
     * @param string $name
     * @return ?Character
     */
    public function getCharacter(string $name): ?Character
    {
        foreach ($this->characters as $character) {
            if ($character->getName() === $name) {
                return $character;
            }
        }
        return null;
    }
}