<?php

declare(strict_types=1);

namespace App;

use PDO;

final class Annulation
{
    public const SEUIL_TOTAL = 7;     // écart >= 7 jours : 100 %
    public const SEUIL_MOITIE = 3;    // écart de 3 à 6 jours : 50 %, sinon 0 %

    public static function pourcentage(int $ecart): int
    {
        if ($ecart >= self::SEUIL_TOTAL) {
            return 100;
        }
        return $ecart >= self::SEUIL_MOITIE ? 50 : 0;
    }

    /** @return array{0: bool, 1: string} */
    public static function annuler(PDO $pdo, string $id, string $dateJour): array
    {
        if (!Validation::dateValide($dateJour)) {
            return [false, 'R8 : la date du jour doit être une date AAAA-MM-JJ valide.'];
        }

        $reservation = false;
        if (preg_match('/^[0-9]+$/', $id)) {
            $stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
            $stmt->execute([':id' => (int) $id]);
            $reservation = $stmt->fetch();
        }
        if ($reservation === false) {
            return [false, 'R8 : la réservation n° ' . $id . ' n\'existe pas.'];
        }
        if ($reservation['statut'] === 'annulee') {
            return [false, 'R8 : la réservation n° ' . $id . ' est déjà annulée.'];
        }

        $ecart = Validation::ecartJours($dateJour, (string) $reservation['date_debut']);
        if ($ecart < 0) {
            return [false, 'R8 : la réservation n° ' . $id . ' a déjà commencé, elle ne peut plus être annulée.'];
        }

        $pourcent = self::pourcentage($ecart);
        $remboursement = intdiv((int) $reservation['montant'] * $pourcent, 100);

        $stmt = $pdo->prepare(
            "UPDATE reservations
                SET statut = 'annulee', date_annulation = :jour, remboursement = :remb
              WHERE id = :id"
        );
        $stmt->execute([':jour' => $dateJour, ':remb' => $remboursement, ':id' => (int) $id]);

        return [true, 'Réservation n° ' . $id . ' annulée. Remboursement : '
            . number_format($remboursement, 0, ',', ' ') . ' Ar (' . $pourcent . ' %).'];
    }
}