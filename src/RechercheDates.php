<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use Bungalows\Dates;
use Bungalows\Disponibilite;

/** Bonus A : Recherche de la prochaine arrivée libre pour un séjour. */
final class RechercheDates
{
    /**
     * Trouve la première date d'arrivée à partir de laquelle un séjour de X nuits est libre.
     * Horizon de recherche : 1 an à partir de la date de début.
     *
     * @param PDO $db Connexion à la base
     * @param int $idBungalow ID du bungalow
     * @param int $nombreNuits Nombre de nuits recherchées
     * @param string $dateDebut Date de début de recherche (AAAA-MM-JJ)
     * @return string|null Première date d'arrivée libre (AAAA-MM-JJ) ou null si aucune trouvée
     */
    public static function prochaineArriveeLibre(
        PDO $db,
        int $idBungalow,
        int $nombreNuits,
        string $dateDebut
    ): ?string {
        // Horizon : 1 an après la date de début
        $dateFinHorizon = Dates::ajouter($dateDebut, 365);

        // Tester chaque jour comme date d'arrivée potentielle
        $dateTest = $dateDebut;
        while ($dateTest < $dateFinHorizon) {
            // Calculer la date de départ pour ce séjour
            $dateDepart = Dates::ajouter($dateTest, $nombreNuits);

            // Vérifier si le bungalow est disponible pour cette période
            if (Disponibilite::estDisponible($db, $idBungalow, $dateTest, $dateDepart)) {
                return $dateTest;
            }

            // Passer au jour suivant
            $dateTest = Dates::ajouter($dateTest, 1);
        }

        // Aucune date trouvée dans l'horizon d'un an
        return null;
    }
}
