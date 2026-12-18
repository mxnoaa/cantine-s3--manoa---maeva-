<?php

declare(strict_types=1);

namespace App;

use DateTime;

final class Dates
{
    
    public static function estValide(string $texte): bool
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $texte)) {
            return false;
        }
        $d = DateTime::createFromFormat('!Y-m-d', $texte);

        return $d !== false && $d->format('Y-m-d') === $texte;
    }

    public static function ecart(string $a, string $b): int
    {
        return (int) (new DateTime($a))->diff(new DateTime($b))->format('%r%a');
    }

    public static function duree(string $debut, string $fin): int
    {
        return self::ecart($debut, $fin) + 1;
    }
}