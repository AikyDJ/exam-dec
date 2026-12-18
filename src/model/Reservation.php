<?php

declare(strict_types=1);

namespace Bungalows\model;

use Bungalows\model\interface\Table;
use Bungalows\Dates;
use DateTime;
use Flight;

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

    //Analyse des valeurs de la date pour voir si la date d'arriver 
    //du client est mise avant la jour actuel. Si elle est alors elle retourne une
    //valeur fausse. Si le jour d'arriver est mise apres le jour actuelle alors 
    //elle retourne une valeur vraie
    public function dateIsValid(DateTime $dateArrive): bool
    {
        $dateAndroany = new DateTime();
        if ($dateAndroany < $dateArrive) {
            return false;
        }
        return true;
    }

    /**
     * Analyse de la capcite pour voir si elle depasse le maximum 
     * d'un bungalow
     */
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

    /**
     * Analyse su le sejour d'un client ne depasse pas le temps maximum imposer.
     */
    public function sejourIsValid(int $sejourClient): bool
    {
        $sejourMax = 30;
        if ($sejourClient > $sejourMax) {
            return false;
        }
        return true;
    }

    /**
     * Valide et ajoute la reservation dans le champ necessaire
     */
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
            if (!Dates::getDisponibilite($arrive, $depart, $idBungalow)) {
                throw new \Exception('Bungalow non disponible');
            }
        } catch (\Exception $e) {
            return $e->getMessage();
        }
        return true;
    }

    /**
     * Fonction pour analyser le jour et mois afin 
     * de trouver le tarif special pour le client.
     */
    public function getSaisonTarif(string $date): float
    {
        $date = new DateTime($date);
        $mois = (int) $date->format('m');
        $jour = (int) $date->format('d');

        // Haute saison : 15 juillet au 15 septembre
        if (
            ($mois === 7 && $jour >= 15) ||
            $mois === 8 ||
            ($mois === 9 && $jour <= 15) ||

            // Haute saison : 15 décembre au 5 janvier
            ($mois === 12 && $jour >= 15) ||
            ($mois === 1 && $jour <= 5)
        ) {
            return 1.5;
        }

        // Saison moyenne : 1er mai au 14 juillet
        // et 16 septembre au 30 novembre
        if (
            ($mois >= 5 && $mois <= 6) ||
            ($mois === 7 && $jour <= 14) ||
            ($mois === 9 && $jour >= 16) ||
            ($mois === 10) ||
            ($mois === 11)
        ) {
            return 1.2;
        }

        // Basse saison : le reste
        return 1.0;
    }


    /**
     * Calcul le tarif selon le jour samedi ou dimanche
     */
    public function getWeekEndTarif(string $date): float
    {
        $date = new DateTime($date);
        $jour = (int) $date->format('N');

        if ($jour === 5 || $jour === 6) {
            return 1.2;
        }

        return 1.0;
    }


    /**
     * Calcul des tarif selon nuit de la reservation
     */
    public function getPrixNuit(int $prixBase, string $date): int
    {
        $saison = $this->getSaisonTarif($date);
        $weekend = $this->getWeekEndTarif($date);

        $prix = $prixBase * $saison * $weekend;

        return (int) round($prix, 0, PHP_ROUND_HALF_UP);
    }

    /** R9 : séjours terminés = CONFIRMEE dont le départ est à la date du jour ou avant. */
    public function compterSejoursTermines(string $email, string $jour): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM reservation
             WHERE lower(trim(email)) = lower(trim(:email))
               AND statut = 'CONFIRMEE'
               AND depart <= :jour"
        );

        $stmt->execute(['email' => $email, 'jour' => $jour]);

        return (int) $stmt->fetchColumn();
    }

    /**
     * R7 : séjour minimal exigé selon les nuits du séjour.
     * 5 nuits si au moins une nuit tombe du 24 décembre au 1er janvier (inclus),
     * sinon 3 nuits si au moins une nuit est de haute saison, sinon 1 nuit.
     * L'exigence la plus forte s'applique.
     */
    public function gettarifSejourMin(string $arrivee, string $depart): int
    {
        $noel = false;
        $haute = false;

        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $d = new DateTime($nuit);
            $mois = (int) $d->format('m');
            $jour = (int) $d->format('d');

            // Fin d'année : du 24 décembre au 1er janvier inclus
            if (($mois === 12 && $jour >= 24) || ($mois === 1 && $jour <= 1)) {
                $noel = true;
            }

            // Haute saison (coefficient 1,5)
            if ($this->getSaisonTarif($nuit) === 1.5) {
                $haute = true;
            }
        }

        if ($noel) {
            return 5;
        }
        if ($haute) {
            return 3;
        }
        return 1;
    }
}
