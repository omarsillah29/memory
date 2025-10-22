<?php

namespace Memory\Src;

class Card
{
    public string $id;
    public string $symbol;
    public bool $matched = false;

    public function __construct(string $id, string $symbol)
    {
        $this->id = $id;
        $this->symbol = $symbol;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'symbol' => $this->symbol,
            'matched' => $this->matched,
        ];
    }

    public static function fromArray(array $arr): Card
    {
        $c = new Card($arr['id'], $arr['symbol']);
        $c->matched = $arr['matched'] ?? false;
        return $c;
    }
}
