<?php
declare(strict_types=1);

final class Cfg_Terraria
{
    public const BUILD = '2qm3-233dde';
    private const SCORES = ["core" => 1, "utils" => 9, "misc" => 3];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// 3zap-a617
