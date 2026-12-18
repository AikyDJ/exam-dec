# Notes du binôme

**Binôme :** May Aiky RAKOTOMALALA  et Toavina ANDRIAMONTA
**Groupe / classe :** P18

## Répartition du travail

| Niveau | Personne A | Personne B |
| ------ | ---------- | ---------- |
| 1      | R1, R3, R4 (Toavina : validation de la demande, `f6fe5e1`) | R2 (Aiky : disponibilité, requête SQL de conflits, `a03d158`) |
| 2      | R5 à R7 (Toavina : saisons, week-end, séjour minimal, `5c09c6c`, `acd640d`) | R8 à R12 (Aiky : remises, taxe, acompte, `41a6c59`, `ec34f3e`) |
| 3      | R13, R14 (Toavina : pénalité d'annulation, `5a9a8aa`, `3b3aef7`) | R9, R15 (Aiky : fidélité, réservation sûre en transaction) |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

- `src/Base.php` : connexion SQLite (`data/bungalows.sqlite`, créée avec `schema.sql` + `seed.sql` au premier appel) et base en mémoire pour les tests.
- `src/Dates.php` : outils de dates fournis (lire une date stricte `AAAA-MM-JJ`, écart en jours, ajouter, liste des nuits) + `getDisponibilite()` : une seule requête SQL qui compte les conflits (réservations `CONFIRMEE` + fermetures, mêmes bornes strictes), paramètres liés, sans boucle PHP.
- `src/model/interface/Table.php` : classe générique de modèle (table, colonnes, requêtes préparées) dont héritent les modèles.
- `src/model/interface/Modeles.php` : enregistre la connexion et les modèles dans le conteneur Flight au démarrage.
- `src/model/Bungalow.php` : accès à la table `bungalow` : nom, capacité et prix de base par id ou par nom.
- `src/model/Reservation.php` : contrôles R1 (dates valides, arrivée non passée, départ strictement après), R3 (capacité `adultes + enfants/2` arrondi supérieur), R4 (30 nuits max, au moins un adulte) ; tarification R5 (`getSaisonTarif` : 1,5 / 1,2 / 1,0), R6 (`getWeekEndTarif` : vendredi et samedi × 1,2, multiplié avec la saison), prix d'une nuit arrondi à l'ariary le plus proche (0,5 vers le haut), R7 (`gettarifSejourMin` : 5 nuits Noël, 3 nuits haute saison, sinon 1).
- `src/services/Devis.php` : service de la route `POST /devis` : contrôle du séjour minimal R7 puis calcul nuit par nuit (sous-total + détail).
- `src/services/Annuler.php` : pénalité d'annulation R13/R14 (`getPenaliteAnnulation`) : pourcentage selon les jours avant l'arrivée, seuils doublés si la nuit d'arrivée est en haute saison (seule la nuit d'arrivée compte).

## Cas limites repérés (au moins 5)

