<?php
declare(strict_types=1);

final class Cfg_Software
{
    public const BUILD = 'w95c-5018ed';
    private const SCORES = ["core" => 6, "utils" => 2, "misc" => 6];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// wpw8-5491
