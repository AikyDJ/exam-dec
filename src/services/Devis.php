<?php 

namespace Bungalows\services;
use DateTime;

class Devis {
        
    // On calcul d'abord avec les base, le sejour minimal 
    // puis on passe sur le type de jour week-end ou ouvrable
    // et enfin on calcul avec l'augmentation de Saison
    public function calculDevisBase(){


    }


    

    //On doit juste ajouter les remise avec le devis de base afin d'avoir
    // les devis avec remises deja planter dans le prix du client
    public function calculDevisAvecRemise(){
        //TODO
        return 0;
    }
}