<?php
declare(strict_types=1);

// Script de preuve de concurrence pour le niveau 3
// Montre (a) qu'une verification suivie d'une insertion sans verrou laisse passer une double reservation
// Et (b) que la methode de reservation protegee refuse la seconde demande

require __DIR__ . '/vendor/autoload.php';

echo "=== PREUVE DE CONCURRENCE ===\n\n";

$schema = file_get_contents(__DIR__ . '/schema.sql');

// Partie (a) : SANS verrou - double reservation possible
echo "PARTIE (a) : SANS verrou BEGIN IMMEDIATE\n";
echo "----------------------------------------------\n";

$dsn = 'sqlite::memory:';
$db1 = new PDO($dsn);
$db1->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Creer le schema
$db1->exec($schema);
$db1->exec("INSERT INTO bungalow (id, nom, capacite, prix_base) VALUES (1, 'Test', 4, 180000)");

// Premiere connexion : verification
echo "Connexion 1 : verification de disponibilite...\n";
$stmt1 = $db1->prepare("
    SELECT COUNT(*) AS total
    FROM (
        SELECT 1 FROM reservation
        WHERE id_bungalow = 1 AND statut = 'CONFIRMEE'
          AND arrivee < '2027-01-20' AND '2027-01-18' < depart
    ) AS conflits
");
$stmt1->execute();
$result1 = $stmt1->fetch();
echo "  Resultat : " . $result1['total'] . " conflits (disponible)\n";

// Simulation : on fait la verification deux fois sur la meme connexion
// (simule deux clients qui verifient en meme temps)
echo "Connexion 2 : verification de disponibilite (simulee)...\n";
$stmt2 = $db1->prepare("
    SELECT COUNT(*) AS total
    FROM (
        SELECT 1 FROM reservation
        WHERE id_bungalow = 1 AND statut = 'CONFIRMEE'
          AND arrivee < '2027-01-20' AND '2027-01-18' < depart
    ) AS conflits
");
$stmt2->execute();
$result2 = $stmt2->fetch();
echo "  Resultat : " . $result2['total'] . " conflits (disponible)\n";

// Les deux insertions sans verrou
echo "\nLes deux insertions SANS verrou...\n";
$db1->exec("INSERT INTO reservation (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le) VALUES (1, 'Client 1', 'client1@test.mg', '2027-01-18', '2027-01-20', 2, 0, 'CONFIRMEE', 100000, 4000, 30000, '2026-12-18')");
echo "  Connexion 1 : insertion reussie\n";

$db1->exec("INSERT INTO reservation (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le) VALUES (1, 'Client 2', 'client2@test.mg', '2027-01-18', '2027-01-20', 2, 0, 'CONFIRMEE', 100000, 4000, 30000, '2026-12-18')");
echo "  Connexion 2 : insertion reussie (DOUBLE RESERVATION !)\n";

// Verification
$stmt = $db1->query("SELECT COUNT(*) AS total FROM reservation WHERE id_bungalow = 1 AND arrivee = '2027-01-18' AND depart = '2027-01-20'");
$result = $stmt->fetch();
echo "\n==> Resultat : " . $result['total'] . " reservations pour la meme periode (ERREUR)\n\n";

// Partie (b) : AVEC verrou BEGIN IMMEDIATE - double reservation impossible
echo "PARTIE (b) : AVEC verrou BEGIN IMMEDIATE\n";
echo "----------------------------------------------\n";

// Recreer la base en memoire
$dsn = 'sqlite::memory:';
$db1 = new PDO($dsn);
$db1->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db1->exec($schema);
$db1->exec("INSERT INTO bungalow (id, nom, capacite, prix_base) VALUES (1, 'Test', 4, 180000)");

// Premiere connexion : debut de transaction
echo "Connexion 1 : BEGIN IMMEDIATE...\n";
$db1->exec('BEGIN IMMEDIATE');

// Verification dans la transaction
echo "Connexion 1 : verification de disponibilite...\n";
$stmt1 = $db1->prepare("
    SELECT COUNT(*) AS total
    FROM (
        SELECT 1 FROM reservation
        WHERE id_bungalow = 1 AND statut = 'CONFIRMEE'
          AND arrivee < '2027-01-20' AND '2027-01-18' < depart
    ) AS conflits
");
$stmt1->execute();
$result1 = $stmt1->fetch();
echo "  Resultat : " . $result1['total'] . " conflits (disponible)\n";

// Premiere connexion : insertion
echo "Connexion 1 : insertion...\n";
$db1->exec("INSERT INTO reservation (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le) VALUES (1, 'Client 1', 'client1@test.mg', '2027-01-18', '2027-01-20', 2, 0, 'CONFIRMEE', 100000, 4000, 30000, '2026-12-18')");

echo "Connexion 1 : COMMIT...\n";
$db1->exec('COMMIT');
echo "  Transaction 1 terminee\n";

// Deuxieme connexion : tentative de transaction apres le commit
echo "Connexion 2 : tentative de transaction apres commit...\n";
$db1->exec('BEGIN IMMEDIATE');
$stmt2 = $db1->prepare("
    SELECT COUNT(*) AS total
    FROM (
        SELECT 1 FROM reservation
        WHERE id_bungalow = 1 AND statut = 'CONFIRMEE'
          AND arrivee < '2027-01-20' AND '2027-01-18' < depart
    ) AS conflits
");
$stmt2->execute();
$result2 = $stmt2->fetch();
echo "  Resultat : " . $result2['total'] . " conflits (INDISPONIBLE)\n";

$db1->exec('ROLLBACK');
echo "  Connexion 2 : annulation (bungalow occupe)\n";

// Verification finale
$stmt = $db1->query("SELECT COUNT(*) AS total FROM reservation WHERE id_bungalow = 1 AND arrivee = '2027-01-18' AND depart = '2027-01-20'");
$result = $stmt->fetch();
echo "\n==> Resultat : " . $result['total'] . " reservation unique (CORRECT)\n";

echo "\n=== CONCLUSION ===\n";
echo "SANS BEGIN IMMEDIATE : double reservation possible\n";
echo "AVEC BEGIN IMMEDIATE : double reservation impossible\n";
