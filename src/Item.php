<?php

namespace Rpg;

class Item
{
    private ?int $id;
    private string $name;
    private string $type;
    private float $value;

    public function __construct(string $name, string $type, float $value, ?int $id = null)
    {
        $this->name = $name;
        $this->type = $type;
        $this->value = $value;
        $this->id = $id;
    }

    /**
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }

    /**
     * @return float
     */
    public function getValue(): float
    {
        return $this->value;
    }

    /**
     * @param int|null $id
     */
    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function toString(): string
    {
        return "Name: {$this->getName()}, Type: {$this->getType()}, Value: {$this->getValue()}";

    }

    public function toDatabaseArray(): array
    {
        return [
            "name" => $this->getName(),
            "type" => $this->getType(),
            "value" => $this->getValue()
        ];
    }

    public function save(): bool
    {
        try {
            $database = DatabaseManager::getInstance();
            if ($database === null) {
                return false;
            }
            $itemsData = $this->toDatabaseArray();
            $insertedId = $database->insert("items", $itemsData);
            $this->setId($insertedId);
            return true;
        } catch (\PDOException $error) {
            return false;
        }

    }

    public function update(): int
    {
        try {
            if ($this->id === null) {
                return false;
            }
            $database = DatabaseManager::getInstance();
            if ($database === null) {
                return false;
            }
            $itemData = $this->toDatabaseArray();
            $affectedRows = $database->update("items", $itemData, ["id" => $this->id]);

            return $affectedRows > 0;

        } catch (\PDOException $error) {
            throw new \PDOException("update failed" . $error->getMessage());
        }
    }

    public static function loadFromDatabase(int $id): ?Item
    {
        try {
            $database = DatabaseManager::getInstance();
            if ($database === null) {
                return null;
            }

            $result = $database->select(['items' => ['*']], ['id' => $id]);
//            if (empty($result)) {
//                return null;
//            }
            $row = $result[0];

            return new Item($row['name'], $row['type'], (float)$row['value'], (int)$row['id']);

        } catch (\PDOException $error) {
            throw new \PDOException("Load failed: " . $error->getMessage());
        }
    }

    public function delete(): bool
    {
        try {
            if ($this->id === null) {
                throw(new \Exception("Item ID is not set."));
            }

            $database = DatabaseManager::getInstance();
            if ($database === null) {
                throw new \Exception("Database connection is not available.");
            }
            $affectedRows = $database->delete("items", ['id' => $this->id]);
            return $affectedRows > 0;
        } catch (\Exception $error) {
            throw new \Exception("Delete failed: " . $error->getMessage());
        }
    }
}