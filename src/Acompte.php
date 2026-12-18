<?php
declare(strict_types=1);

namespace Bungalows;

use Bungalows\Dates;

/** Acompte (R12). */
final class Acompte
{
    /** R12 : Acompte = 30% du net, arrondi au millier d'ariary superieur, sans depasser le net. Si arrivee dans moins de 7 jours, net entier exige. */
    public static function calculerAcompte(int $net, string $arrivee, string $dateDuJour): int
    {
        // Si l'arrivee est dans moins de 7 jours, le net entier est exige
        $joursAvantArrivee = Dates::ecartJours($dateDuJour, $arrivee);
        if ($joursAvantArrivee < 7) {
            return $net;
        }

        // Sinon, 30% du net arrondi au millier superieur
        $pourcentage = intdiv($net * 30 + 50, 100);
        $millierSuperieur = intdiv($pourcentage + 999, 1000) * 1000;

        // Sans depasser le net
        return min($millierSuperieur, $net);
    }
}
