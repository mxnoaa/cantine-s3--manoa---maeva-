# Journal de travail : ETU004711

- **Nom et prenom** : Razafinanja Maeva
    
- **Numero d'etudiant** : ETU004711
    
- **Role dans le binome** : B
    
- **Depot** : A completer avec l'URL du depot GitHub du binome
    
- **Binome** : A completer avec le nom et le numero etudiant de l'etudiant A
    

## Journal des taches

|Date|Tache|Hash du commit|Jeux d'essai verifies|Relecture croisee|
|---|---|---|---|---|
|2026-12-18|Mise en route : clonage du depot et verification du lancement du site|—|Page d'accueil affichee|—|
|2026-12-18|T3 : implementation de R3 (delai minimum de 2 jours) et R4 (disponibilite de 120 couverts par jour) dans `src/ControleDisponibilite.php`|A completer apres le commit T3|7 essais executes : R3 debut a J+2 accepte ; debut a J+1 refuse ; R4 capacite exactement a 120 acceptee ; depassement a 121 refuse ; reservations annulees ignorees ; periode de plusieurs jours verifiee ; depassement sur un jour detecte|Relecture croisee a effectuer avec l'etudiant A|
|2026-12-18|T5 : implementation du calcul du montant de reservation dans `src/CalculMontant.php` et integration dans `public/index.php`|A completer apres le commit T5|Calcul teste et reservation enregistree avec succes dans la base|A effectuer avec l'etudiant A|

## Difficultes rencontrees

- La premiere proposition de code de T3 devait etre adaptee a la regle commune sur les dates : la date du jour doit etre fournie par le formulaire.
    
- Les tests de R4 doivent tenir compte des reservations confirmees uniquement.
    
- Pendant T5, une erreur HTTP 500 est apparue lors de l'enregistrement d'une reservation. Le fichier `src/CalculMontant.php` manquant a ete ajoute, puis le test a fonctionne.
    

## Apprentissages

- Pour R3, comparer la date de debut a la date du jour fournie par le formulaire.
    
- Pour R4, verifier les couverts deja reserves pour chaque jour de la periode.
    
- Pour T5, calculer le montant selon le nombre de couverts, la duree, le menu et les regles de majoration et de reduction.
    
- Utiliser une classe separee pour organiser le calcul du montant.
    

## Etat d'avancement

- T3 : termine
    
- T5 : termine
    
- T6 : a faire