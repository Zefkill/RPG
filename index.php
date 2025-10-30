<?php

require_once 'vendor/autoload.php';

use Smarty\Smarty;
use Rpg\Character;
use Rpg\Battle;
use Rpg\CharacterList;
use Rpg\Warrior;
use Rpg\Mage;
use Rpg\Rogue;
use Rpg\Healer;
use Rpg\Tank;
use Rpg\ItemList;
use Rpg\Item;

use Rpg\Mysql;
use Rpg\DatabaseManager;
use Dotenv\Dotenv;

session_start();

// Initialize session using Character::initializeSession()
Character::initializeSession();

$characterStats = $_SESSION['characterStats'] ?? null;
if (is_array($characterStats)) {
    Character::$totalCharacters = $characterStats['totalCharacters'] ?? 0;
    Character::$characterTypes = $characterStats['characterTypes'] ?? [];
    Character::$existingNames = $characterStats['existingNames'] ?? [];
}

// Smarty initialiseren
$template = new Smarty();
$template->setTemplateDir('templates/');
$template->setCompileDir('templates_c/');

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

try {
    $database = new Mysql($_ENV['DB_HOST'], $_ENV['DB_NAME'], $_ENV['DB_USER'], $_ENV['DB_PASS']);
    DatabaseManager::setInstance($database);
} catch (PDOException $error) {
    throw new  PDOException($error->getMessage());
}

// CharacterList uit sessie ophalen of aanmaken
$characterList = $_SESSION['characterList'] ?? new CharacterList();
$testSword = new Item("Iron Sword", "weapon", 50.0);

$testArmor = new Item("Dragon Armor", "armor", 150.75);

$testPotion = new Item("Health Potion", "consumable", 25.5);
//Character::::initializeSession();

// Haal de pagina op uit GET, standaard 'home'
$page = $_GET['page'] ?? 'home';

