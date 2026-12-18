# NOTES du binôme

## Le binôme

|            | Nom et prénom                     | Numéro d'étudiant | Identifiant GitHub ou GitLab |
| ---------- | --------------------------------- | ----------------- | ---------------------------- |
| Étudiant A | RASOAMANANA Toky  Lovatiana Manoa | ETU5106           | mxnoaa                       |
| Étudiant B | RAZAFINANJA Maeva Iarantsoa       | ETU4711           | maevarazafinanja             |

Adresse du dépôt public : https://github.com/mxnoaa/cantine-s3--manoa---maeva-

---

## Aide-mémoire

### Flight : lire un formulaire et réafficher la page

```php
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';              // '' si le champ est absent

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    // $id vient de l'adresse : /annuler/6 donne '6'
});
```

### PDO : requête préparée

```php
$pdo = Database::connexion();

$stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
$stmt->execute([':code' => $menu]);
$prix = $stmt->fetchColumn();        // false si aucune ligne

$stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
$stmt->execute([':id' => $id]);
$ligne = $stmt->fetch();             // tableau, ou false si aucune ligne
```

- `INSERT` et `UPDATE` : même principe, avec `execute([...])`. `$pdo->lastInsertId()` donne le numéro créé.
- `SUM(colonne)` additionne, `COALESCE(SUM(colonne), 0)` donne 0 quand il n'y a aucune ligne.
- Les dates `AAAA-MM-JJ` se comparent comme du texte : `'2026-03-10' <= '2026-03-12'` est vrai, en PHP comme en SQL.

### Dates en PHP

```php
// Écart en jours entre deux dates (négatif si la seconde est avant la première)
$a = new DateTime('2026-03-02');
$b = new DateTime('2026-03-10');
$ecart = (int) $a->diff($b)->format('%r%a');      // 8

// Vérifier qu'une date existe vraiment
$d = DateTime::createFromFormat('!Y-m-d', $texte);
$valide = $d !== false && $d->format('Y-m-d') === $texte;   // 2026-02-30 : faux

// Passer au jour suivant
$jour = new DateTime('2026-03-10');
$jour->modify('+1 day');                           // 2026-03-11
```

### Argent : entiers seulement

```php
$dixPourCent = intdiv($montant * 10, 100);   // division entière : pas de virgule
```

Pour l'arrondi à la centaine supérieure, les résultats à obtenir sont : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100.
Cherchez une méthode avec `intdiv` ou avec `%` (le reste de la division), puis vérifiez-la sur ces trois valeurs.

---

## Nos décisions

(Écrivez ici les choix du binôme : où se trouve chaque règle, pourquoi, les difficultés.)

---

## Réponses aux questions de réflexion

### Niveau 1

1. Le navigateur peut etre contourne : on peut modifier la page ou envoyer une requete sans passer par le formulaire. Le serveur peut donc recevoir n'importe quoi. Il faut verifier en PHP pour ne jamais enregistrer de fausses donnees.
2. Dans la requete SQL de `couvertsReserves` (`src/Validation.php`), avec `statut = 'confirmee'`. Si on l'oubliait, une annulation ne liberait pas les places. Mme Hanta verrait des refus « R4 » alors qu'il reste de la place.
3. Pour que le message soit toujours le meme et previsible. Et on ne peut pas calculer avec une date (R3) avant d'avoir verifie qu'elle existe (R2). Exemple : couverts « 0 » et date de fin avant la date de debut. Deux regles sont violees (R1 et R2), mais seul « R1 » s'affiche, car R1 est verifiee en premier.

### niveau 2

1. Pourquoi garde-t-on l'argent en entiers (Ariary) plutot qu'en nombres a virgule ?
	On utilise des entiers pour eviter les erreurs de precision des nombres a virgule. En PHP, le resultat de `0.1 + 0.2 == 0.3` est `false`, car les nombres decimaux ne sont pas toujours representes exactement en memoire. En utilisant des entiers en Ariary, on evite ces erreurs de calcul et de comparaison.

2. Pourquoi marquer la reservation « annulee » plutot que de supprimer la ligne ?
	On conserve la reservation avec le statut « annulee » pour garder un historique. Si on supprimait la ligne, on perdrait notamment :
- Les informations sur le client et sa reservation.
- La date et les details de la reservation, utiles pour consulter l'historique ou effectuer des statistiques.

3. Pourquoi passer la date du jour en parametre plutot que de lire l'horloge du serveur ?**
	Passer la date du jour en parametre rend les tests plus faciles et previsibles. Cela presente deux avantages :
- On peut choisir une date precise pour tester differents cas, sans dependre de la date reelle.
- Les tests donnent toujours le meme resultat, meme s'ils sont executes un autre jour.
