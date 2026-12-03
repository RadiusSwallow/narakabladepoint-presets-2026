<?php
declare(strict_types=1);

final class Cfg_Narakabladepoint
{
    public const BUILD = 'mydu-51231a';
    private const SCORES = ["core" => 9, "utils" => 8, "misc" => 2];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// page-mydu-51231a
