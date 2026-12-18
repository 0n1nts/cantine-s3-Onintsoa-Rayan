<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;

// R4 : la cuisine sert au plus 120 couverts par jour.

final class Disponibilite
{
    public const CAPACITE_PAR_JOUR = 120;

    // Couverts déjà réservés = somme des réservations confirmé, les commandes annulées ne comptent pas

    public static function couvertsReserves(PDO $pdo, string $jour): int
    {
        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0)
             FROM reservations
             WHERE statut = 'confirmee'
               AND date_debut <= :jour
               AND date_fin >= :jour"
        );
        $stmt->execute([':jour' => $jour]);

        return (int) $stmt->fetchColumn();
    }

    //R4 : pour chaque jour, déjà réservés + demandés <= 120. Un seul jour dépasseant suffit pour refuser.

    public static function verifier(PDO $pdo, string $debut, string $fin, int $couverts): ?string
    {
        $jour = new DateTime($debut);
        $dernier = new DateTime($fin);

        while ($jour <= $dernier) {
            $date = $jour->format('Y-m-d');
            $deja = self::couvertsReserves($pdo, $date);
            if ($deja + $couverts > self::CAPACITE_PAR_JOUR) {
                return "R4 : plus assez de places le $date ($deja couverts déjà réservés, "
                    . "maximum " . self::CAPACITE_PAR_JOUR . ' par jour).';
            }
            $jour->modify('+1 day');
        }

        return null;
    }
}