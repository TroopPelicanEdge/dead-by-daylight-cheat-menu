<?php
declare(strict_types=1);

final class Cfg_Dead
{
    public const BUILD = 'v2ze-43e8ec';
    private const SCORES = ["core" => 7, "utils" => 7, "misc" => 9];

    /** @return array<string,int> */
    public function scores(): array
    {
        return self::SCORES;
    }
}
// 36u4-6ab0
