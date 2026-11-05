
![](systeme_information.png)

| Entité           | Attribut        | Type         | Contraintes                                             |
|------------------|-----------------|--------------|---------------------------------------------------------|
| `Client`         | `id`            | INTEGER      | Clé primaire, auto-incrémentée                          |
| `Client`         | `nom`           | VARCHAR(100) | Obligatoire                                             |
| `Client`         | `email`         | VARCHAR(150) | Obligatoire, unique                                     |
| `Commande`       | `id`            | INTEGER      | Clé primaire, auto-incrémentée                          |
| `Commande`       | `date_commande` | DATETIME     | Obligatoire                                             |
| `Commande`       | `client_id`     | INTEGER      | Clé étrangère vers `Client.id`, obligatoire             |
| `Produit`        | `id`            | INTEGER      | Clé primaire, auto-incrémentée                          |
| `Produit`        | `nom`           | VARCHAR(100) | Obligatoire                                             |
| `Produit`        | `prix`          | DECIMAL(8,2) | Obligatoire                                             |
| `Ligne_commande` | `commande_id`   | INTEGER      | Clé primaire composée, clé étrangère vers `Commande.id` |
| `Ligne_commande` | `produit_id`    | INTEGER      | Clé primaire composée, clé étrangère vers `Produit.id`  |
| `Ligne_commande` | `quantite`      | INTEGER      | Obligatoire                                             |
| `Ligne_commande` | `prix_unitaire` | DECIMAL(8,2) | Obligatoire                                             |

Table: Dictionnaire des données.
