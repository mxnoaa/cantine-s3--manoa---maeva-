<?php

declare(strict_types=1);

namespace App;

use PDO;

final class Validation
{

    public static function r1(PDO $pdo, string $client, string $couverts, string $menu): ?string
    {
        $longueur = mb_strlen(trim($client));
        if ($longueur < 1 || $longueur > 40) {
            return 'R1 : le nom du client doit compter de 1 a 40 caracteres.';
        }

        $couverts = trim($couverts);
        if (!preg_match('/^\d+$/', $couverts) || (int) $couverts < 1 || (int) $couverts > 50) {
            return 'R1 : les couverts par jour doivent etre un entier de 1 a 50.';
        }

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = :code');
        $stmt->execute([':code' => $menu]);
        if ((int) $stmt->fetchColumn() === 0) {
            return "R1 : ce menu n'existe pas.";
        }

        return null;
    }

    public static function r2(string $debut, string $fin): ?string
    {
        if (!Dates::estValide($debut) || !Dates::estValide($fin)) {
            return 'R2 : les dates doivent etre au format AAAA-MM-JJ et exister.';
        }
        if ($fin < $debut) {
            return 'R2 : la date de fin ne peut pas etre avant la date de debut.';
        }
        if (Dates::duree($debut, $fin) > 5) {
            return "R2 : la duree est d'au plus 5 jours.";
        }

        return null;
    }
}