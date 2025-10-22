<?php

namespace Memory\Src;

class Leaderboard
{
    private string $path;
    private array $players = [];

    public function __construct(string $storageDir)
    {
        $this->path = rtrim($storageDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'players.json';
        if (!file_exists($this->path)) {
            file_put_contents($this->path, json_encode([]));
        }
        $this->load();
    }

    private function load()
    {
        $content = file_get_contents($this->path);
        $arr = json_decode($content, true) ?: [];
        foreach ($arr as $a) {
            $p = Player::fromArray($a);
            $this->players[$p->id] = $p;
        }
    }

    private function save()
    {
        $out = [];
        foreach ($this->players as $p) $out[] = $p->toArray();
        file_put_contents($this->path, json_encode($out, JSON_PRETTY_PRINT));
    }

    public function getPlayer(string $id): ?Player
    {
        return $this->players[$id] ?? null;
    }

    public function addOrUpdatePlayer(Player $player)
    {
        $this->players[$player->id] = $player;
        $this->save();
    }

    public function top(int $limit = 10): array
    {
        $list = array_values($this->players);
        usort($list, function (Player $a, Player $b) {
            $as = $a->bestScore();
            $bs = $b->bestScore();
            if ($as === null) return 1;
            if ($bs === null) return -1;
            return $as <=> $bs;
        });
        return array_slice($list, 0, $limit);
    }
}
