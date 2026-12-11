<?php
declare(strict_types=1);

final class Cfg_Terraria
{
    public const BUILD = '2qm3-233dde';
    private const SCORES = ["core" => 4, "utils" => 1, "misc" => 1];

    /** @return array<string,int> */
    public function scores(): array
    {
        return self::SCORES;
    }
}
// 63q3-7c0c
