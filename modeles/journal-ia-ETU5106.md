# Journal IA : ETU5106

> **Exemple fictif.** Chaque usage est déclaré, vérifié, et la décision est justifiée.

- **Nom et prénom** : RASOAMANANA Toky Lovatiana Manoa
- **Numéro d'étudiant** : ETU5106

## Usages de l'IA

| N°  | Date             | Outil  | Demande (résumé)                                                                                | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite                                                                                                                       | Hash du commit |
| --- | ---------------- | ------ | ----------------------------------------------------------------------------------------------- | ------------------------------------------------ | ---------------------------------------------------------------------------------------------------------------------------------------- | -------------- |
| 1   | 2026-12-21 14:45 | Claude | verifier le nom, les couverts, le menu (R1) puis les dates (R2), et le brancher dans la route.` | rejetee                                          | Cas N1-01 a N1-14 testes a la main sur le site, avec `php bin/init-db.php` avant les cas acceptes                                        | 15ff260        |
| 2   | 2026-12-21 15:10 | Claude | Code index.php                                                                                  | Gardee                                           | J'ai teste a la main les cas N2-10 a N2-18, en relancant `php bin/init-db.php` avant chacun, car une reservation ne s'annule qu'une fois | 75bb124        |



## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : la validation de date (n° 2). Le cas limite N1-11 a montré qu'elle acceptait une date inexistante. Sans ce jeu d'essai, je ne l'aurais pas vu.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : les paliers de R8. Pour 3 jours, le remboursement est de 50 % ; pour 2 jours, de 0 %. La borne est `>= 3`.
