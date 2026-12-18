# Journal de travail : ETU1042

> **Exemple fictif**, rempli pour montrer le niveau attendu. Les noms, les numéros et les hash sont inventés.

- **Nom et prénom** : RASOAMANANA Toky Lovatiana Manoa
- **Numéro d'étudiant** : ETU5106
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/tahina-r/cantine-s3-rakotoarisoa-andrianaivo
- **Binôme** : RAZAFINANJA Maeva Iarantsoa (ETU4711)

## Journal des tâches

| Date             | Tâche                                                                                                 | Hash du commit | Jeux d'essai vérifiés (numéros)                                    | Relecture croisée (qui a relu, remarque)                                             |
| ---------------- | ----------------------------------------------------------------------------------------------------- | -------------- | ------------------------------------------------------------------ | ------------------------------------------------------------------------------------ |
| 2026-12-21 13:40 | Dépôt public créé, premier commit « Projet de départ »                                                |                | Page d'accueil affichée                                            | Maeva a cloné le dépôt et lancé la page : elle voit la même liste de 10 réservations |
| 2026-12-21 13:50 | Reponse aux questions du niveau 1                                                                     | 32d67d0        |                                                                    |                                                                                      |
| 2026-12-21 14:38 | T1 : route POST /reserver (lecture du formulaire, enregistrement avec montant 0, message de resultat) | 32d67d0        | Test manuel : reservation valide enregistree, montant 0 Ar affiche | Maeva a teste                                                                        |
| 2026-12-21 14:56 | T2 : validation R1 et R2 (`Dates.php`, `Validation.php`, branchement dans la route)                   | 15ff260        | 1 a 14                                                             | Maeva a teste                                                                        |
| 2026-12-21 15:15 | T6 : route POST /annuler/@id et regle R8 (`Annulation.php`)                                           | 75bb124        | 10-11-13-18-19                                                     | Maeva a teste                                                                        |
| 2026-12-21 15:51 | T7 : Réponses aux questions.                                                                          | 75bb124<br>    |                                                                    |                                                                                      |
|                  |                                                                                                       |                |                                                                    |                                                                                      |


## Difficultés rencontrées

1. Quand je lancais `composer start`, la page mettait beaucoup de temps a charger.  
2. Le cas N1-07 (couverts « 12,5 ») etait accepte au lieu d'etre refuse.
3. Pour le numero 99 (N2-19), le code plantait au lieu d'afficher un refus.  

## Apprentissages


