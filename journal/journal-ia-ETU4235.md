# Journal d'usage de l'IA individuel

**Nom et prénom :** ANDRIAMONTA Toavina
**Numéro étudiant :** ETU4235
**Binôme avec :** RAKOTOMALALA Mamy Aiky (ETU3936)

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 18/12 ~13h40 | OpenCode / OpenAI | Comment obtenir la date actuelle en PHP ? | Gardée | Aucune | Relecture : `dateIsValid()` utilise bien `new DateTime()` | `f6fe5e1` |
| 2 | 18/12 ~13h45 | OpenCode / OpenAI | Faut-il créer une classe pour chaque table de la base de données ? | Gardée | Aucune | Relecture : réponse « non, pas obligatoire » ; classes `Bungalow` et `Reservation` écrites à la main | `f6fe5e1` |
| 3 | 18/12 15h27 | Mistral Vibe / Mistral AI | Résoudre les conflits de fusion de `Reservation.php` et `Dates.php` en gardant les fonctions complètes, mes fonctions et mes commentaires | Gardée | Relecture de la résolution ligne par ligne | Correction du test de disponibilité inversé (`!getDisponibilite`) ; `php -l` OK sur les deux fichiers ; aucun marqueur de conflit restant | `12704e2` |
| 4 | 18/12 15h45 | Mistral Vibe / Mistral AI | Remplir le journal de bord (lignes 2 à 4, relecture croisée) à partir des commits réels | Gardée | Vérification des hashes et des descriptions avec `git log` et `git show` | Hashes recopiés depuis `git log --oneline`, tâches décrites d'après les diffs réels | `12704e2` |
| 5 | 18/12 16h20 | Mistral Vibe / Mistral AI | Corriger les fonctions `gettarifSejourMin`pour les rendre utilisables dans `Devis::calculDevisBase()` | Gardée | Relecture du calcul contre l'énoncé (R5 : bornes saisons ; R6 : vendredi/samedi ; R7 : 5/3/1 nuits) | Essai réel sur les données de démo : 6 cas vérifiés (nuit haute×week-end = 180 000 Ar, séjours min 5/3/1) ; `php -l` OK | `acd640d` |
| 6 | 18/12 16h25 | Mistral Vibe / Mistral AI | Faire marcher `Annuler::getPenaliteAnnulation()` : mauvais appels (`$this->getSaisonTarif`, `$this->db`) remplacés par l'usage de la classe `Reservation` existante, sans toucher à `annulerReservation()` | Gardée | Relecture des seuils contre le tableau de l'énoncé (R13-R14) | 9 cas vérifiés en CLI : HS 28/14/4, BS 14/7/2, jour même et arrivée dépassée = 100 % ; `php -l` OK | `3b3aef7` |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : elle a tendance à vouloir ajouter des classes supplémentaires au lieu de compléter celles qui existent — repéré en relisant la structure du projet (`src/model`, `src/services`) et en exigeant de réutiliser `Reservation` plutôt que d'en créer une nouvelle.
2. Une chose comprise grâce à elle : en PHP, la date courante s'obtient avec `new DateTime()` ou la fonction `date()`.
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : R3 (capacité) — à confirmer en séance, l'arrondi supérieur des enfants restant à corriger dans `capaciteIsValid()`.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
