<?php

namespace Rpg;
/**
 * Class Inventory
 * Houdt een lijst van items bij die een character bezit.
 */
class Inventory
{
    /** @var array<string> */
    private array $items = [];
public function addItem(string $item): void
{
    $this->items[]= $item;

}
public function removeItem(string $item): void
{
    $index = array_search($item, $this->items);
    if ($index !== false) {
        unset($this->items[$index]);
    }
}
    /**
     * @return array<string>
     */
 public function getItems(): array
{
    return $this->items;
}
}