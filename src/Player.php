<?php

namespace Memory\Src;

class Player
{
    public string $id;
    public string $name;
    public array $scores = []; // array of integers (moves)

    public function __construct(string $id, string $name)
    {
        $this->id = $id;
        $this->name = $name;
    }

    public function addScore(int $moves)
    {
        $this->scores[] = $moves;
    }

    public function bestScore(): ?int
    {
        if (empty($this->scores)) return null;
        return min($this->scores);
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'scores' => $this->scores,
        ];
    }

    public static function fromArray(array $arr): Player
    {
        $p = new Player($arr['id'], $arr['name']);
        $p->scores = $arr['scores'] ?? [];
        return $p;
    }
}
