<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\Validation;
use App\Disponibilite;
<<<<<<< HEAD
use App\Annulation;
=======
use App\Tarif;

>>>>>>> 696a91f2d014019c22665f280b4ae76e80aa1ddf

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).
// T1 : réservation. Pour l'instant, aucun contrôle (R1 à R4 arrivent dans T2 et T3).
Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();
    $d = Flight::request()->data->getData();   // champs du formulaire

    $client   = trim((string) ($d['client'] ?? ''));
    $menu     = (string) ($d['menu'] ?? '');
    $couverts = trim((string) ($d['couverts'] ?? ''));
    $debut    = trim((string) ($d['date_debut'] ?? ''));
    $fin      = trim((string) ($d['date_fin'] ?? ''));
    $dateJour = trim((string) ($d['date_jour'] ?? ''));

        // Le premier refus s'affiche seul, dans l'ordre R1, R2, (R3, R4 : tâche T3 de B).
    $erreur = Validation::verifierSaisies($pdo, $client, $menu, $couverts);
    if ($erreur === null && !Validation::dateValide($dateJour)) {
        $erreur = 'R2 : la date du jour doit être une date AAAA-MM-JJ valide.';
    }
    $erreur ??= Validation::verifierDates($debut, $fin);
    $erreur ??= Validation::verifierDelai($dateJour, $debut);
    $erreur ??= Disponibilite::verifier($pdo, $debut, $fin, (int) $couverts);

    if ($erreur === null) {
        // T5 : montant calculé avec R5, R6, R7 (voir src/Tarif.php).
        $stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
        $stmt->execute([':code' => $menu]);
        $prix = (int) $stmt->fetchColumn();
        $montant = Tarif::calculer($prix, (int) $couverts, $dateJour, $debut, $fin);

        $stmt = $pdo->prepare(
            "INSERT INTO reservations
                (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
             VALUES (:client, :menu, :couverts, :debut, :fin, :montant, 'confirmee', :jour)"
        );
        $stmt->execute([
            ':client' => $client, ':menu' => $menu, ':couverts' => (int) $couverts,
            ':debut' => $debut, ':fin' => $fin, ':montant' => $montant, ':jour' => $dateJour,
        ]);
        $message = 'Réservation n° ' . $pdo->lastInsertId() . ' enregistrée pour ' . $client
            . '. Montant : ' . number_format($montant, 0, '', ' ') . ' Ar.';
    } else {
        $message = $erreur;
    }

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $erreur === null ? 'succes' : 'erreur',
        'saisie' => $erreur === null ? [] : $d,   // on remet les valeurs tapées en cas d'erreur
        'dateJour' => $dateJour,
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    $pdo = Database::connexion();
    $d = Flight::request()->data->getData();
    $dateJour = trim((string) ($d['date_jour'] ?? ''));

    [$ok, $message] = Annulation::annuler($pdo, $id, $dateJour);

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $ok ? 'succes' : 'erreur',
        'saisie' => [],
        'dateJour' => $dateJour,
    ]);
});
Flight::start();
