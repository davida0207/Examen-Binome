-- Bonus B : Déclencheur SQL pour empêcher les chevauchements de réservations
-- Ce trigger refuse l'insertion d'une réservation CONFIRMEE qui chevauche une autre réservation CONFIRMEE
-- ou une période de fermeture, avec le message d'erreur "CHEVAUCHEMENT"

-- Création du trigger BEFORE INSERT sur la table reservation
CREATE TRIGGER IF NOT EXISTS avant_insertion_reservation
BEFORE INSERT ON reservation
WHEN NEW.statut = 'CONFIRMEE'
BEGIN
    -- Vérifier si la nouvelle réservation chevauche une réservation CONFIRMEE existante
    SELECT RAISE(ABORT, 'CHEVAUCHEMENT')
    WHERE EXISTS (
        SELECT 1
        FROM reservation
        WHERE id_bungalow = NEW.id_bungalow
          AND statut = 'CONFIRMEE'
          AND arrivee < NEW.depart
          AND NEW.arrivee < depart
    );

    -- Vérifier si la nouvelle réservation chevauche une période de fermeture
    SELECT RAISE(ABORT, 'CHEVAUCHEMENT')
    WHERE EXISTS (
        SELECT 1
        FROM fermeture
        WHERE id_bungalow = NEW.id_bungalow
          AND debut < NEW.depart
          AND NEW.arrivee < fin
    );
END;

-- Note : Ce trigger ne protège pas contre les conflits de concurrence (deux INSERT simultanés)
-- BEGIN IMMEDIATE est toujours nécessaire pour éviter les doubles réservations
