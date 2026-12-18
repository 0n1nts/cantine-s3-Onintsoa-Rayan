<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;

/**
 * Règles R1 et R2 .
 * Manome null rah marina,
 * sinon le message d'erreur (qui commence par le numéro de la règle).
 */
final class Validation
{
    public const COUVERTS_MAX_PAR_RESERVATION = 50;
    public const NOM_MAX = 40;
    public const DUREE_MAX_JOURS = 5;
    public const DELAI_MIN_JOURS = 2;

    /**
     * R1 : nom de 1 à 40 caractères (après trim), couverts entier de 1 à 50,
     * menu existant dans la table menus.
     */
    public static function verifierSaisies(PDO $pdo, string $client, string $menu, string $couverts): ?string
    {
        $client = trim($client);
        $longueur = mb_strlen($client);
        if ($longueur < 1 || $longueur > self::NOM_MAX) {
            return 'R1 : le nom du client doit avoir entre 1 et ' . self::NOM_MAX . ' caractères.';
        }

        // Seulement des chiffres : refuse "abc", "12,5", "-3", "+5", "" ...
        $couverts = trim($couverts);
        if (!preg_match('/^[0-9]+$/', $couverts)
            || (int) $couverts < 1
            || (int) $couverts > self::COUVERTS_MAX_PAR_RESERVATION) {
            return 'R1 : le nombre de couverts par jour doit être un entier entre 1 et '
                . self::COUVERTS_MAX_PAR_RESERVATION . '.';
        }

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = :code');
        $stmt->execute([':code' => $menu]);
        if ((int) $stmt->fetchColumn() === 0) {
            return 'R1 : ce menu n\'existe pas.';
        }

        return null;
    }

    /**
     * R2 : deux dates AAAA-MM-JJ qui existent, fin >= début, durée de 5 jours au plus.
     */
    public static function verifierDates(string $debut, string $fin): ?string
    {
        $d = self::lireDate($debut);
        $f = self::lireDate($fin);
        if ($d === null || $f === null) {
            return 'R2 : les dates doivent être au format AAAA-MM-JJ et exister vraiment.';
        }

        if ($f < $d) {
            return 'R2 : la date de fin ne peut pas être avant la date de début.';
        }

        if (self::nombreJours($debut, $fin) > self::DUREE_MAX_JOURS) {
            return 'R2 : une réservation dure au plus ' . self::DUREE_MAX_JOURS . ' jours.';
        }

        return null;
    }
    
    // R3 : premier jour tombe au moins 2 jours après la date du jour (date venant du formulaire)
    public static function verifierDelai(string $dateJour, string $debut): ?string
    {
        if (self::ecartJours($dateJour, $debut) < self::DELAI_MIN_JOURS) {
            return 'R3 : la réservation doit commencer au moins ' . self::DELAI_MIN_JOURS
                . ' jours après la date du jour.';
        }

        return null;
    }

    /** La date du jour (paramètre de test) doit elle aussi être une vraie date. */
    public static function dateValide(string $texte): bool
    {
        return self::lireDate($texte) !== null;
    }

    // ----- outils sur les dates (B s'en servira pour R3 et R4) -----

    /** Renvoie un DateTime, ou null si le texte n'est pas une vraie date AAAA-MM-JJ. */
    public static function lireDate(string $texte): ?DateTime
    {
        $d = DateTime::createFromFormat('!Y-m-d', $texte);

        return ($d !== false && $d->format('Y-m-d') === $texte) ? $d : null;
    }

    /** Écart en jours de $a vers $b (négatif si $b est avant $a). Dates déjà validées. */
    public static function ecartJours(string $a, string $b): int
    {
        return (int) (new DateTime($a))->diff(new DateTime($b))->format('%r%a');
    }

    /** Nombre de jours d'une période, premier et dernier jour compris. */
    public static function nombreJours(string $debut, string $fin): int
    {
        return self::ecartJours($debut, $fin) + 1;
    }
}