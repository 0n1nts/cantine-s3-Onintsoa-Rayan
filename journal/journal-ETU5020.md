# Journal de travail : ETU<numéro>

> Copiez ce fichier dans `journal/` sous le nom `journal-ETU<numéro>.md` (avec votre numéro d'étudiant), puis remplissez-le au fil du travail.

- **Nom et prénom** :  ANDRIANJAFY Tiavina Rayan
- **Numéro d'étudiant** : ETU5020
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/0n1nts/cantine-s3-Onintsoa-Rayan.git
- **Binôme** : RABEARIVELOARISOA Ryan Onintsoa

## Journal des tâches

Une ligne par tâche (ou par correction importante).

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 14h40|  T1 | 2e616d7 | Page d'accueil affichée avec 10 réservations visibles| J'ai vérifié si ma page est la même que celle de A|
| 2026-12-18 15h42 | T3 : délai R3 et disponibilité R4 | b0a537a | essais deN1-15 à 24 | Tout marche|  
| 2026-12-18 15h59 | T1 et T2 | | test de N1-01 à 14 | Misy tsy mandeha le izy ato amnah |
| 2026-12-18 16h48 | T4 |55c03d2 | N1-01 à N1-14| Rien a signaler |
## Difficultés rencontrées
git pull : « could not resolve host: github.com ». Mon git pull échouait avant de récupérer le travail de A. La cause était un problème de connexion ou de DNS sur mon ordinateur, pas de Git ni du code. Solution : vérifier la connexion, tester avec ping github.com, et réessayer sur un autre réseau.

Fichiers de A introuvables après le pull (Validation.php). git status indiquait que ma branche était en retard de 2 commits par rapport à origin/main, donc le pull n’avait pas été fait. J’avais aussi une modification locale non commitée dans NOTES.md, qui pouvait bloquer le pull. Solution : annuler ou mettre de côté cette modification (git restore ou git stash), puis faire git pull, et vérifier avec git log --oneline.

## Apprentissages

J’ai compris que git pull récupère le travail de l’autre, et qu’il faut vérifier avec git status et git log --oneline qu’on l’a bien reçu. J’ai aussi compris pourquoi les contrôles sont dans un ordre fixe, avec ??= : le premier refus s’affiche seul, et R3 suppose que R2 a déjà validé les dates.
