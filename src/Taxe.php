<?php
declare(strict_types=1);

namespace Bungalows;

/** Taxe de sejour (R11). */
final class Taxe
{
    /** R11 : Taxe de sejour de 2 000 Ar par adulte et par nuit, sur les 7 premieres nuits seulement. */
    public static function calculerTaxe(int $adultes, int $nombreNuits): int
    {
        // Taxe comptee sur les 7 premieres nuits seulement
        $nuitsTaxees = min($nombreNuits, 7);
        return $adultes * 2000 * $nuitsTaxees;
    }
}
