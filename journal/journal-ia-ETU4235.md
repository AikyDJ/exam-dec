# Journal d'usage de l'IA individuel

**Nom et prénom :** ANDRIAMONTA Toavina
**Numéro étudiant :** ETU4235
**Binôme avec :** RAKOTOMALALA Mamy Aiky (ETU3936)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 18/12 ~13h40 | OpenCode / OpenAI | Comment obtenir la date actuelle en PHP ? | Gardée | Aucune | Relecture : `dateIsValid()` utilise bien `new DateTime()` | `f6fe5e1` |
| 2 | 18/12 ~13h45 | OpenCode / OpenAI | Faut-il créer une classe pour chaque table de la base de données ? | Gardée | Aucune | Relecture : réponse « non, pas obligatoire » ; classes `Bungalow` et `Reservation` écrites à la main | `f6fe5e1` |
| 3 | 18/12 15h27 | Mistral Vibe / Mistral AI | Résoudre les conflits de fusion de `Reservation.php` et `Dates.php` en gardant les fonctions complètes, mes fonctions et mes commentaires | Gardée | Relecture de la résolution ligne par ligne | Correction du test de disponibilité inversé (`!getDisponibilite`) ; `php -l` OK sur les deux fichiers ; aucun marqueur de conflit restant | `12704e2` |
| 4 | 18/12 15h45 | Mistral Vibe / Mistral AI | Remplir le journal de bord (lignes 2 à 4, relecture croisée) à partir des commits réels | Gardée | Vérification des hashes et des descriptions avec `git log` et `git show` | Hashes recopiés depuis `git log --oneline`, tâches décrites d'après les diffs réels | `12704e2` |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : aucune réponse fausse relevée ; en revanche l'IA a repéré dans mon code un test de disponibilité inversé (`getDisponibilite` retourne `true` quand c'est libre) — repéré en relisant la logique de `accepterReservation()`.
2. Une chose comprise grâce à elle : en PHP, la date courante s'obtient avec `new DateTime()` ou la fonction `date()`.
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : R3 (capacité) — à confirmer en séance, l'arrondi supérieur des enfants restant à corriger dans `capaciteIsValid()`.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
