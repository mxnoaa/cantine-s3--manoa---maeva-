# Journal IA : ETU004711

- **Nom et prénom** : Razafinanja Maeva
- **Numéro d'étudiant** : ETU004711

## Usages de l'IA

| N°  | Date       | Outil   | Demande (résumé)                                                                                                                                                    | Réponse : gardée, modifiée ou rejetée (pourquoi)                                                                                                                                                                                            | Vérification faite                                                                                   | Hash du commit                 |
| --- | ---------- | ------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------- | ------------------------------ |
| 1   | 2026-12-18 | ChatGPT | Aide à structurer l'implémentation de R3 et R4 en PHP : délai minimum de deux jours, calcul des couverts réservés et contrôle de disponibilité sur toute la période | **Adaptée.** La première proposition utilisait des objets de date ; elle a été corrigée pour analyser les dates transmises en paramètres et ne pas récupérer la date système. Le code doit rester conforme aux règles communes de l'énoncé. | Exécution de 7 essais rapportés dans le terminal : deux cas R3 et cinq cas R4, tous affichés `[OK]`. | À compléter après le commit T3 |
| 2   | 2026-12-18 | ChatGPT | Aide à comprendre et appliquer la procédure Git imposée dans `AIDE-GIT.md`                                                                                          | **Gardée.** Application de la séquence demandée : `git pull`, modification et test, `git status`, `git add .`, `git commit`, puis `git push`.                                                                                               | Procédure relue avec les consignes du fichier `AIDE-GIT.md`.                                         | —                              |

## Bilan personnel

- Une précaution retenue : ne pas utiliser `date()` ou `time()` pour déterminer la date du jour ; la date doit provenir du formulaire.
- Une partie du code à savoir expliquer : R4 parcourt chaque jour de la période, calcule les couverts des réservations confirmées qui couvrent ce jour, puis vérifie que l'ajout de la nouvelle réservation ne dépasse pas 120.
- Les résultats des essais doivent être rejoués et vérifiés avec le binôme avant de considérer T3 comme définitivement validée.
