<?php
declare(strict_types=1);

namespace Bungalows;

use Bungalows\Dates;

/** Validation de la demande de séjour (R1, R3, R4). */
final class Validation
{
    /** Retourne la liste des refus de validation (R1, R3, R4). */
    public static function validerDemande(array $demande, string $dateDuJour, array $bungalow): array
    {
        $refus = [];

        // R1 : Validation des dates
        $refusDate = self::validerDates($demande['arrivee'], $demande['depart'], $dateDuJour);
        if ($refusDate !== null) {
            $refus[] = $refusDate;
            return $refus; // Si date invalide, seul ce refus s'affiche
        }

        // R4 : Séjour de 30 nuits au plus, au moins un adulte
        $refusDuree = self::validerDuree($demande['arrivee'], $demande['depart'], $demande['adultes']);
        if ($refusDuree !== null) {
            $refus[] = $refusDuree;
        }

        $refusAdulte = self::validerAdulte($demande['adultes']);
        if ($refusAdulte !== null) {
            $refus[] = $refusAdulte;
        }

        // R3 : Capacité
        $refusCapacite = self::validerCapacite($demande['adultes'], $demande['enfants'], $bungalow['capacite']);
        if ($refusCapacite !== null) {
            $refus[] = $refusCapacite;
        }

        return $refus;
    }

    /** R1 : Les deux dates sont de vraies dates AAAA-MM-JJ, arrivée pas dans le passé, départ strictement après l'arrivée. */
    private static function validerDates(string $arrivee, string $depart, string $dateDuJour): ?string
    {
        // Vérifier que les dates sont valides
        if (Dates::lire($arrivee) === null) {
            return "Date d'arrivée invalide";
        }
        if (Dates::lire($depart) === null) {
            return "Date de départ invalide";
        }

        // Arrivée pas dans le passé (arriver le jour même est permis)
        if ($arrivee < $dateDuJour) {
            return "L'arrivée ne peut pas être dans le passé";
        }

        // Départ strictement après l'arrivée
        if ($depart <= $arrivee) {
            return "Le départ doit être strictement après l'arrivée";
        }

        return null;
    }

    /** R4 : Séjour de 30 nuits au plus. */
    private static function validerDuree(string $arrivee, string $depart): ?string
    {
        $nuits = count(Dates::nuits($arrivee, $depart));
        if ($nuits > 30) {
            return "Le séjour ne peut pas dépasser 30 nuits";
        }
        return null;
    }

    /** R4 : Au moins un adulte. */
    private static function validerAdulte(int $adultes): ?string
    {
        if ($adultes < 1) {
            return "Il faut au moins un adulte";
        }
        return null;
    }

    /** R3 : Capacité : adultes + enfants/2 (arrondi au supérieur) ne dépasse pas la capacité du bungalow. */
    private static function validerCapacite(int $adultes, int $enfants, int $capacite): ?string
    {
        $placesOccupees = $adultes + (int) ceil($enfants / 2);
        if ($placesOccupees > $capacite) {
            return "Capacité dépassée : {$placesOccupees} places pour {$capacite}";
        }
        return null;
    }
}
