<?php
declare(strict_types=1);

namespace Bungalows\model\interface;

use Bungalows\Base;
use Bungalows\model\Bungalow;
use Bungalows\model\Reservation;
use Bungalows\services\Devis;
use Flight;

/** Enregistre les services dans le conteneur Flight, avec une seule connexion PDO partagée. */
final class Modeles
{
    public static function enregistrer(): void
    {
        $db = Base::ouvrir();
        Flight::set('db', $db);

        Flight::register('bungalow', Bungalow::class, [$db]);
        Flight::register('reservation', Reservation::class, [$db]);
        Flight::register('devis', Devis::class);
    }
}
