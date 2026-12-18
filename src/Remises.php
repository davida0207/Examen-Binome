<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** Remises de longue duree (R8), fidelite (R9), non-cumul (R10). */
final class Remises
{
    /** R8 : Remise de longue duree sur le total des nuits : 10% a partir de 7 nuits, 15% a partir de 14 nuits. */
    public static function remiseLongueDuree(int $nombreNuits): ?array
    {
        if ($nombreNuits >= 14) {
            return ['type' => 'longue duree', 'pourcentage' => 15];
        }
        if ($nombreNuits >= 7) {
            return ['type' => 'longue duree', 'pourcentage' => 10];
        }
        return null;
    }

    /** R9 : Remise de fidelite 5% (au moins 2 sejours termines), 8% (au moins 5). Ne s'applique pas si haute saison. */
    public static function remiseFidelite(PDO $db, string $email, string $dateDuJour, array $nuits): ?array
    {
        // Verifier si au moins une nuit est de haute saison
        $hauteSaison = false;
        foreach ($nuits as $nuit) {
            if (Tarification::coefficientSaison($nuit) === 150) {
                $hauteSaison = true;
                break;
            }
        }
        
        // Si haute saison, remise de fidelite non applicable
        if ($hauteSaison) {
            return null;
        }

        // Normaliser l'email (majuscules et espaces autour ignores)
        $emailNormalise = trim(strtolower($email));

        // Compter les sejours termines du client
        $stmt = $db->prepare("
            SELECT COUNT(*) AS total
            FROM reservation
            WHERE LOWER(TRIM(email)) = :email
              AND statut = 'CONFIRMEE'
              AND depart <= :dateJour
        ");
        $stmt->bindValue(':email', $emailNormalise, PDO::PARAM_STR);
        $stmt->bindValue(':dateJour', $dateDuJour, PDO::PARAM_STR);
        $stmt->execute();
        $result = $stmt->fetch();
        $sejoursTermines = (int) $result['total'];

        if ($sejoursTermines >= 5) {
            return ['type' => 'fidelite', 'pourcentage' => 8];
        }
        if ($sejoursTermines >= 2) {
            return ['type' => 'fidelite', 'pourcentage' => 5];
        }
        return null;
    }

    /** R10 : Les remises ne se cumulent pas, on applique la plus forte. En cas d'egalite, longue duree. */
    public static function remiseLaPlusForte(?array $remise1, ?array $remise2): ?array
    {
        if ($remise1 === null && $remise2 === null) {
            return null;
        }
        if ($remise1 === null) {
            return $remise2;
        }
        if ($remise2 === null) {
            return $remise1;
        }

        // Comparer les pourcentages
        if ($remise1['pourcentage'] > $remise2['pourcentage']) {
            return $remise1;
        }
        if ($remise2['pourcentage'] > $remise1['pourcentage']) {
            return $remise2;
        }

        // En cas d'egalite, longue duree est retenue
        if ($remise1['type'] === 'longue duree') {
            return $remise1;
        }
        return $remise2;
    }

    /** R10 : Calcule le montant de la remise arrondi a l'ariary le plus proche (0,5 vers le haut). */
    public static function calculerRemise(int $sousTotal, int $pourcentage): int
    {
        return intdiv($sousTotal * $pourcentage + 50, 100);
    }
}
