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

## Relectures croisées

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `a03d158` | `getDisponibilite()` : paramètres passés à `prepare()` au lieu de `execute()` ; corrigé côté binôme puis intégré à la fusion (`eeefa03`, repris dans `12704e2`) | `12704e2` |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` ||
| 2 | `niveau-2` | |
| 3 | `niveau-3` | |
