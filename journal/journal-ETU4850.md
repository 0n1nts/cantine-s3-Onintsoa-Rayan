# Journal de travail : ETU<numéro>

> Copiez ce fichier dans `journal/` sous le nom `journal-ETU<numéro>.md` (avec votre numéro d'étudiant), puis remplissez-le au fil du travail.

- **Nom et prénom** :  RABEARIVELOARISOA Ryan Onintsoa
- **Numéro d'étudiant** : ETU4850
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/0n1nts/cantine-s3-Onintsoa-Rayan.git
- **Binôme** : ANDRIANJAFY Tiavina Rayan Josefa

## Journal des tâches

Une ligne par tâche (ou par correction importante).

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 14h40|  T1 | 2e616d7 | Page d'accueil affichée avec 10 réservations visibles|Rien a signaler car tout fonctionne|
| 2026-12-18 15h42 | T3 : délai R3 et disponibilité R4 | b0a537a | essais deN1-15 à 24 |Rien a signaler car tout fonctionne|  
| 2026-12-18 15h59 | T1 et T2 |2e616d7 et a0cc3ad| test de N1-01 à 14 |Tout fonctionne |
| 2026-12-18 16h48 | T4 |55c03d2 | N1-01 à N1-14| Rien a signaler |

## Difficultés rencontrées

Date du jour. Pour la date de réservation, on peut être tenté d’utiliser date('Y-m-d'). Cela donne des résultats faux, car les jeux d’essai se passent le 2026-03-02, quelle que soit l’horloge du serveur. Solution : lire le champ date_jour du formulaire.
Date inexistante. DateTime::createFromFormat accepte 2026-02-30 et la transforme en une autre date. Il faut reformater la date obtenue et la comparer au texte saisi, ce que fait lireDate(). Sans cela, le cas N1-11 était accepté à tort.

## Apprentissages

J’ai compris pourquoi il ne faut pas faire confiance au navigateur : on peut envoyer n’importe quoi au serveur, donc les contrôles se font en PHP. J’ai aussi compris pourquoi la date du jour est un paramètre : les tests donnent le même résultat quel que soit le moment où on les lance.
