<?php

namespace Bungalows\services;

use Bungalows\Dates;
use Bungalows\model\Bungalow;
use Bungalows\model\Reservation;
use Flight;

class Devis {

    // On calcul d'abord avec les base, le sejour minimal 
    // puis on passe sur le type de jour week-end ou ouvrable
    // et enfin on calcul avec l'augmentation de Saison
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

    //On doit juste ajouter les remise avec le devis de base afin d'avoir
    // les devis avec remises deja planter dans le prix du client
    public function calculDevisAvecRemise(){
        //TODO
        return 0;
    }
}
