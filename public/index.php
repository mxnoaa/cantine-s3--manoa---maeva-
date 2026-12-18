<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\Validation;
use App\ControleDisponibilite;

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
        'dateJour' => '2026-03-02',
    ]);
});

// Enregistrement d'une réservation
Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();
    $d = Flight::request()->data->getData();

    $client = trim((string) ($d['client'] ?? ''));
    $menu = (string) ($d['menu'] ?? '');
    $couvertsTexte = (string) ($d['couverts'] ?? '');
    $debut = trim((string) ($d['date_debut'] ?? ''));
    $fin = trim((string) ($d['date_fin'] ?? ''));
    $dateJour = trim((string) ($d['date_jour'] ?? ''));

    // R1 et R2 : validation des saisies et des dates
    $erreur = Validation::r1($pdo, $client, $couvertsTexte, $menu)
        ?? Validation::r2($debut, $fin);

    // R3 : délai minimum de préparation de 2 jours
    if (
        $erreur === null &&
        !ControleDisponibilite::verifierR3($dateJour, $debut)
    ) {
        $erreur = 'R3 : le début doit être au moins 2 jours après la date du jour.';
    }

    // R4 : disponibilité maximale de 120 couverts par jour
    if ($erreur === null) {
        $couverts = (int) trim($couvertsTexte);

        if (!ControleDisponibilite::verifierR4(
            $pdo,
            $couverts,
            $debut,
            $fin
        )) {
            $erreur = 'R4 : le nombre de couverts disponibles est insuffisant.';
        }
    }

    // En cas d'erreur, afficher le formulaire avec le message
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

    // Enregistrement de la réservation
    $couverts = (int) trim($couvertsTexte);

    $stmt = $pdo->prepare(
        "INSERT INTO reservations
        (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
        VALUES (:client, :menu, :couverts, :debut, :fin, 0, 'confirmee', :jour)"
    );

    $stmt->execute([
        ':client' => $client,
        ':menu' => $menu,
        ':couverts' => $couverts,
        ':debut' => $debut,
        ':fin' => $fin,
        ':jour' => $dateJour,
    ]);

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => 'Reservation n° ' . $pdo->lastInsertId() . ' confirmee.',
        'type' => 'succes',
        'saisie' => [],
        'dateJour' => $dateJour,
    ]);
});

Flight::start();