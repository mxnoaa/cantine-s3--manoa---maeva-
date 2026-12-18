# Journal de travail : ETU004711

- **Nom et prénom** : Razafinanja Maeva
- **Numéro d'étudiant** : ETU004711
- **Rôle dans le binôme** : B
- **Dépôt** : À compléter avec l'URL du dépôt GitHub du binôme
- **Binôme** : À compléter avec le nom et le numéro étudiant de l'étudiant A

## Journal des tâches

| Date       | Tâche                                                                                                                                    | Hash du commit | Jeux d'essai vérifiés (numéros)                                                                                                                                                                                                             | Relecture croisée (qui a relu, remarque)        |
| ---------- | ---------------------------------------------------------------------------------------------------------------------------------------- | -------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------- |
| 2026-12-18 | Mise en route : clonage du dépôt et vérification du lancement du site                                                                    | —              | Page d'accueil affichée                                                                                                                                                                                                                     | —                                               |
| 2026-12-18 | T3 : implémentation de R3 (délai minimum de 2 jours) et R4 (disponibilité de 120 couverts par jour) dans `src/ControleDisponibilite.php` | 32d67d0        | 7 essais exécutés : R3 début à J+2 accepté ; début à J+1 refusé ; R4 capacité exactement à 120 acceptée ; dépassement à 121 refusé ; réservations annulées ignorées ; période de plusieurs jours vérifiée ; dépassement sur un jour détecté | Relecture croisée à effectuer avec l'étudiant A |

## Difficultés rencontrées

- La première proposition de code devait être adaptée à la règle commune sur les dates : la date du jour doit être fournie par le formulaire, et non obtenue avec `date()` ou `time()`.
- Les tests de R4 doivent tenir compte des réservations confirmées uniquement et vérifier chaque jour de la période.

## Apprentissages

- Pour R3, comparer la date de début à la date du jour fournie par le formulaire et vérifier un écart d'au moins deux jours.
- Pour R4, calculer les couverts déjà réservés pour chaque jour de la période, ne compter que les réservations confirmées et refuser si le total dépasse 120.
- Les tests doivent couvrir les limites (120 accepté, 121 refusé) ainsi que les périodes de plusieurs jours.

