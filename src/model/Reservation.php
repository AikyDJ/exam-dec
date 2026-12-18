<?php
declare(strict_types=1);

namespace Bungalows\model;

use Bungalows\Base;
use Bungalows\Dates;
use DateTime;
use Flight;
use PDO;

final class Reservation extends Table
{
    protected string $table = 'reservation';
    /** @var list<string> Toutes les colonnes de la table reservation. */
    protected array $colonnes = [
        'id',
        'id_bungalow',
        'nom_client',
        'email',
        'arrivee',
        'depart',
        'adultes',
        'enfants',
        'statut',
        'net',
        'taxe',
        'verse',
        'penalite',
        'remboursement',
        'cree_le',
        'annulee_le',
    ];

    public function dateIsValid(DateTime $dateArrive): bool
    {
        $dateAndroany = new DateTime();
        if ($dateAndroany < $dateArrive) {
            return false;
        }
        return true;
    }

    public function capaciteIsValid(int $adulte, int $enfant, string $nomBungalow): bool
    {
        $bungalow = new Bungalow($this->db);
        $capaciteBungalow = $bungalow->getCapaciteByNom($nomBungalow);
        $capaciteClient = $adulte + ($enfant / 2);
        if ($capaciteClient > $capaciteBungalow) {
            return false;
        }
        return true;
    }

    public function sejourIsValid(int $sejourClient): bool
    {
        $sejourMax = 30;
        if ($sejourClient > $sejourMax) {
            return false;
        }
        return true;
    }

    public function accepterReservation()
    {
        //
        $adulte = (int) Flight::request()->data->adultes;
        $enfant = (int) Flight::request()->data->enfants;
        $nomBungalow = (string) Flight::request()->data->nom_bungalow;
        $sejourClient = Dates::ecartJours((string) Flight::request()->data->arrivee, (string) Flight::request()->data->depart);
        $arrive = (string) Flight::request()->data->arrivee;
        $depart = (string) Flight::request()->data->depart;
        $idBungalow = (int) Flight::request()->data->id_bungalow;
        try {
            // capasite max depase
            if (!$this->capaciteIsValid($adulte, $enfant, $nomBungalow)) {
                throw new \Exception('Capacité maximale dépassée');
            }
            // sejour trop long
            if (!$this->sejourIsValid($sejourClient)) {
                throw new \Exception('Séjour trop long');
            }
            // bungalow non disponible
            if (Dates::getDisponibilite($arrive, $depart, $idBungalow)) {
                throw new \Exception('Bungalow non disponible');
            }
        } catch (\Exception $e) {
            return $e->getMessage();
        }
        return true;
    }
}
