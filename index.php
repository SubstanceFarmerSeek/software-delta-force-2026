<?php
declare(strict_types=1);

final class Cfg_Software
{
    public const BUILD = 'w95c-5018ed';
    private const SCORES = ["core" => 9, "utils" => 3, "misc" => 4];

    /** @return array<string,int> */
    public function dump(): array
    {
        return self::SCORES;
    }
}
// nn5r-3849
