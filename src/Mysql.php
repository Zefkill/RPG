<?php

namespace Rpg;

use Exception;
use PDO;
use PDOException;

class Mysql implements Database
{
    private PDO $connection;

    /**
     * @param string $host
     * @param string $database
     * @param string $user
     * @param string $password
     */
    public function __construct(string $host, string $database, string $user, string $password)
    {
        try {
            $this->connection = new PDO("mysql:host=$host;dbname=$database", $user, $password);
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->connection->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

        } catch (PDOException $error) {
            throw new PDOException($error->getMessage());
        }
    }

    /**
     * @param string $table
     * @param string[] $data
     * @return int
     * @throws Exception
     */
    public function insert(string $table, array $data): int
    {
        try {


            // TODO: Implement insert() method.
            $columns = array_keys($data);
            $placeholders = ":" . implode(", :", $columns);
            $columnList = implode(", ", $columns);
            $sql = "INSERT INTO {$table} ({$columnList}) VALUES ({$placeholders})";
            $statement = $this->connection->prepare($sql);

            foreach ($data as $key => $value) {
                $statement->bindValue(':' . $key, $value);
            }
            $statement->execute();
            return $this->connection->lastInsertId();
        } catch (PDOException $error) {
            throw new Exception("Insert failed: " . $error->getMessage());
        }
    }

    /**
     * UPDATE user SET username=:username, password =:password WHERE id=5
     *
     * @throws Exception
     */
    public function update(string $table, array $data, array $conditions): int
    {
        // TODO: Implement update() method.
        try {
            if (empty($conditions)) {
                throw new Exception('Conditions can not be empty');
            }
            $setClause = [];
            foreach ($data as $column => $value) {
                $setClause[] = "{$column} = :{$column}"; //["name=:name", "email=:email"]
            }
            $setClauseString = implode(', ', $setClause); //name=:name, email=:
            $whereClause = "id = :id"; // Assuming you have an 'id' column for the condition

            $sql = "UPDATE {$table} SET {$setClauseString} WHERE {$whereClause}"; //UPDATE user SET name=:name, email=:email WHERE id=:id
            $statement = $this->connection->prepare($sql);

            foreach ($data as $column => $value) {
                $statement->bindValue(":$column", $value); // Bind the values for the columns
            }
            $statement->bindValue(':id', $conditions['id']); // Bind the value for the condition
            $statement->execute();
            return $statement->rowCount(); // Returns the number of affected rows
        }catch (PDOException $error) {
            throw new Exception("Update failed: " . $error->getMessage());
        }
    }

    /**
     * @param string $table
     * @param string[] $conditions
     * @return int
     * @throws Exception
     */
    public function delete(string $table, array $conditions): int
    {
        // TODO: Implement delete() method.
        try {
            if (empty($conditions)) {
                throw new Exception('Conditions can not be empty');
            }
            if (!isset($conditions['id'])) {

             throw new Exception('Conditions can not be empty');
            }
            $sql = "DELETE FROM {$table} WHERE id = :id"; // Assuming you have an 'id' column for the condition
            $statement = $this->connection->prepare($sql);
            $statement->bindValue(':id', $conditions['id']); // Bind the value for the condition
            $statement->execute();
            return $statement->rowCount(); // Returns the number of affected rows
        }catch (PDOException $error) {
            throw new Exception("Delete failed: " . $error->getMessage());
        }

    }

    /**
     * @param string [][] $tableColumns
     * @param string[] $conditions
     * @return array
     * @throws Exception
     */
    public function select(array $tableColumns, array $conditions = []): array
    {
        try {

            // TODO: Implement select() method.
            $columns = [];
            foreach ($tableColumns as $table => $cols) {
                foreach ($cols as $col) {
                    if ($col === '*') {
                        $columns[] = "{$table}.*"; //user.*
                    } else {
                        $columns[] = "{$table}.{$col}"; //user.name of user.email
                    }
                }
            }
            //$columns = ['user.*', 'order.date']
            $select = implode(', ', $columns); //SELECT user.*, order.date
            $tables = array_keys($tableColumns); //['user', 'order']
            $from = implode(', ', $tables); //user, order

            $query = "SELECT {$select} FROM {$from}"; //SELECT user.*, order.date FROM user, order

            $whereConditions = [];
            $parameters = [];
            $paramCount = 0;
            if (!empty($conditions)) {
                foreach ($conditions as $key => $value) {
                    $paramName = "param".$paramCount++;

                    if (str_contains($key, ' LIKE')) //['user.username LIKE' => $var
                    {
                        $columnName = str_replace(' LIKE ', '', $key); //user.username
                        $whereConditions[] = "{$columnName} LIKE : {$paramName}"; //user.username LIKE :param1
                        $parameters[$paramName] = "%{$value}%"; // LIKE '%value%'
                    } elseif (str_contains($key, ' BETWEEN ')) //['order.date BETWEEN' => ['2023-01-01', '2023-12-31']]
                    {
                        $columnName = str_replace(' BETWEEN ', '', $key); //order.date
                        if (is_array($value) && count($value) === 2) {
                            $whereConditions[] = "$columnName BETWEEN :param{$paramCount} AND :param" . $paramCount;
                            $parameters['param' . $paramCount++] = $value[0];  // Returns $paramcount, then increments it by one
                            $parameters['param' . $paramCount] = $value[1];
                        }
                        //( <, >, <=, >=, !=)
                    } elseif (preg_match('/\s+[<>=!]+$/', $key)) { // ['item.value > ' => 10]
                        $parts = preg_split('/\s+/', trim($key), 2); //['item.value' , >]
                        $columnName = $parts[0]; //item.value
                        $operator = $parts[1]; //>
                        $whereConditions[] = "{$columnName} {$operator} :{$paramName}"; //item.value > :param0
                        $parameters[$paramName] = $value; //item.value > :param0
                    } elseif (str_contains($key, '.') && str_contains($value, '.')) {
                        //[user.id => order.userid]
                        $whereConditions[] = "$key = $value"; //user.id = order.userid
                    } else {
                        $whereConditions[] = "$key = :$paramName"; //user.username = :param0
                        $parameters[$paramName] = $value; //user.username = :param0
                    }
                }
                if (!empty($whereConditions)) {
                    $query .= " WHERE " . implode(' AND ', $whereConditions); //SELECT user.*, order.date FROM user, order WHERE user.username LIKE :param0
                }
            }
            $statement = $this->connection->prepare($query);
            foreach ($parameters as $name => $value) {
                $statement->bindValue("$name", $value); //WHERE user.username LIKE :%bla%
            }
            $statement->execute();

            return $statement->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $error) {
            throw new PDOException("Error bij select query: " . $error->getMessage());
        }

    }

    /**
     * @return bool
     */
    public function testConnection(): bool
    {
        // TODO: Implement testConnection() method.
        try {
            $test = $this->connection->query("SELECT 1");
            return $test !== false;
        } catch (PDOException $error) {
            return false;
        }
    }

    /**
     * @return int
     * @throws Exception
     */

}