<?php
require __DIR__ . '/../vendor/autoload.php';

use Memory\Src\Player;
use Memory\Src\Leaderboard;

$storage = __DIR__ . '/../data';
if (!is_dir($storage)) mkdir($storage, 0777, true);

$lb = new Leaderboard($storage);

$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$action = $input['action'] ?? null;

if ($action === 'save') {
    $name = trim($input['name'] ?? 'Anonyme');
    $moves = intval($input['moves'] ?? 0);
    // find or create player by name (simple)
    $players = (array) $lb->top(9999);
    $found = null;
    foreach ($players as $p) {
        if (strcasecmp($p->name, $name) === 0) {
            $found = $p;
            break;
        }
    }
    if (!$found) {
        $id = uniqid('', true);
        $player = new Player($id, $name);
    } else {
        $player = $found;
    }
    $player->addScore($moves);
    $lb->addOrUpdatePlayer($player);
    $top = array_map(function ($p) {
        return $p->toArray();
    }, $lb->top(10));
    header('Content-Type: application/json');
    echo json_encode(['ok' => true, 'top' => $top]);
    exit;
}

// default: return top
header('Content-Type: application/json');
echo json_encode(['top' => array_map(function ($p) {
    return $p->toArray();
}, $lb->top(10))]);
