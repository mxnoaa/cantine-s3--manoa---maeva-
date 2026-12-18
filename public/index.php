<?php

declare(strict_types=1);

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\Validation;
use App\ControleDisponibilite;
use App\CalculMontant;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,
        'type' => 'succes',
        'saisie' => [],
        'dateJour' => date('Y-m-d'),
    ]);
});

// Enregistrement d'une reservation
Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();
    $d = Flight::request()->data->getData();

    $client = trim((string) ($d['client'] ?? ''));
    $menu = (string) ($d['menu'] ?? '');
    $couvertsTexte = (string) ($d['couverts'] ?? '');
    $debut = trim((string) ($d['date_debut'] ?? ''));
    $fin = trim((string) ($d['date_fin'] ?? ''));
    $dateJour = trim((string) ($d['date_jour'] ?? date('Y-m-d')));

    // R1 et R2
    $erreur = Validation::r1($pdo, $client, $couvertsTexte, $menu)
        ?? Validation::r2($debut, $fin);

    // R3
    if (
        $erreur === null &&
        !ControleDisponibilite::verifierR3($dateJour, $debut)
    ) {
        $erreur = 'R3 : le debut doit etre au moins 2 jours apres la date du jour.';
    }

    // R4
    $couverts = (int) trim($couvertsTexte);

    if (
        $erreur === null &&
        !ControleDisponibilite::verifierR4($pdo, $couverts, $debut, $fin)
    ) {
        $erreur = 'R4 : le nombre de couverts disponibles est insuffisant.';
    }

    // Affichage des erreurs
    if ($erreur !== null) {
        Flight::render('accueil', [
            'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
            'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
            'message' => $erreur,
            'type' => 'erreur',
            'saisie' => $d,
            'dateJour' => $dateJour,
        ]);
        return;
    }

    // R5, R6 et R7
    $montant = CalculMontant::calculer(
        $pdo,
        $couverts,
        $menu,
        $debut,
        $fin,
        $dateJour
    );

    // Enregistrement
    $stmt = $pdo->prepare(
        "INSERT INTO reservations
        (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
        VALUES (:client, :menu, :couverts, :debut, :fin, :montant, 'confirmee', :jour)"
    );

    $stmt->execute([
        ':client' => $client,
        ':menu' => $menu,
        ':couverts' => $couverts,
        ':debut' => $debut,
        ':fin' => $fin,
        ':montant' => $montant,
        ':jour' => $dateJour,
    ]);

    // Message de succes
    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => 'Reservation n° ' . $pdo->lastInsertId()
            . ' confirmee. Montant : '
            . number_format($montant, 0, '', ' ') . ' Ar',
        'type' => 'succes',
        'saisie' => [],
        'dateJour' => $dateJour,
    ]);
});

Flight::start();