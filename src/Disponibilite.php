<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Disponibilite
{
    /**
     * Verifie si un bungalow est disponible pour une periode donnee.
     * 
     * @param PDO $db Connexion a la base
     * @param int $idBungalow ID du bungalow
     * @param string $arrivee Date d'arrivee (AAAA-MM-JJ)
     * @param string $depart Date de depart (AAAA-MM-JJ)
     * @param int|null $idReservationIgnoree ID d'une reservation a ignorer (pour modification)
     * @return bool true si disponible, false si occupe
     */
    public static function estDisponible(
        PDO $db,
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $idReservationIgnoree = null
    ): bool {
        // Condition de chevauchement : A < d ET a < D
        // Deux periodes se chevauchent si l'arrivee de l'une est avant le depart de l'autre
        $sql = "
            SELECT COUNT(*) AS total
            FROM (
                -- Reservations CONFIRMEE qui chevauchent
                SELECT 1 FROM reservation
                WHERE id_bungalow = :id_bungalow
                  AND statut = 'CONFIRMEE'
                  AND arrivee < :depart
                  AND :arrivee < depart
                  " . ($idReservationIgnoree !== null ? "AND id != :id_ignoree" : "") . "
                
                UNION ALL
                
                -- Fermetures qui chevauchent
                SELECT 1 FROM fermeture
                WHERE id_bungalow = :id_bungalow
                  AND debut < :depart
                  AND :arrivee < fin
            ) AS conflits
        ";
        
        $stmt = $db->prepare($sql);
        $stmt->bindValue(':id_bungalow', $idBungalow, PDO::PARAM_INT);
        $stmt->bindValue(':arrivee', $arrivee, PDO::PARAM_STR);
        $stmt->bindValue(':depart', $depart, PDO::PARAM_STR);
        
        if ($idReservationIgnoree !== null) {
            $stmt->bindValue(':id_ignoree', $idReservationIgnoree, PDO::PARAM_INT);
        }
        
        $stmt->execute();
        $result = $stmt->fetch();
        
        // Disponible si aucun conflit (total = 0)
        return (int) $result['total'] === 0;
    }
}