// Switch op basis van $page
switch ($page) {
    case 'createCharacter':
        $template->display('createCharacterForm.tpl');

        break;

    case 'saveCharacter':
        // Verwerk het formulier
        if (
            !empty($_POST['name']) &&
            !empty($_POST['role']) &&
            !empty($_POST['health']) &&
            !empty($_POST['attack']) &&
            !empty($_POST['defense']) &&
            !empty($_POST['range'])
        ) {
            $name = $_POST['name'];
            $role = $_POST['role'];
            $health = (int)$_POST['health'];
            $attack = (int)$_POST['attack'];
            $defense = (int)$_POST['defense'];
            $range = (int)$_POST['range'];

            switch ($role) {
                case 'Warrior':
                    $rage = isset($_POST['rage']) ? (int)$_POST['rage'] : 0;
                    $newCharacter = new Warrior($name, $health, $attack, $defense, $range, $rage);
                    break;

                case 'Mage':
                    $mana = isset($_POST['mana']) ? (int)$_POST['mana'] : 0;
                    $newCharacter = new Mage($name, $health, $attack, $defense, $range, $mana);
                    break;

                case 'Rogue':
                    $energy = isset($_POST['energy']) ? (int)$_POST['energy'] : 0;
                    $newCharacter = new Rogue($name, $health, $attack, $defense, $range, $energy);
                    break;

                case 'Healer':
                    $spirit = isset($_POST['spirit']) ? (int)$_POST['spirit'] : 0;
                    $newCharacter = new Healer($name, $health, $attack, $defense, $range, $spirit);
                    break;

                case 'Tank': // Added case for Tank
                    $shield = isset($_POST['shield']) ? (int)$_POST['shield'] : 50;
                    $newCharacter = new Tank($name, $health, $attack, $defense, $range, $shield);
                    break;

                default: // Updated default case
                    $template->assign('error', 'Invalid role selected!');
                    $template->display('createCharacterForm.tpl');
                    return;
            }

            $characterList->addCharacter($newCharacter);
            $template->assign('newCharacter', $newCharacter);
            $template->display('characterCreated.tpl');
        } else {
            $template->assign('error', 'All fields must be filled out!');
            $template->display('createCharacterForm.tpl');
        }
        break;

    case 'characterList':
        $characters = $characterList->getCharacters();
        $template->assign('characters', $characters);
        $template->display('characterList.tpl');
        break;

    case 'viewCharacter':
        if (!empty($_GET['name'])) {
            $character = $characterList->getCharacter($_GET['name']);
            if ($character instanceof Character) {
                $template->assign('character', $character);
                $template->display('character.tpl');
            } else {
                $template->assign('error', 'Character not found!');
                $template->display('characterList.tpl');
            }
        } else {
            header('Location: index.php?page=characterList');
            exit;
        }
        break;

    case 'deleteCharacter':
        if (!empty($_GET['name'])) {
            $character = $characterList->getCharacter($_GET['name']);
            if ($character instanceof Character) {
                $characterList->removeCharacter($character);
                $_SESSION['characterList'] = $characterList;
            }
        }
        header('Location: index.php?page=characterList');
        exit;

    case 'startBattle':
        if (!empty($_POST['character1']) && !empty($_POST['character2'])) {
            $fighter1 = $characterList->getCharacter($_POST['character1']);
            $fighter2 = $characterList->getCharacter($_POST['character2']);

            if ($fighter1 instanceof Character && $fighter2 instanceof Character) {
                $battle = new Battle($fighter1, $fighter2);
                $_SESSION['battle'] = $battle;

                $template->assign('battle', $battle);
                $template->display('battleResult.tpl');
            } else {
                $template->assign('error', 'One or both characters do not exist!');
                $template->display('battleForm.tpl');
            }
        } else {
            header('Location: index.php?page=battleForm');
            exit;
        }
        break;

    case 'battleRound':
        if (isset($_SESSION['battle'])) {
            $battle = $_SESSION['battle'];

            // Read selected attacks from POST
            $fighter1Attack = $_POST['fighter1Attack'] === 'normal' ? null : $_POST['fighter1Attack'];
            $fighter2Attack = $_POST['fighter2Attack'] === 'normal' ? null : $_POST['fighter2Attack'];
            $battle->setAttackForFighter($battle->getFighter1(), $fighter1Attack);

            $battle->setAttackForFighter($battle->getFighter2(), $fighter2Attack);

            $battle->executeTurn();

            $_SESSION['battle'] = $battle;

            $template->assign('battle', $battle);
            $template->display('battleResult.tpl');
        } else {
            header('Location: index.php?page=battleForm');
            exit;
        }
        break;

    case 'resetHealth':
        if (isset($_SESSION['battle'])) {
            $battle = $_SESSION['battle'];
            $battle->endBattle();
            $_SESSION['battle'] = $battle;

            header('Location: index.php?page=battleResult');
            exit;
        } else {
            header('Location: index.php?page=battleForm');
            exit;
        }
        break;

    case 'battleResult':
        if (isset($_SESSION['battle'])) {
            $battle = $_SESSION['battle'];
            $template->display('battleResult.tpl');
            $template->assign('battle', $battle);
        } else {
            header('Location: index.php?page=battleForm');
            exit;
        }
        break;

    case 'battleForm':
        $characters = $characterList->getCharacters();
        $template->assign('characters', $characters);
        $template->display('battleForm.tpl');
        break;



    case 'characterStats':
        $totalCharacters = Character::getTotalCharacters();
        $characterNames = Character::getAllCharacterNames();

        // Bereken de type counts
        $typeCounts = [];
        $types = ['Warrior', 'Mage', 'Rogue', 'Healer', 'Tank'];
        foreach ($types as $type) {
            $count = Character::getCharacterTypeCount($type);
            if ($count > 0) {
                $typeCounts[$type] = $count;
            }
        }

        $template->assign('totalCharacters', $totalCharacters);
        $template->assign('characterTypes', $typeCounts);
        $template->assign('characterNames', $characterNames);

        $template->display('characterStatistics.tpl');
        break;

    case 'resetStats':
        Character::resetAllStatistics();
        Character::saveSession();
        header('Location: index.php?page=characterStats');
        exit;

    case 'recalculateStats':
        Character::recalculateStatistics($characterList);
        Character::saveSession();
        header('Location: index.php?page=characterStats');
        exit;

    case 'testDatabase':
        if (DatabaseManager::getInstance()->testConnection()) {
            $template->assign('message', "Database connected");
        } else {
            $template->assign('message', "unable to connect tot database.");
        }
        $template->display('testDatabase.tpl');
        break;

    case 'createItem':
        // Toon het formulier
        $template->display('createItemForm.tpl');
        break;
    case 'saveItem':
        if (!empty($_POST['name']) && !empty($_POST['type']) && !empty($_POST['value'])) {
            $item = new Item ($_POST['name'], $_POST['type'], $_POST['value']);
            if ($item->save()) {
                // Toon bevestiging
                $template->assign('item', $item);
                $template->display('itemCreated.tpl');
            } else {
                // Foutmelding en formulier opnieuw tonen
                $template->assign('error', 'unable to save item');
                $template->display('error.tpl');
            }
        } else {
            // Foutmelding en formulier opnieuw tonen
            $template->assign('error', 'Missing item name or type');
            $template->display('error.tpl');

        }
        break;
    case 'listItems':
        // Toon de lijst van alle items
        $itemsList = new ItemList();
        $params = [];
        if (!empty($_POST['id'])) {
            $params['id'] = (int)$_POST['id'];
            $template->assign('selectedId', $_POST['id']);
        }

        if (!empty($_POST['type'])) {
            $params['type'] = $_POST['type'];
            $template->assign('selectedType', $_POST['type']);
        }

        if (isset($_POST['minValue']) && is_numeric($_POST['minValue'])) {
            $params['minValue'] = (int)$_POST['minValue'];
            $template->assign('minValue', $_POST['minValue']);
        }

        if (!empty($_POST['name'])) {
            $params['name'] = $_POST['name'];
            $template->assign('searchName', $_POST['name']);
        }

        if (!empty($params)) {
            $itemsList->loadByParams($params);
//            echo"<pre>";
//            var_dump($itemsList);
        } else {
            // Geen filters, laad alle items
            $itemsList->loadAllFromDatabase();
        }

        $template->assign('items', $itemsList->getItems());
        $template->assign('count', $itemsList->count());
        $template->display('itemList.tpl');
        break;

    case 'updateItem';
        if (!empty($_GET['id'])) {
            $item = Item::loadFromDatabase((int)$_GET['id']);
            if ($item !== null) {
                $template->assign('item', $item);
                $template->display('updateItemForm.tpl');
            } else {
                $template->assign('error', 'Item not found');
                $template->display('error.tpl');
            }
        } else {
            $template->assign('error', 'Missing item ID');
            $template->display('error.tpl');
        }
        break;

    case 'saveItemUpdate':
        if (!empty($_POST['id']) && !empty($_POST['name']) &&
            !empty($_POST['type']) && !empty($_POST['value'])) {
            $item = new Item($_POST['name'], $_POST['type'], $_POST['value'], $_POST['id']);

            if ($item->update()) {
                // Toon bevestiging
                $template->assign('item', $item);
                $template->display('itemUpdated.tpl');
            } else {
                // Foutmelding en formulier opnieuw tonen
                $template->assign('error', 'unable to update item');
                $template->display('error.tpl');
            }
        } else {
            // Foutmelding en formulier opnieuw tonen
            $template->assign('error', 'Missing item name or type');
            $template->display('error.tpl');

        }
        break;
    case 'deleteItem':
        if (!empty($_GET['id'])) {
            $item = Item::loadFromDatabase((int)$_GET['id']);
            if ($item !== null) {
                $template->assign('item', $item);
                $template->display('deleteItemConfirm.tpl');
            } else {
                $template->assign('error', 'Item not found');
                $template->display('error.tpl');
            }

        } else {
            $template->assign('error', 'Missing item ID');
            $template->display('error.tpl');
        }
        break;
    case 'deleteItemConfirmed':
        if (!empty($_POST['id'])) {
            $item = Item::loadFromDatabase((int)$_POST['id']);
            if ($item->delete()) {
                $template->assign('item', $item);
                $template->display('itemDeleted.tpl');
            } else {
                $template->assign('error', 'Item not found');
                $template->display('error.tpl');
            }
        } else {
            $template->assign('error', 'Missing item ID');
            $template->display('error.tpl');
        }
        break;

    default:
        $template->display('home.tpl');
        break;
}

Character::saveSession();
// $_SESSION['characterList'] = $characterList;