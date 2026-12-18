# Journal de bord individuel

**Nom et prénom :** ANDRIAMONTA Toavina
**Numéro étudiant :** ETU4235
**Binôme avec :** RAKOTOMALALA Mamy Aiky (ETU3936)

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 13h48 | 1 | Modèles `Bungalow` et `Reservation` : accès base + contrôles R1 (date), R3 (capacité), séjour max | `f6fe5e1` | à compléter : aucun test exécuté sur ce commit | `dateIsValid()` semble inversée (refuse une date future) ; à retester |
| 2 | 18/12 15h13 | 2 | Service `Devis` : squelettes `calculDevisBase()` et `calculDevisAvecRemise()` + fonctions vides de réservation | `e0e873e` | non exécuté (fonctions TODO) | à implémenter : base, week-end, puis saison |
| 3 | 18/12 15h23 | 2 | `Reservation::getSaisonTarif()` : coefficient par saison (haute 1,5, moyenne 1,2, basse 1,0) | `5c09c6c` | non exécuté | bornes : haute 15/07→15/09 et 15/12→05/01, moyenne 01/05→14/07 et 16/09→30/11 |
| 4 | 18/12 15h30 | 1 | Fusion `3936-aiky` : résolution des conflits (`Reservation`, `Dates`), conservation de `getSaisonTarif` et des commentaires | `12704e2` | `php -l` OK sur les 2 fichiers | correction du test de disponibilité inversé (`!getDisponibilite`) ; `Modeles::enregistrer()` attend une classe `Fermeture` inexistante |
| 5 | 18/12 15h56 | 2 | `Reservation::gettarifSejourMin()` (R7 : 5/3/1 nuits) + `Devis::calculDevisBase()` (R5-R6 : sous-total nuit par nuit) | `acd640d` | 6 cas vérifiés sur les données de démo : nuit haute × week-end = 180 000 Ar, séjours min 5 (Noël), 3 (haute saison), 1 ; `php -l` OK | restent à faire : remises R8-R10, taxe R11, acompte R12 dans `calculDevisAvecRemise()` |
| 6 | 18/12 16h30 | 3 | `Annuler::getPenaliteAnnulation()` (R13 : % selon jours avant arrivée ; R14 : seuils doublés si nuit d'arrivée en haute saison) | `3b3aef7` | 9 cas du tableau de l'énoncé vérifiés : HS 28/14/4 et BS 14/7/2, jour même et arrivée dépassée = 100 % | `annulerReservation()` encore vide (enregistrement annulation, pénalité en ariary, remboursement) ; `vendor/` absent : `composer install` requis pour lancer le site |

## Relectures croisées

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `a03d158` | `getDisponibilite()` : paramètres passés à `prepare()` au lieu de `execute()` ; corrigé côté binôme puis intégré à la fusion (`eeefa03`, repris dans `12704e2`) | `12704e2` |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `f6fe5e1` |
| 2 | `niveau-2` | `acd640d`|
| 3 | `niveau-3` | `5a9a8aa`|
