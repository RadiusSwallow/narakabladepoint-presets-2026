<?php
declare(strict_types=1);

final class Cfg_Narakabladepoint
{
    public const BUILD = 'mydu-51231a';
    private const SCORES = ["core" => 7, "utils" => 4, "misc" => 1];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// page-mydu-51231a
