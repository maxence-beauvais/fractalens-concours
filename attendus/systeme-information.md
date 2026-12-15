# Système d'information

Le diagramme est décrit dans [`systeme-information.puml`](systeme-information.puml) (notation Information Engineering
de PlantUML). Pour mettre à jour l'image, ouvrir ce fichier dans PhpStorm (plugin PlantUML) et l'exporter en
`systeme_information.png`.

![](systeme_information.png)

## Sprint 8

- `User` : entité gérée par Fortify (inscription, connexion, profil), à laquelle on ajoute l'attribut booléen `admin`
  qui distingue les comptes administrateur·rice des comptes « classiques ». Cet attribut n'est pas modifiable par un
  formulaire (il n'est pas dans les attributs `fillable` du modèle).
- `Image` : modèle minimal des images fractales, limité aux informations affichées sur la page d'accueil (titre,
  vignette, auteur·e, note moyenne).
- Association : un·e utilisateur·rice soumet zéro, une ou plusieurs images ; une image a exactement un·e auteur·e. La
  suppression d'un compte supprime ses images (`ON DELETE CASCADE`).

## Sprint 9

Le modèle minimal de `Image` est remplacé par son modèle complet (migration `add_details_to_images_table`) :

- ajout de `description`, `command_line` (ligne de commande FractaLens utilisée pour générer l'image), `width` et
  `height` (dimension de l'image, stockée en deux entiers pour pouvoir être triée ou filtrée) ;
- ajout de `category`, limitée aux valeurs `julia`, `mandelbrot` et `libre` (énumération PHP `App\Enums\Category`),
  indexée pour le filtrage par catégorie prévu au Sprint 11 ;
- ajout de `large_path` et `thumbnail_path` devient obligatoire : les fichiers téléversés sont stockés sur le serveur
  (disque `public`, répertoires `images/thumbnail` et `images/large`) et seul leur chemin est enregistré en base, ce
  qui garde la base légère ;
- la date de création est le `created_at` géré par Laravel ;
- l'association avec `User` ne change pas : l'auteur·e est l'utilisateur·rice connecté·e qui soumet l'image.

## Sprint 10

Ajout de l'entité `Review` (avis), qui associe un·e utilisateur·rice et une image (migration `create_reviews_table`) :

- un avis porte un texte (`content`), une note entière (`rating`, de 1 à 5) et une date de publication (`created_at`) ;
- l'index unique sur le couple (`user_id`, `image_id`) garantit, au niveau de la base de données, qu'un·e
  utilisateur·rice ne donne qu'un seul avis par image ;
- la règle « pas d'avis sur sa propre image » dépend des deux entités : elle n'est pas une contrainte de la base mais
  une règle d'autorisation, vérifiée par la `ReviewPolicy` ;
- la suppression d'un compte ou d'une image supprime ses avis (`ON DELETE CASCADE`) ;
- `average_rating` reste temporaire : elle sera calculée à partir des avis au Sprint 11.

## Sprint 11 (version finale)

Aucune nouvelle entité : le catalogue et le classement exploitent les données déjà modélisées.

- La colonne `average_rating` de `Image` est supprimée (migration `drop_average_rating_from_images_table`). La note
  moyenne d'une image et son nombre d'avis sont désormais **calculés** à partir des avis, par des sous-requêtes `AVG`
  et `COUNT` ajoutées à toutes les requêtes sur les images (portée globale `rating` du modèle `Image`). On ne stocke
  pas deux fois la même information : la moyenne est toujours à jour, sans recalcul à chaque avis.
- L'index sur `category` sert au filtrage par catégorie du catalogue et du classement.

## Évolution au fil des sprints

| Sprint | `User` | `Image` | `Review` (avis) |
|--------|--------|---------|-----------------|
| 8 | Entité de Fortify + attribut `admin` | Modèle minimal : titre, vignette, note moyenne stockée | - |
| 9 | - | Modèle complet : description, ligne de commande, dimension, catégorie, grande image | - |
| 10 | Rédige des avis | Reçoit des avis | Nouvelle entité : texte, note, date, un seul avis par utilisateur·rice et par image |
| 11 | - | Note moyenne calculée à partir des avis (colonne supprimée) | Sert au calcul de la note moyenne et du nombre d'avis |

Les tables techniques de Laravel (`sessions`, `cache`, `jobs`, `password_reset_tokens`, `passkeys`) ne font pas partie
du système d'information métier et ne sont donc pas représentées.

## Dictionnaire des données

| Entité  | Attribut                    | Type         | Contraintes                                         |
|---------|-----------------------------|--------------|-----------------------------------------------------|
| `User`  | `id`                        | INTEGER      | Clé primaire, auto-incrémentée                      |
| `User`  | `name`                      | VARCHAR(255) | Obligatoire                                         |
| `User`  | `email`                     | VARCHAR(255) | Obligatoire, unique                                 |
| `User`  | `email_verified_at`         | DATETIME     | Facultatif                                          |
| `User`  | `password`                  | VARCHAR(255) | Obligatoire, haché (bcrypt)                         |
| `User`  | `remember_token`            | VARCHAR(100) | Facultatif                                          |
| `User`  | `admin`                     | BOOLEAN      | Obligatoire, faux par défaut                        |
| `User`  | `two_factor_secret`         | TEXT         | Facultatif (Fortify, non utilisé)                   |
| `User`  | `two_factor_recovery_codes` | TEXT         | Facultatif (Fortify, non utilisé)                   |
| `User`  | `two_factor_confirmed_at`   | DATETIME     | Facultatif (Fortify, non utilisé)                   |
| `User`  | `created_at`, `updated_at`  | DATETIME     | Gérés par Laravel                                   |
| `Image` | `id`                        | INTEGER      | Clé primaire, auto-incrémentée                      |
| `Image` | `title`                     | VARCHAR(255) | Obligatoire                                         |
| `Image` | `description`               | TEXT         | Obligatoire (2000 caractères maximum)               |
| `Image` | `command_line`              | TEXT         | Obligatoire (1000 caractères maximum)               |
| `Image` | `width`                     | INTEGER      | Obligatoire, positif                                |
| `Image` | `height`                    | INTEGER      | Obligatoire, positif                                |
| `Image` | `category`                  | VARCHAR(20)  | Obligatoire, `julia`, `mandelbrot` ou `libre`, index|
| `Image` | `thumbnail_path`            | VARCHAR(255) | Obligatoire (chemin dans `images/thumbnail`)        |
| `Image` | `large_path`                | VARCHAR(255) | Obligatoire (chemin dans `images/large`)            |
| `Image` | `user_id`                   | INTEGER      | Clé étrangère vers `User.id`, obligatoire, cascade  |
| `Image` | `created_at`                | DATETIME     | Date de création, gérée par Laravel                 |
| `Image` | `updated_at`                | DATETIME     | Géré par Laravel                                    |
| `Review`| `id`                        | INTEGER      | Clé primaire, auto-incrémentée                      |
| `Review`| `user_id`                   | INTEGER      | Clé étrangère vers `User.id`, obligatoire, cascade  |
| `Review`| `image_id`                  | INTEGER      | Clé étrangère vers `Image.id`, obligatoire, cascade |
| `Review`| `content`                   | TEXT         | Obligatoire (2000 caractères maximum)               |
| `Review`| `rating`                    | TINYINT      | Obligatoire, entier entre 1 et 5                    |
| `Review`| `created_at`                | DATETIME     | Date de publication, gérée par Laravel              |
| `Review`| `updated_at`                | DATETIME     | Géré par Laravel                                    |
| `Review`| (`user_id`, `image_id`)     |              | Unique : un seul avis par utilisateur·rice et image |

Table: Dictionnaire des données.
