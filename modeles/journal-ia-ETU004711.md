# Journal IA : ETU004711

- **Nom et prenom** : Razafinanja Maeva
    
- **Numero d'etudiant** : ETU004711
    

## Usages de l'IA

|N°|Date|Outil|Demande (resume)|Reponse : gardee, modifiee ou rejetee|Verification faite|Hash du commit|
|---|---|---|---|---|---|---|
|1|2026-12-18|ChatGPT|Aide a structurer l'implementation de R3 et R4 en PHP : delai minimum de deux jours, calcul des couverts reserves et controle de disponibilite sur toute la periode|Adaptee pour respecter les regles communes sur les dates|7 essais executes : deux cas R3 et cinq cas R4, tous affiches OK|A completer apres le commit T3|
|2|2026-12-18|ChatGPT|Aide a comprendre et appliquer la procedure Git imposee dans `AIDE-GIT.md`|Gardee. Application de la sequence Git demandee|Procedure relue avec les consignes de `AIDE-GIT.md`|—|
|3|2026-12-18|ChatGPT|Aide a implementer le calcul du montant de reservation pour T5 avec une classe `CalculMontant`|Gardee apres adaptation au projet|Verification dans le navigateur : le calcul fonctionne et la reservation est enregistree|A completer apres le commit T5|
|4|2026-12-18|ChatGPT|Aide au diagnostic de l'erreur HTTP 500 lors de l'enregistrement d'une reservation|Gardee. Ajout du fichier `src/CalculMontant.php` manquant|Verification PHP et nouvel essai de reservation : fonctionnement confirme|A completer apres le commit T5|

## Bilan personnel

- Une precaution retenue : ne pas utiliser `date()` ou `time()` pour determiner la date du jour ; elle doit provenir du formulaire.
    
- Pour R4, le programme verifie les reservations confirmees pour chaque jour de la periode.
    
- Pour T5, la classe `CalculMontant` centralise le calcul du montant de reservation.
    
- Une erreur HTTP 500 peut provenir d'une classe manquante ou d'un probleme de chargement du fichier.
    
- Il faut tester le fonctionnement dans le navigateur apres chaque modification.