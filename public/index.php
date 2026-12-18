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
use App\Annulation;
use App\Dates;

Flight::set('flight.views.path', __DIR__ . '/../views');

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

Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();
    $d = Flight::request()->data->getData();

    $client = trim((string) ($d['client'] ?? ''));
    $menu = (string) ($d['menu'] ?? '');
    $couvertsTexte = (string) ($d['couverts'] ?? '');
    $debut = trim((string) ($d['date_debut'] ?? ''));
    $fin = trim((string) ($d['date_fin'] ?? ''));
    $dateJour = trim((string) ($d['date_jour'] ?? date('Y-m-d')));

    $erreur = Validation::r1($pdo, $client, $couvertsTexte, $menu)
        ?? Validation::r2($debut, $fin);

    if (
        $erreur === null &&
        !ControleDisponibilite::verifierR3($dateJour, $debut)
    ) {
        $erreur = 'R3 : le debut doit etre au moins 2 jours apres la date du jour.';
    }

    $couverts = (int) trim($couvertsTexte);

    if (
        $erreur === null &&
        !ControleDisponibilite::verifierR4($pdo, $couverts, $debut, $fin)
    ) {
        $erreur = 'R4 : le nombre de couverts disponibles est insuffisant.';
    }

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

    $montant = CalculMontant::calculer(
        $pdo,
        $couverts,
        $menu,
        $debut,
        $fin,
        $dateJour
    );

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

Flight::route('POST /annuler/@id', function (string $id) {
    $pdo = Database::connexion();
    $dateJour = trim((string) (Flight::request()->data->getData()['date_jour'] ?? ''));

    $afficher = function (string $message, string $type) use ($pdo, $dateJour) {
        Flight::render('accueil', [
            'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
            'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
            'message' => $message,
            'type' => $type,
            'saisie' => [],
            'dateJour' => $dateJour,
        ]);
    };

    if (!Dates::estValide($dateJour)) {
        $afficher('R8 : la date du jour doit etre au format AAAA-MM-JJ.', 'erreur');
        return;
    }

    $reservation = false;
    if (preg_match('/^\d+$/', $id)) {
        $stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
        $stmt->execute([':id' => (int) $id]);
        $reservation = $stmt->fetch();
    }
    if ($reservation === false) {
        $afficher("R8 : la reservation n° $id n'existe pas.", 'erreur');
        return;
    }

    if ($reservation['statut'] === 'annulee') {
        $afficher("R8 : la reservation n° $id est deja annulee.", 'erreur');
        return;
    }

    $pourcentage = Annulation::pourcentage(Dates::ecart($dateJour, $reservation['date_debut']));
    if ($pourcentage === null) {
        $afficher("R8 : la reservation n° $id a deja commence, on ne peut plus l'annuler.", 'erreur');
        return;
    }

    $remboursement = intdiv((int) $reservation['montant'] * $pourcentage, 100);

    $stmt = $pdo->prepare(
        "UPDATE reservations
         SET statut = 'annulee', date_annulation = :jour, remboursement = :remb
         WHERE id = :id"
    );
    $stmt->execute([':jour' => $dateJour, ':remb' => $remboursement, ':id' => (int) $id]);

    $afficher(
        "Reservation n° $id annulee : remboursement de " . number_format($remboursement, 0, '', ' ') . " Ar ($pourcentage %).",
        'succes'
    );
});

Flight::start();