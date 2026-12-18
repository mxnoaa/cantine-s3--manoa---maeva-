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
| 2026-12-21 14:38 | T1 : route POST /reserver (lecture du formulaire, enregistrement avec montant 0, message de resultat) | 32d67d0        | Test manuel : reservation valide enregistree, montant 0 Ar affiche | not tested yet                                                                       |
|                  |                                                                                                       |                |                                                                    |                                                                                      |


## Difficultés rencontrées

- **Date du jour.** J'avais écrit `date('Y-m-d')` et mes cas du 2 mars donnaient des résultats faux le jour de la séance. Cause : l'horloge du serveur n'est pas la date des jeux d'essai. Solution : lire `date_jour` dans le formulaire.
- **Date inexistante.** `DateTime::createFromFormat` accepte `2026-02-30` et la transforme en 2 mars. Solution : reformater la date obtenue et la comparer au texte saisi.
- **Annulation d'une réservation commencée.** J'avais oublié le cas d'un écart négatif. Le cas N2-17 de Miora l'a révélé.

## Apprentissages

Un jeu d'essai de limite (le 30 février, l'écart négatif) trouve des erreurs qu'un cas « normal » ne montre jamais. J'ai aussi compris pourquoi on garde la ligne annulée : le montant d'origine et la date d'annulation restent disponibles.
