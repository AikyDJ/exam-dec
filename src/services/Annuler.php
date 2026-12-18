<?php

namespace Bungalows\services;

use Bungalows\model\Reservation;
use DateTime;

class Annuler
{


    /**
     * R13 + R14 : pourcentage de pénalité selon le nombre de jours
     * entre la date d'annulation et la date d'arrivée.
     * R14 : si la nuit d'arrivée est de haute saison (coefficient 150),
     * les seuils de jours sont doublés. Seule la nuit d'arrivée compte.
     */
    public function getPenaliteAnnulation(DateTime $dateAnnulation,DateTime $dateArrive): int {

        // Nombre de jours avant l'arrivée
        $joursRestants = (int) $dateAnnulation
            ->diff($dateArrive)
            ->format('%r%a');

        // Vérifier si la date d'arrivée est en haute saison
        $reservation = new Reservation();

        $saison = $reservation->getSaisonTarif(
            $dateArrive->format('Y-m-d')
        );

        $hauteSaison = ($saison === 1.5);

        // Arrivée dépassée ou le jour même
        if ($joursRestants <= 0) {
            return 100;
        }

        // Délais selon la saison
        if ($hauteSaison) {

            if ($joursRestants >= 28) {
                return 0;
            }

            if ($joursRestants >= 14) {
                return 30;
            }

            if ($joursRestants >= 4) {
                return 70;
            }

            return 100;
        } else {

            if ($joursRestants >= 14) {
                return 0;
            }

            if ($joursRestants >= 7) {
                return 30;
            }

            if ($joursRestants >= 2) {
                return 70;
            }

            return 100;
        }
    }


    public function annulerReservation() {}
}
