<?php
require __DIR__ . '/../vendor/autoload.php';

use Memory\Src\Leaderboard;

$storage = __DIR__ . '/../data';
if (!is_dir($storage)) mkdir($storage, 0777, true);

$lb = new Leaderboard($storage);
?>
<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Memory 2.0</title>
    <link rel="stylesheet" href="style.css">
    <script>
        window.__TOP_PLAYERS = <?php echo json_encode(array_map(function ($p) {
                                    return $p->toArray();
                                }, $lb->top(10))); ?>;
    </script>
</head>

<body>
    <div class="app">
        <header>
            <h1>Memory 2.0</h1>
        </header>

        <section class="controls">
            <label>Paires: <select id="pairs-select"></select></label>
            <label>Nom: <input id="player-name" placeholder="Votre nom"></label>
            <button id="start">Démarrer</button>
        </section>

        <section id="game" class="game"></section>

        <section class="sidebar">
            <h2>Top 10</h2>
            <ol id="top-list"></ol>
        </section>
    </div>

    <script src="app.js"></script>
</body>

</html>