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

(Écrivez ici les choix du binôme : où se trouve chaque règle, pourquoi, les difficultés.)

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
