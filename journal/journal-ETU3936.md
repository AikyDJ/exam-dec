# Journal de bord individuel

**Nom et prénom :** RAKOTOMALALA Mamy Aiky
**Numéro étudiant :** ETU3936
**Binôme avec :** ANDRIAMONTA Toavina (ETU4235)

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 13h29 | 1 | `Dates::getDisponibilite()` (R2) : requête SQL qui compte les nuits en conflit avec les réservations `CONFIRMEE`, avec paramètres liés | `a03d158` | Non exécutable sur ce commit : les paramètres étaient passés à `prepare()` et les fermetures étaient ignorées | Première version, reprise et corrigée en `eeefa03` |
| 2 | 18/12 14h21 | 1 | Page de test `GET /test-valide` pour visualiser la disponibilité, et création du journal | `d949185` | Ylang 10 → 14 janvier 2027 : conflit détecté mais la page affichait « Disponible » (retour inversé) | Test témoin, supplanté par `eeefa03` |
| 3 | 18/12 14h32 | 1 | Correction de `getDisponibilite()` (R2) : `execute()` avec six paramètres, `UNION ALL` réservations/fermetures, `true` seulement si aucun conflit | `eeefa03` | 5 cas rejoués sur les données de démo : Ylang 14 → 16 et 13 → 15 janvier occupés, 16 → 18 janvier libre ; Vanille 2 → 4 mars (fermeture) occupé, 27 février → 1er mars libre | `arrivee < :depart` et `depart > :arrivee` : un départ le jour d'une arrivée n'est pas un chevauchement |
| 4 | 18/12 15h18 | 1 | Accès générique aux tables : classe abstraite `Table` (`getById`, `getAll`, `getAttribut`, `getAllBy`) et enregistrement des modèles dans Flight ; `page()` utilise `Flight::get('db')` | `f49d895` | `php -l` OK ; page d'accueil toujours affichée avec les bungalows et les réservations | Une seule connexion PDO partagée ; namespace corrigé en `ca08164` |
| 5 | 18/12 15h27 | 1 | Refonte de `Reservation` comme `Table` et implémentation de `accepterReservation()` : contrôles R3/R4 + disponibilité R2, refus sous forme de messages | `2a71f59` | `php -l` OK ; messages « Capacité maximale dépassée » et « Séjour trop long » produits par les exceptions | Test de disponibilité laissé inversé (`getDisponibilite()` sans `!`) ; corrigé par le binôme en `12704e2` |
| 6 | 18/12 16h02 | 2 | Correction des namespaces `Bungalows\model\interface`, enregistrement de `Devis` dans Flight avec le PDO partagé, mise à jour de l'en-tête de `NOTES.md` | `ca08164` | `php -l` OK sur `Modeles.php`, `Table.php` et `public/index.php` ; `GET /` charge sans erreur | Retrait de `Fermeture::class` (classe inexistante) dans `Flight::register()` |
| 7 | 18/12 16h21 | 2 | `Devis::calculDevisAvecRemise()` : remise de longue durée R8 (10 % / 15 %) et calcul du total après remise | `41a6c59` | Essai manuel : 7 nuits → 0 % obtenu au lieu de 10 % ; 14 nuits → 10 % au lieu de 15 % | Seuils `> 7` et `> 15` à remplacer par `>= 7` et `>= 14` ; R9 à R12 seulement commentés (commentaires ajoutés après le commit, non encore validés) |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `f6fe5e1` | Dans `accepterReservation()`, le test d'indisponibilité appelle `getDisponibilite()` sans négation ; `dateIsValid()` refuse une date future au lieu de l'accepter (R1) et `capaciteIsValid()` n'arrondit pas `enfants / 2` à l'entier supérieur (R3) | `eeefa03` (mon correctif du retour de `getDisponibilite`) ; `12704e2` (binôme : `!getDisponibilite`). R1 et R3 signalés, non encore corrigés |
| 2 | `acd640d` | `calculDevisAvecRemise()` était encore un `TODO` : absence de R8, et les bornes doivent être inclusives (7 et 14 nuits) | `41a6c59` (ajout de R8, seuils encore à corriger ; R9–R12 en attente) |
| 3 | — | Niveau 3 non entamé : ni route `POST /reserver`, ni route `POST /annuler/@id`, ni transaction `BEGIN IMMEDIATE` | — |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `eeefa03` (à poser) |
| 2 | `niveau-2` | `41a6c59` (à poser) |
| 3 | `niveau-3` | — (niveau non terminé) |

Aucune étiquette n'existe encore dans le dépôt (`git tag` vide) : les hashes ci-dessus sont ceux des commits de fin de niveau à taguer, puis à pousser avec `git push --tags`.