| N°  | Exigence | Cas limite | Décision prise | Comment vérifié |
| --- | -------- | ---------- | -------------- | --------------- |
| 1   | R1 | Le 30 février 2027 n'existe pas (saisi par `curl`, le champ `date` ne le permet pas) | `Dates::lire()` rejette tout texte qui n'est pas une vraie date `AAAA-MM-JJ` ; seul le refus « date invalide » s'affiche | Jeu d'essai Vanille 30/02/2027 → 04/03/2027 : refus date invalide |
| 2   | R2 | Départ le jour J et arrivée le jour J ne se chevauchent pas | Comparaisons strictes dans la requête de conflits : `arrivee < :depart AND depart > :arrivee` (jamais `<=` ni `>=`) | Ylang 16 → 18 janvier accepté alors que Rasoa part le 16 ; Vanille 27/02 → 01/03 accepté (fermeture du 1er mars) et 8 → 10 mars accepté (réouverture le 8) |
| 3   | R3 | Deux enfants occupent une place : 2 + 4 enfants dans Vanille (4 places) doit passer, 2 + 5 doit être refusé | Capacité comparée en entier : `adultes + intdiv(enfants + 1, 2)` (arrondi supérieur), jamais de flottant | Jeux d'essai Vanille 2/1 accepté, 2/4 accepté, 2/5 refusé |
| 4   | R6 | Majoration week-end × haute saison cumulées : vendredi 16 juillet 2027 sur Vanille | La majoration se multiplie : `180 000 × 1,5 × 1,2 / 1 = 324 000`, arrondi à l'ariary le plus proche (0,5 vers le haut), calcul en entiers (`intdiv`) | Jeu d'essai : nuit du 16/07/2027 = 324 000 Ar ; jeudi 04/02 = 180 000 ; vendredi 05/02 = 216 000 |
| 5   | R7 | Nuit du 24 décembre au 1er janvier : séjour minimal 5, même si le séjour contient aussi de la haute saison | L'exigence la plus forte s'applique : Noël (5) avant haute saison (3) avant 1 | 24 → 27 décembre 2027 refusé ; 20 → 23 décembre 2027 accepté ; 14 → 16 juillet 2027 refusé (3 nuits, la nuit du 15 est haute saison) |
| 6   | R9 | Fidélité et haute saison : un client à 5 séjours terminés réserve avec une nuit en haute saison | La remise de fidélité n'est pas du tout applicable (pas « écartée », elle n'existe pas) | Exemple E : Vanille 13 → 18 juillet 2027, `faly@exemple.mg`, remise aucune |
| 7   | R11 | Taxe de séjour plafonnée à 7 nuits même pour un séjour de 14 nuits | `2 000 × 2 adultes × min(nuits, 7)` ; jamais remisée, payée sur place | Exemple F : 14 nuits, 2 adultes → 28 000 Ar (et non 56 000) |
| 8   | R12 | Arrivée dans moins de 7 jours : l'acompte devient le net entier | Acompte = `min(net, arrondi au millier supérieur de 30 % du net)` ; si arrivée < 7 jours, acompte = net | Exemple G (date du jour 2027-02-26, arrivée le 01/03) : acompte 2 340 000 = net entier |
| 9   | R14 | Seuls les seuils de jours doublent en haute saison, pas les pourcentages ; seule la nuit d'arrivée compte (pas « au moins une nuit ») | `getSaisonTarif(nuit d'arrivée)` décide des seuils ; le tableau des paliers est écrit une seule fois, avec seuils × 2 si coefficient 1,5 | Essais annulation : arrivée 10/08/2027, annulée 13/07 (28 j) = 0 %, 28/07 (13 j) = 70 %, 07/08 (3 j) = 100 % |
| 10  | R2 | Une réservation annulée ne doit plus bloquer le bungalow | Annulation logique (`statut = ANNULEE`) ; la requête de disponibilité ne compte que `statut = 'CONFIRMEE'` | Après annulation, recréer la même réservation : accepté |

## Table de décision de l'annulation

Pénalité en pourcentage du **net** ; jours = nombre de jours entre la date d'annulation et l'arrivée. Entre deux paliers, on prend le palier du dessous (le seuil « 14 ou plus » signifie 14 jours ou plus avant l'arrivée). R14 : en haute saison, les **seuils de jours sont doublés**, les pourcentages ne changent pas.

| Jours avant l'arrivée | Hors haute saison | Haute saison |
| --------------------- | ----------------- | ------------ |
| 14 ou plus (28 ou plus en haute saison) | 0 % | 0 % |
| 7 à 13 (14 à 27) | 30 % | 30 % |
| 2 à 6 (4 à 13) | 70 % | 70 % |
| 0 ou 1 (0 à 3), ou arrivée dépassée | 100 % | 100 % |

Calculs : pénalité = `net × % / 100` arrondie à l'ariary le plus proche (0,5 vers le haut) ; `remboursement = max(0, versé − pénalité)` ; `reste dû = max(0, pénalité − versé)`.

## Réponses aux questions

1. Deux séjours se chevauchent si et seulement si `arrivee1 < depart2` et `depart1 > arrivee2` (comparaisons strictes).
2. Parce qu'en hôtel réel le client précédent libère le bungalow le matin et le suivant n'occupe que la nuit suivante.
3. Non cumulable : la fidélité existe mais perd contre la plus forte (exemple C) ; non applicable : la haute saison l'interdit avant même de la calculer (exemple E).
4. La taxe est plafonnée aux 7 premières nuits : 2 adultes × 2 000 Ar × 7 = 28 000 Ar.
5. Parce que seule la nuit d'arrivée compte pour R14 : le 14 juillet est en saison moyenne (seuils normaux → 30 %), le 15 en haute saison (seuils doublés → 70 %).
6. `DELETE` perdrait l'historique des séjours (fidélité R9) et la trace comptable de l'annulation (pénalité, remboursement, reste dû, date).
7. Ne sais pas

## Bogue le plus instructif

- **Symptôme :** toute demande de réservation avec une date d'arrivée **future** était refusée, alors que ce sont exactement les demandes normales ; une arrivée dans le passé, en revanche, passait.
- **Contexte :** contrôle R1 « l'arrivée n'est pas dans le passé », méthode `Reservation::dateIsValid()` (`src/model/Reservation.php`).
- **Cause :** comparaison inversée — le code renvoyait `false` quand la date d'arrivée était postérieure à la date du jour (`if ($aujourdhui < $arrivee) return false;`), c'est-à-dire qu'il refusait le cas valide.
- **Correction :** inverser la comparaison : refuser (renvoyer `false`) si l'arrivée est **strictement avant** la date du jour, accepter le jour même.
- **Leçon :** le nom d'une méthode (`isValid`) ne garantit pas le sens de son booléen — la relecture croisée du binôme (journal n° 1 et 4) et un jeu d'essai avec la « date du jour (simulation) » ont suffi à le repérer ; tout test de date doit essayer les deux côtés de la borne.
