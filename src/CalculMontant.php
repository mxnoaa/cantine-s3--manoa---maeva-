<?php

declare(strict_types=1);

namespace App;

use PDO;

final class CalculMontant
{
    public static function calculer(
        PDO $pdo,
        int $couverts,
        string $menu,
        string $dateDebut,
        string $dateFin,
        string $dateJour
    ): int {
        // Recuperer le prix du menu
        $stmt = $pdo->prepare(
            'SELECT prix FROM menus WHERE code = :code'
        );
        $stmt->execute([':code' => $menu]);

        $prixCouvert = (int) $stmt->fetchColumn();

        // Nombre de repas
        $nombreJours = Dates::duree($dateDebut, $dateFin);
        $repas = $couverts * $nombreJours;

        // R5 : prix de base
        $montant = $repas * $prixCouvert;

        // R5 : majoration express si ecart entre 2 et 4 jours
        $ecart = Dates::ecart($dateJour, $dateDebut);

        if ($ecart >= 2 && $ecart <= 4) {
            $montant += intdiv($montant * 10, 100);
        }

        // R6 : remise de 10 % si au moins 100 repas
        if ($repas >= 100) {
            $montant -= intdiv($montant * 10, 100);
        }

        // R7 : arrondir a la centaine superieure
        $montant = intdiv($montant + 99, 100) * 100;

        return $montant;
    }
}