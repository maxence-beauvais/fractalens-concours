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
  vignette, auteur·e, note moyenne). La note moyenne est stockée temporairement : elle sera calculée à partir des avis
  au Sprint 10.
- Association : un·e utilisateur·rice soumet zéro, une ou plusieurs images ; une image a exactement un·e auteur·e. La
  suppression d'un compte supprime ses images (`ON DELETE CASCADE`).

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
| `Image` | `thumbnail_path`            | VARCHAR(255) | Facultatif (chemin dans le disque `public`)         |
| `Image` | `average_rating`            | DECIMAL(3,1) | Facultatif (entre 0 et 5), temporaire               |
| `Image` | `user_id`                   | INTEGER      | Clé étrangère vers `User.id`, obligatoire, cascade  |
| `Image` | `created_at`, `updated_at`  | DATETIME     | Gérés par Laravel                                   |

Table: Dictionnaire des données.
