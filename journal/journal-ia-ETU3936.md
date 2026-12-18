# Journal d'usage de l'IA individuel

**Nom et prénom :** RAKOTOMALALA Mamy Aiky
**Numéro étudiant :** ETU3936
**Binôme avec :** ANDRIAMONTA Toavina (ETU4235)

## Journal

Les lignes 1 à 5 sont reconstituées à partir des commits et du code livré (aucun compte rendu d'échange n'avait été conservé) ; la ligne 6 correspond à la session de rédaction des journaux.

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 18/12 ~13h25 | OpenCode (modèle non précisé) | Comment compter en SQL les réservations ayant au moins une nuit commune avec une période, avec des paramètres liés ? | Modifiée | Premier jet avec `prepare($stm, [...])` et sans les fermetures ; réécrit avec `execute([...])` puis `UNION ALL` | Relecture de la requête et 5 cas R2 rejoués après correction | `a03d158` |
| 2 | 18/12 14h30 | OpenCode (modèle non précisé) | Pourquoi `getDisponibilite()` renvoie l'inverse de ce que j'attends et comment inclure la table `fermeture` ? | Modifiée | `JOIN` remplacé par `UNION ALL`, six paramètres liés, retour `true` seulement si `COUNT(*) === 0` | 5 cas vérifiés : Ylang 14 → 16 et 13 → 15 janvier occupés, 16 → 18 libre ; Vanille 2 → 4 mars occupé, 27 février → 1er mars libre | `eeefa03` |
| 3 | 18/12 ~15h15 | OpenCode (modèle non précisé) | Comment éviter un getter par colonne et partager une seule connexion PDO entre les modèles et Flight ? | Gardée, puis modifiée | Classe `Table` (`getById`, `getAll`, `getAttribut`, `getAllBy`) + `Modeles::enregistrer()` ; namespace corrigé en `Bungalows\model\interface`, `Fermeture::class` retiré | `php -l` OK ; page d'accueil affichée avec bungalows et réservations | `f49d895`, puis `ca08164` |
| 4 | 18/12 ~15h25 | OpenCode (modèle non précisé) | Comment refactorer `Reservation` pour hériter de `Table` et regrouper les refus dans `accepterReservation()` ? | Modifiée | Refonte `extends Table`, liste des colonnes déclarée, exceptions attrapées ; test de disponibilité corrigé ensuite par le binôme | `php -l` OK ; messages « Capacité maximale dépassée » et « Séjour trop long » obtenus ; relecture croisée aboutie en `12704e2` | `2a71f59` |
| 5 | 18/12 ~16h15 | OpenCode (modèle non précisé) | Comment appliquer la remise de longue durée R8 dans `calculDevisAvecRemise()` ? | Modifiée | Ajout des coefficients 10 % / 15 % et du total arrondi ; seuils `> 7` et `> 15` repérés comme faux (`>= 7` et `>= 14` à mettre) | Essai manuel : 7 nuits → 0 % obtenu au lieu de 10 %, 14 nuits → 10 % au lieu de 15 % | `41a6c59` |
| 6 | 18/12 ~16h35 | OpenCode (session actuelle) | Compléter les deux journaux à partir de l'historique Git et du code réel | Gardée | Hashes pris dans `git log`, tâches décrites d'après `git show`, essais rejoués en PHP | Cohérence des 7 hashes vérifiée ; 5 cas de disponibilité rejoués ; `php -l` OK sur 8 fichiers | *à compléter après validation des journaux* |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : elle avait passé les paramètres de la requête à `prepare()` au lieu de `execute()` dans `getDisponibilite()` ; repéré à la relecture de la PDO et corrigé en `eeefa03`.
2. Une chose comprise grâce à elle : la condition de chevauchement `arrivee < :depart AND depart > :arrivee`, avec un `UNION ALL` pour traiter les fermetures comme des réservations (R2).
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : R2 — une seule nuit commune suffit, mais un départ le jour J et une arrivée le jour J ne chevauchent pas.
4. Autre point à corriger sans elle : R8, les seuils sont 7 et 14 nuits **inclus** (`>=`), pas `>` (`41a6c59`).

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.

À confirmer en séance : relire chaque fonction avant de répondre, notamment les seuils R8 et les contrôles R1/R3 signalés dans le journal de bord.
