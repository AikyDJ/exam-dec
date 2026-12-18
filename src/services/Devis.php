<?php
declare(strict_types=1);

namespace Bungalows\services;

use Bungalows\Dates;
use Bungalows\model\Bungalow;
use Bungalows\model\Reservation;
use Flight;

class Devis
{
    /**
     * R5, R6, R7 : sous-total des nuits et détail nuit par nuit.
     * Retourne un tableau, ou un texte de refus.
     */
    public function calculDevisBase()
    {
        $idBungalow = (int) Flight::request()->data->id_bungalow;
        $arrivee = (string) Flight::request()->data->arrivee;
        $depart = (string) Flight::request()->data->depart;

        $reservation = new Reservation();
        $bungalow = new Bungalow(Flight::get('db'));

        $nuits = Dates::nuits($arrivee, $depart);

        // R7 : contrôle du séjour minimal avant tout calcul
        $minimum = $reservation->gettarifSejourMin($arrivee, $depart);
        if (count($nuits) < $minimum) {
            return "Séjour minimal de $minimum nuit(s) non respecté";
        }

        // R5 + R6 : prix de chaque nuit (base × saison × week-end)
        $prixBase = (int) $bungalow->getPrixDeBaseByID($idBungalow);
        $sousTotal = 0;
        $detail = [];
        foreach ($nuits as $nuit) {
            $prix = $reservation->getPrixNuit($prixBase, $nuit);
            $sousTotal += $prix;
            $detail[] = [$nuit, $prix];
        }

        return [
            'nuits' => count($nuits),
            'sous_total' => $sousTotal,
            'detail' => $detail,
        ];
    }

    /**
     * R8 à R12 : applique la remise, la taxe et l'acompte sur le devis de base.
     * Les montants sont des entiers en ariary (aucun float pour l'argent).
     */
    public function calculDevisAvecRemise()
    {
        $devis = $this->calculDevisBase();
        if (is_string($devis)) {
            return $devis;
        }

        $nbnuit = (int) $devis['nuits'];
        $soustotal = (int) $devis['sous_total'];

        $email = trim((string) (Flight::request()->data->email ?? ''));
        $jour = (string) (Flight::request()->data->jour ?: date('Y-m-d'));
        $arrivee = (string) Flight::request()->data->arrivee;
        $adultes = (int) Flight::request()->data->adultes;

        $reservation = new Reservation();

        // R8 : remise de longue durée (10 % dès 7 nuits, 15 % dès 14 nuits).
        $remiseLongueDuree = 0;
        if ($nbnuit >= 14) {
            $remiseLongueDuree = 15;
        } elseif ($nbnuit >= 7) {
            $remiseLongueDuree = 10;
        }

        // R9 : remise de fidélité (5 % dès 2 séjours terminés, 8 % dès 5).
        // Non applicable si au moins une nuit du séjour est de haute saison.
        $remiseFidelite = 0;
        $hauteSaison = false;
        foreach (Dates::nuits($arrivee, (string) Flight::request()->data->depart) as $nuit) {
            if ($reservation->getSaisonTarif($nuit) === 1.5) {
                $hauteSaison = true;
                break;
            }
        }
        if (!$hauteSaison) {
            $sejoursTermines = $reservation->compterSejoursTermines($email, $jour);
            if ($sejoursTermines >= 5) {
                $remiseFidelite = 8;
            } elseif ($sejoursTermines >= 2) {
                $remiseFidelite = 5;
            }
        }

        // R10 : une seule remise, la plus forte. Égalité de % => longue durée.
        $pourcentage = max($remiseLongueDuree, $remiseFidelite);
        $typeRemise = ($remiseLongueDuree >= $remiseFidelite) ? 'longue durée' : 'fidélité';
        $montantRemise = intdiv($soustotal * $pourcentage + 50, 100);

        $net = $soustotal - $montantRemise;

        // R11 : taxe de séjour = 2 000 Ar par adulte et par nuit, 7 premières nuits max.
        // Les enfants sont exonérés. Jamais remisée, payable sur place.
        $taxe = 2000 * $adultes * min($nbnuit, 7);

        // R12 : acompte = 30 % du net, arrondi au millier d'ariary supérieur, sans dépasser le net.
        // Si l'arrivée est dans moins de 7 jours, le net entier est exigé.
        $joursAvantArrivee = Dates::ecartJours($jour, $arrivee);
        if ($joursAvantArrivee < 7) {
            $acompte = $net;
        } else {
            $acompte = min($net, (int) (ceil($net * 0.30 / 1000) * 1000));
        }

        return [
            'nuits' => $nbnuit,
            'sous_total' => $soustotal,
            'remise_pourcentage' => $pourcentage,
            'remise_type' => $pourcentage > 0 ? $typeRemise : 'aucune',
            'remise_montant' => $montantRemise,
            'net' => $net,
            'taxe' => $taxe,
            'total' => $net + $taxe,
            'acompte' => $acompte,
            'detail' => $devis['detail'],
        ];
    }

    /**
     * Format attendu par la vue (voir public/index.php / accueil.php).
     */
    public function calculer(): array
    {
        $devis = $this->calculDevisAvecRemise();
        if (is_string($devis)) {
            return ['erreurs' => [$devis], 'lignes' => [], 'detail' => [], 'reservable' => false];
        }

        $remiseTexte = $devis['remise_pourcentage'] > 0
            ? $devis['remise_pourcentage'] . ' % (' . $devis['remise_type'] . ') : '
                . number_format($devis['remise_montant'], 0, ',', ' ') . ' Ar'
            : 'aucune';

        return [
            'erreurs' => [],
            'lignes' => [
                ['Nuits', $devis['nuits'] . ' nuits'],
                ['Sous-total', $devis['sous_total']],
                ['Remise', $remiseTexte],
                ['Net (hors taxe)', $devis['net']],
                ['Taxe de séjour (payable sur place)', $devis['taxe']],
                ['Total', $devis['total']],
                ['Acompte à verser en ligne', $devis['acompte']],
            ],
            'detail' => $devis['detail'],
            'reservable' => true,
        ];
    }
}

