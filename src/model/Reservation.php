<?php 

namespace Bungalows\model;
use Bungalows\Dates;
use Bungalows\model\Bungalow;
use DateTime;
use PDO;

final class Reservation{
    
    private PDO $db;
    
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function dateIsValid(DateTime $dateArrive):bool{
        $dateAndroany = new DateTime();
        if($dateAndroany < $dateArrive){
            return false;
        }
        return true;
    }

    public function capaciteIsValid(int $adulte, int $enfant, string $nomBungalow):bool{
        $bungalow = new Bungalow($this->db);
        $capaciteBungalow = $bungalow->getCapaciteByNom($nomBungalow);
        $capaciteClient = $adulte + ($enfant/2);
        if($capaciteClient > $capaciteBungalow){
            return false;
        }
        return true;
    }

    public function sejourIsValid(int $sejourClient):bool{
        $sejourMax = 30;
        if($sejourClient>$sejourMax){
            return false;
        }
        return true;
    }

    function accepterReservation(){
        //TODO
        return true;
    }

    public function getSaisonTarif(){
        return 0;
    }

}