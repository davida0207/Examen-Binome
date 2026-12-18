<?php
declare(strict_types=1);

namespace Bungalows;

use Bungalows\Dates;
use Bungalows\Tarification;

/** Annulation d'une réservation (R13, R14). */
final class Annulation
{
    /** R13 : Calcule la pénalité en pourcentage du net selon le nombre de jours avant l'arrivée. */
    public static function penalite(string $dateAnnulation, string $dateArrivee, int $net): array
    {
        // Calculer le nombre de jours entre l'annulation et l'arrivée
        $joursAvant = Dates::ecartJours($dateAnnulation, $dateArrivee);

        // R14 : Si la nuit d'arrivée est de haute saison, les seuils sont doublés
        $estHauteSaison = Tarification::coefficientSaison($dateArrivee) === 150;

        if ($estHauteSaison) {
            if ($joursAvant >= 28) {
                $pourcentage = 0;
            } elseif ($joursAvant >= 14) {
                $pourcentage = 30;
            } elseif ($joursAvant >= 4) {
                $pourcentage = 70;
            } else {
                $pourcentage = 100;
            }
        } else {
            if ($joursAvant >= 14) {
                $pourcentage = 0;
            } elseif ($joursAvant >= 7) {
                $pourcentage = 30;
            } elseif ($joursAvant >= 2) {
                $pourcentage = 70;
            } else {
                $pourcentage = 100;
            }
        }

        // Calculer le montant de la pénalité arrondi à l'ariary le plus proche
        $montantPenalite = intdiv($net * $pourcentage + 50, 100);

        return [
            'pourcentage' => $pourcentage,
            'montant' => $montantPenalite,
            'jours_avant' => $joursAvant,
        ];
    }

    /** R13 : Calcule le remboursement et le reste dû. */
    public static function calculerRemboursement(int $verse, int $penalite): array
    {
        $remboursement = max(0, $verse - $penalite);
        $resteDu = max(0, $penalite - $verse);
        return [
            'remboursement' => $remboursement,
            'reste_du' => $resteDu,
        ];
    }
}
