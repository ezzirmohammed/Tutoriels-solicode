# Découpage du Sprint S5 en sous-tâches

## 1. Mission globale du sprint

Créer une page PHP modulaire qui charge une liste d'articles stockée dans un tableau et l'affiche proprement dans la page d'accueil.

## 2. Plan de travail

| Étape | Action | Fichier cible | Condition de validation |
|---|---|---|---|
| 1 | Déclarer un tableau contenant les articles. | `data/articles.php` | Le fichier contient un tableau `$articles` avec 3 articles valides. |
| 2 | Créer une fonction qui formate et retourne le HTML d'un article. | `includes/functions.php` | La fonction reçoit un article en paramètre et retourne son HTML correctement. |
| 3 | Inclure les données et afficher les articles avec une boucle `foreach`. | `index.php` | La boucle parcourt les 3 articles sans erreur PHP. |
| 4 | Tester l'affichage des articles dans le navigateur. | Navigateur Web | Les 3 articles apparaissent correctement avec leur titre et leur résumé, sans erreur PHP. |

## 3. Ordre des dépendances

Les sous-tâches doivent être réalisées dans cet ordre :

1. Préparer les données des articles.
2. Créer la fonction de traitement.
3. Intégrer les données et la fonction dans la page principale.
4. Vérifier le résultat dans le navigateur.

Chaque étape dépend de la précédente.

## 4. Vérification finale

Une étape finale de vérification est bien prévue.

Elle consiste à ouvrir la page dans le navigateur et à vérifier que les trois articles s'affichent correctement avec leur titre et leur résumé, sans message d'erreur PHP.

**Conclusion :** Le sprint est découpé en quatre sous-tâches ordonnées, chacune possédant une condition de validation précise et vérifiable.