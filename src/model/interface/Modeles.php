<?php
declare(strict_types=1);

namespace Bungalows\model;

use Bungalows\Base;
use Flight;

/** Enregistre les modèles dans le conteneur Flight, avec une seule connexion PDO partagée. */
final class Modeles
{
    public static function enregistrer(): void
    {
        Flight::set('db', Base::ouvrir());

        Flight::register('bungalow', Bungalow::class);
        Flight::register('fermeture', Fermeture::class);
        Flight::register('reservation', Reservation::class);
    }
}
