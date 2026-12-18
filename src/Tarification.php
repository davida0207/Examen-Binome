<?php
declare(strict_types=1);

namespace Bungalows;

use Bungalows\Dates;

/** Tarification des nuits : saisons, week-end, séjour minimal (R5, R6, R7). */
final class Tarification
{
    /** R5 : Coefficient de saison d'une date : 100 (basse), 120 (moyenne) ou 150 (haute). */
    public static function coefficientSaison(string $date): int
    {
        $mois = (int) substr($date, 5, 2);
        $jour = (int) substr($date, 8, 2);

        // Haute saison (150%) : 15 juillet au 15 septembre, 15 décembre au 5 janvier
        if (
            ($mois === 7 && $jour >= 15) || // 15 juillet au 31 juillet
            ($mois === 8) || // 1er au 31 août
            ($mois === 9 && $jour <= 15) || // 1er au 15 septembre
            ($mois === 12 && $jour >= 15) || // 15 au 31 décembre
            ($mois === 1 && $jour <= 5) // 1er au 5 janvier
        ) {
            return 150;
        }

        // Moyenne saison (120%) : 1er mai au 14 juillet, 16 septembre au 30 novembre
        if (
            ($mois === 5) || // 1er au 31 mai
            ($mois === 6) || // 1er au 30 juin
            ($mois === 7 && $jour <= 14) || // 1er au 14 juillet
            ($mois === 9 && $jour >= 16) || // 16 au 30 septembre
            ($mois === 10) || // 1er au 31 octobre
            ($mois === 11) // 1er au 30 novembre
        ) {
            return 120;
        }

        // Basse saison (100%) : le reste
        return 100;
    }

    /** R6 : Retourne true si la date est un vendredi ou samedi. */
    public static function estWeekend(string $date): bool
    {
        $dt = Dates::lire($date);
        if ($dt === null) {
            return false;
        }
        $jourSemaine = (int) $dt->format('N'); // 1 = lundi, 5 = vendredi, 6 = samedi
        return $jourSemaine === 5 || $jourSemaine === 6;
    }

    /** R6 : Prix d'une nuit = base × saison% × week-end% / 10 000, arrondi à l'ariary le plus proche. */
    public static function prixNuit(int $base, string $date): int
    {
        $saison = self::coefficientSaison($date);
        $weekend = self::estWeekend($date) ? 120 : 100;
        return intdiv($base * $saison * $weekend + 5000, 10000);
    }

    /** R5+R6 : Détail des prix de chaque nuit entre arrivee et depart. */
    public static function detailNuits(int $base, string $arrivee, string $depart): array
    {
        $nuits = Dates::nuits($arrivee, $depart);
        $detail = [];
        foreach ($nuits as $nuit) {
            $detail[$nuit] = self::prixNuit($base, $nuit);
        }
        return $detail;
    }

    /** R7 : Séjour minimal. Retourne null si OK, sinon message de refus. */
    public static function sejourMinimal(string $arrivee, string $depart): ?string
    {
        $nuits = Dates::nuits($arrivee, $depart);
        $nombreNuits = count($nuits);

        // Vérifier si au moins une nuit tombe entre le 24 décembre et le 1er janvier (inclus)
        $noel = false;
        foreach ($nuits as $nuit) {
            $mois = (int) substr($nuit, 5, 2);
            $jour = (int) substr($nuit, 8, 2);
            if (($mois === 12 && $jour >= 24) || ($mois === 1 && $jour <= 1)) {
                $noel = true;
                break;
            }
        }

        if ($noel) {
            if ($nombreNuits < 5) {
                return "Séjour minimal de 5 nuits entre le 24 décembre et le 1er janvier";
            }
        }

        // Vérifier si au moins une nuit est de haute saison
        $hauteSaison = false;
        foreach ($nuits as $nuit) {
            if (self::coefficientSaison($nuit) === 150) {
                $hauteSaison = true;
                break;
            }
        }

        if ($hauteSaison) {
            if ($nombreNuits < 3) {
                return "Séjour minimal de 3 nuits en haute saison";
            }
        }

        // Sinon, 1 nuit minimum
        if ($nombreNuits < 1) {
            return "Séjour minimal de 1 nuit";
        }

        return null;
    }
}
