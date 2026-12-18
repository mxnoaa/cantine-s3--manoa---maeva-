<?php

declare(strict_types=1);

namespace App;

use PDO;
use DateTimeImmutable;

class ControleDisponibilite
{
    // R3 : vérifier que le début est au moins 2 jours après la date du jour
    public static function verifierR3(string $dateJour, string $dateDebut): bool
    {
        $jour = DateTimeImmutable::createFromFormat('!Y-m-d', $dateJour);
        $debut = DateTimeImmutable::createFromFormat('!Y-m-d', $dateDebut);

        if (
            $jour === false ||
            $debut === false ||
            $jour->format('Y-m-d') !== $dateJour ||
            $debut->format('Y-m-d') !== $dateDebut
        ) {
            return false;
        }

        $ecart = (int) $jour->diff($debut)->format('%r%a');

        return $ecart >= 2;
    }

    // R4 : calculer les couverts déjà réservés pour un jour
    public static function couvertsDejaReserves(PDO $pdo, string $jour): int
    {
        $sql = "
            SELECT COALESCE(SUM(couverts), 0)
            FROM reservations
            WHERE statut = 'confirmee'
            AND date_debut <= :jour
            AND date_fin >= :jour
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([':jour' => $jour]);

        return (int) $stmt->fetchColumn();
    }

    // R4 : vérifier la disponibilité pour chaque jour de la période
    public static function verifierR4(
        PDO $pdo,
        int $couverts,
        string $dateDebut,
        string $dateFin
    ): bool {

        $debut = DateTimeImmutable::createFromFormat('!Y-m-d', $dateDebut);
        $fin = DateTimeImmutable::createFromFormat('!Y-m-d', $dateFin);

        if (
            $debut === false ||
            $fin === false ||
            $debut->format('Y-m-d') !== $dateDebut ||
            $fin->format('Y-m-d') !== $dateFin ||
            $fin < $debut
        ) {
            return false;
        }

        $jour = $debut;

        while ($jour <= $fin) {
            $date = $jour->format('Y-m-d');

            $dejaReserves = self::couvertsDejaReserves($pdo, $date);

            if ($dejaReserves + $couverts > 120) {
                return false;
            }

            $jour = $jour->modify('+1 day');
        }

        return true;
    }


    public static function verifierB1(
        PDO $pdo,
        string $client,
        string $dateDebut,
        string $dateFin
    ): bool {
        $sql = "
            SELECT COUNT(*)
            FROM reservations
            WHERE statut = 'confirmee'
            AND LOWER(TRIM(client)) = LOWER(TRIM(:client))
            AND date_debut <= :date_fin
            AND date_fin >= :date_debut
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':client' => $client,
            ':date_debut' => $dateDebut,
            ':date_fin' => $dateFin,
        ]);

        return (int) $stmt->fetchColumn() === 0;
    }
}