# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A |RABEARIVELOARISOA Ryan Onintsoa | ETU004850 |0n1nts |
| Étudiant B |ANDRIANJAFY Tiavina Rayan Josefa | ETU005020 |TiavinaRayan |

Adresse du dépôt public : https://github.com/0n1nts/cantine-s3-Onintsoa-Rayan.git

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

## Nos décisions

**Où se trouve chaque règle**
- La route `POST /reserver` est dans `public/index.php` (T1, étudiant A). Elle lit les champs du formulaire, appelle les contrôles, puis enregistre ou affiche l'erreur.
- R1 (nom, couverts, menu) et R2 (dates, durée) sont dans `src/Validation.php` (T2, étudiant A).
- R3 (délai de 2 jours) est aussi dans `src/Validation.php`, et R4 (120 couverts par jour) est dans `src/Disponibilite.php` (T3, étudiant B).
- Un fichier par tâche, pour limiter les conflits Git.

**Ordre des contrôles**
Les règles sont appelées dans l'ordre R1, R2, R3, R4 avec l'opérateur `??=`, qui n'exécute un contrôle que si aucune erreur n'a été trouvée avant. Ainsi, le premier refus s'affiche seul, et R3 compare des dates qui ont déjà été validées par R2.

**Choix techniques**
- Les couverts sont vérifiés avec l'expression `^[0-9]+$` avant d'être convertis en nombre : cela refuse « abc », « 12,5 » et les valeurs négatives.
- Les dates sont contrôlées avec `DateTime::createFromFormat`, puis reformatées et comparées au texte saisi, pour refuser les dates qui n'existent pas, comme le 2026-02-30.
- R4 parcourt chaque jour de la période et calcule les couverts déjà réservés avec une requête `SUM`. Seules les réservations `confirmee` sont comptées, donc les annulées libèrent leurs places.
- Toutes les requêtes SQL utilisent `prepare` et `execute` : aucune variable n'est collée dans le texte SQL.
- La date du jour vient du champ du formulaire : le code ne lit jamais l'horloge du serveur.
- Un refus n'enregistre rien. L'enregistrement se fait avec `montant = 0` et `statut = 'confirmee'` (le prix arrive au niveau 2).

**Un cas que l'énoncé ne précise pas**
Si la date du jour saisie n'est pas une vraie date, on affiche un refus « R2 » avec un message dédié. Nous avons choisi R2 car c'est une règle sur les dates.

**Organisation du binôme**
A nanao T1 sy T2, B nanao T3. Chacun a testé le code de l'autre pour T4 (A a testé N1-15 à N1-24, B a testé N1-01 à N1-14), puis nous avons relu le code ensemble.

**Difficultés**
(Une ou deux phrases sur un vrai problème rencontré et comment vous l'avez résolu : par exemple le `git pull` qui ne récupérait pas le code de A, ou la place des lignes R3 et R4 dans la route.)

---

## Réponses aux questions de réflexion

### Niveau 1

1. Les contrôles du navigateur (champ « nombre », champ « date ») s’exécutent chez l’utilisateur, qui peut les contourner : il peut modifier le HTML dans les outils du navigateur, désactiver JavaScript ou envoyer la requête directement avec curl. Le serveur ne doit donc jamais faire confiance à ce qu’il reçoit, sinon n’importe qui pourrait enregistrer « abc » couverts ou un menu inexistant. De plus, le navigateur ne connaît pas nos règles (menu présent dans la table, durée de 5 jours au plus), et sa façon d’accepter une date varie selon le navigateur. Les contrôles du navigateur servent au confort de l’utilisateur, pas à la sécurité des données.
2. Elle est appliquée dans la requête SQL de Disponibilite::couvertsReserves() (dans src/Disponibilite.php), avec la condition statut = 'confirmee'. Seules les réservations confirmées sont additionnées. Si on l’oubliait, une réservation annulée continuerait à occuper des places : Mme Hanta verrait des jours « complets » alors qu’ils ne le sont plus, et elle refuserait des clients à tort. Le cas N1-22 le montre : 80 couverts confirmés le 10 mars, plus 40 demandés, font 120 et sont acceptés, parce que la réservation annulée de 50 couverts ne compte pas.
3. Avec un ordre fixe (R1, puis R2, puis R3, puis R4), le site affiche toujours le même message pour une même saisie, et le premier refus s’affiche seul. Cet ordre sert aussi de protection : R3 compare des dates, ce qui n’a de sens que si R2 a déjà vérifié qu’elles sont valides. Exemple : un client demande du 2026-03-03 au 2026-03-02, avec la date du jour au 2026-03-02. La date de fin est avant le début (R2), et le début est seulement un jour après la date du jour (R3). Le site affiche R2, car R2 est contrôlée avant R3.

### Niveau 2

1. 
2. 
3. 
