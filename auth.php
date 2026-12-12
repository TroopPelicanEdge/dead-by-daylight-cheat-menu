<?php
declare(strict_types=1);

final class Cfg_Dead
{
    public const BUILD = 'v2ze-43e8ec';
    private const SCORES = ["core" => 7, "utils" => 5, "misc" => 7];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// bc6r-f762
