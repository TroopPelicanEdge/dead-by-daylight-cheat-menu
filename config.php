<?php
declare(strict_types=1);

final class Cfg_Dead
{
    public const BUILD = 'v2ze-43e8ec';
    private const SCORES = ["core" => 8, "utils" => 7, "misc" => 7];

    /** @return array<string,int> */
    public function scores(): array
    {
        return self::SCORES;
    }
}
// tpke-b8ba
