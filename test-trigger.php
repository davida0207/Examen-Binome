<?php
declare(strict_types=1);

// Script de test pour le Bonus B : Déclencheur SQL
// Ce script montre que le trigger refuse les INSERT chevauchants

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Base;

echo "=== Test du déclencheur SQL (Bonus B) ===\n\n";

// Ouvrir la base
$db = Base::ouvrir();

// Supprimer le trigger s'il existe déjà
$db->exec('DROP TRIGGER IF EXISTS avant_insertion_reservation');
echo "✓ Trigger supprimé s'il existait\n";

// Charger le trigger depuis le fichier SQL
$sql = file_get_contents(__DIR__ . '/bonus-declencheur.sql');
$db->exec($sql);
echo "✓ Trigger créé depuis bonus-declencheur.sql\n\n";

// Test 1 : INSERT sans chevauchement (doit réussir)
echo "--- Test 1 : INSERT sans chevauchement ---\n";
try {
    $db->exec("INSERT INTO reservation (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
               VALUES (1, 'Test Trigger', 'test@example.mg', '2027-02-20', '2027-02-23', 2, 0, 'CONFIRMEE', 360000, 12000, 108000, '2026-12-18')");
    echo "✓ INSERT réussi (pas de chevauchement)\n\n";
} catch (Exception $e) {
    echo "✗ Erreur : " . $e->getMessage() . "\n\n";
}

// Test 2 : INSERT avec chevauchement (doit échouer avec "CHEVAUCHEMENT")
echo "--- Test 2 : INSERT avec chevauchement (même période que Test 1) ---\n";
try {
    $db->exec("INSERT INTO reservation (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
               VALUES (1, 'Test Chevauchement', 'test@example.mg', '2027-02-21', '2027-02-24', 2, 0, 'CONFIRMEE', 360000, 12000, 108000, '2026-12-18')");
    echo "✗ INSERT a réussi (ERREUR : aurait dû échouer !)\n\n";
} catch (Exception $e) {
    echo "✓ INSERT refusé par le trigger : " . $e->getMessage() . "\n\n";
}

// Test 3 : INSERT avec statut ANNULEE (doit réussir car le trigger ne s'applique qu'à CONFIRMEE)
echo "--- Test 3 : INSERT avec statut ANNULEE (trigger ignoré) ---\n";
try {
    $db->exec("INSERT INTO reservation (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
               VALUES (1, 'Test Annulee', 'test@example.mg', '2027-02-21', '2027-02-24', 2, 0, 'ANNULEE', 360000, 12000, 0, '2026-12-18')");
    echo "✓ INSERT réussi (statut ANNULEE, trigger ignoré)\n\n";
} catch (Exception $e) {
    echo "✗ Erreur : " . $e->getMessage() . "\n\n";
}

// Nettoyage : supprimer les réservations de test
echo "--- Nettoyage ---\n";
$db->exec("DELETE FROM reservation WHERE nom_client IN ('Test Trigger', 'Test Chevauchement', 'Test Annulee')");
echo "✓ Réservations de test supprimées\n";

echo "\n=== Fin du test ===\n";
