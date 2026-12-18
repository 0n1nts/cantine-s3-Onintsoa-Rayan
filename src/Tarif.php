<?php

declare(strict_types=1);

namespace App;

final class Tarif
{
    public const MAJORATION_EXPRESS_POURCENT = 10;
    public const ECART_EXPRESS_MAX = 4;        
    public const REMISE_POURCENT = 10;
    public const REPAS_POUR_REMISE = 100;      
    public const ARRONDI = 100;                

   
    public static function calculer(int $prixCouvert, int $couverts, string $dateJour, string $debut, string $fin): int
    {
        // repas = couverts par jour x nombre de jours
        $repas = $couverts * Validation::nombreJours($debut, $fin);

        // R5 : prix de base
        $montant = $repas * $prixCouvert;

        // R5 : majoration express de 10 % si l'écart est de 2 à 4 jours
        $ecart = Validation::ecartJours($dateJour, $debut);
        if ($ecart <= self::ECART_EXPRESS_MAX) {
            $montant += intdiv($montant * self::MAJORATION_EXPRESS_POURCENT, 100);
        }

        // R6 : remise de 10 % sur le montant obtenu après majoration, si repas >= 100
        if ($repas >= self::REPAS_POUR_REMISE) {
            $montant -= intdiv($montant * self::REMISE_POURCENT, 100);
        }

        // R7 : arrondi à la centaine d'Ariary supérieure (un montant rond ne change pas)
        return intdiv($montant + self::ARRONDI - 1, self::ARRONDI) * self::ARRONDI;
    }
}