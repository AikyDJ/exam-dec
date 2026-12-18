<?php
declare(strict_types=1);

namespace Bungalows;

use DateTimeImmutable;

/**
 * Outils de dates fournis aux étudiants. Toutes les dates sont des chaînes « AAAA-MM-JJ ».
 */
final class Dates
{
    /** Retourne la date, ou null si le texte n'est pas une vraie date (ex. 2027-02-30). */
    public static function lire(string $texte): ?DateTimeImmutable
    {
        $d = DateTimeImmutable::createFromFormat('!Y-m-d', $texte);
        if ($d === false || $d->format('Y-m-d') !== $texte) {
            return null;
        }
        return $d;
    }

    /** Nombre de jours de $de à $a (négatif si $a est avant $de). */
    public static function ecartJours(string $de, string $a): int
    {
        return (int) self::lire($de)->diff(self::lire($a))->format('%r%a');
    }

    /** Ajoute (ou retire) des jours à une date. */
    public static function ajouter(string $date, int $jours): string
    {
        return self::lire($date)->modify(($jours >= 0 ? '+' : '') . $jours . ' day')->format('Y-m-d');
    }

    /**
     * Liste des nuits d'un séjour : de l'arrivée (incluse) au départ (exclu).
     * nuits('2027-01-10', '2027-01-12') donne ['2027-01-10', '2027-01-11'].
     */
    public static function nuits(string $arrivee, string $depart): array
    {
        $liste = [];
        for ($n = $arrivee; $n < $depart; $n = self::ajouter($n, 1)) {
            $liste[] = $n;
        }
        return $liste;
    }
/*
    Disponibilite:
*/
    public static function getDisponibilite(string $arrivee, string $depart,int $idBungalow): bool {
        $db = Base::ouvrir();
        $stm = 'SELECT * FROM reservation r
                JOIN fermeture f ON r.id_bungalow = f.id_bungalow
                WHERE r.id_bungalow = :idBungalow
                AND (r.arrivee < :depart AND r.depart > :arrivee)
                -- OR (f.debut < :depart AND f.fin > :arrivee)
                AND statut = "CONFIRMEE" ';
        $liste = $db->prepare($stm ,['idBungalow' => $idBungalow, 'depart' => $depart, 'arrivee' => $arrivee])->fetchAll();
        return count($liste) > 0 ? true : false;
    }
}
