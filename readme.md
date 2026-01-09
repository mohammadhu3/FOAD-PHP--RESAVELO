# RESAVELO - Système de Location de Vélos

## Description

**RESAVELO** est une application de location de vélos de ville. Ce projet permet aux utilisateurs de consulter un catalogue de vélos disponibles, de faire des réservations, et de gérer leurs réservations passées. Du côté administrateur, il est possible de gérer les vélos (ajouter, modifier, supprimer), ainsi que de valider ou annuler les réservations.

## Fonctionnalités

### Partie publique (Client)

* **Catalogue des vélos disponibles** : Affichage des vélos avec des filtres de recherche par disponibilité et prix.
* **Système de réservation** : Possibilité de réserver un vélo pour une période déterminée en sélectionnant des dates de début et de fin.
* **Historique des réservations** : Les utilisateurs peuvent consulter leurs réservations passées et actuelles.

### Partie administration (Backend)

* **Gestion des vélos** : L'administrateur peut créer, lire, mettre à jour et supprimer des vélos.
* **Gestion des réservations** : Visualisation et gestion des réservations en cours, passées et annulées.
* **Statistiques** : Tableau de bord montrant des informations sur les vélos et les réservations.
* **Validation/refus des réservations** : L'administrateur peut approuver ou rejeter les demandes de réservation.

## Modèles de Base de Données

### Table `velos`

* `id` : Identifiant unique
* `name` : Nom du vélo
* `price` : Prix journalier en €
* `quantity` : Quantité disponible
* `description` : Description du vélo
* `image_url` : URL de l'image du vélo
* `created_at` : Date de création

### Table `reservations`

* `id` : Identifiant unique
* `velo_id` : Identifiant du vélo réservé
* `start_date` : Date de début de la réservation
* `end_date` : Date de fin de la réservation
* `total_price` : Prix total de la réservation
* `created_at` : Date de création

## Organisation des Fichiers

```
/resavelo
├── /config
│   └── db_connect.php          # Connexion PDO à la base de données
├── /includes
│   ├── functions_velos.php     # Fonctions pour la gestion des vélos
│   ├── functions_reservation.php # Fonctions pour la gestion des réservations
│   └── functions_calculation.php # Fonctions pour le calcul des prix et disponibilités
├── /admin
│   ├── index.php               # Tableau de bord admin
│   ├── velos.php               # Liste des vélos
│   ├── velo_form.php           # Formulaire d'ajout/édition de vélo
│   ├── reservations.php        # Gestion des réservations
├── /public
│   ├── index.php               # Accueil / Catalogue des vélos
│   ├── reservation_form.php    # Formulaire de réservation
│   ├── mes_reservations.php    # Historique des réservations utilisateur
├── /assets
│   ├── /css                    # Fichiers CSS
│   ├── /js                     # Fichiers JavaScript
│   └── /imgs                   # Images utilisées dans le projet
├── /data
│   ├── database.sql            # Script pour créer la base de données
└── README.md                   # Ce fichier
```

## Fonctionnalités à Implémenter

### Velos

* `getAllVelos($pdo)` : Récupère tous les vélos.
* `getVeloById($pdo, $id)` : Récupère un vélo par son identifiant.
* `addVelo($pdo, $data)` : Ajoute un nouveau vélo.
* `updateVelo($pdo, $id, $data)` : Modifie un vélo existant.
* `deleteVelo($pdo, $id)` : Supprime un vélo.

### Réservations

* `createReservation($pdo, $user_id, $equipment_id, $start_date, $end_date)` : Crée une nouvelle réservation.
* `getAllReservations($pdo)` : Récupère toutes les réservations.
* `updateReservationStatus($pdo, $id, $status)` : Met à jour le statut d'une réservation.
* `cancelReservation($pdo, $id)` : Annule une réservation.
* `checkAvailability($pdo, $equipment_id, $start_date, $end_date)` : Vérifie la disponibilité d'un vélo pour une période donnée.

### Calculs

* `calculatePrice($price_per_day, $start_date, $end_date)` : Calcule le prix total d'une réservation.

## Mise en Place

### Prérequis

* Serveur web (Apache, Nginx, etc.)
* PHP avec support PDO
* Base de données MySQL

### Installation

1. Clonez ou téléchargez le dépôt de ce projet.
2. Importez le fichier `database.sql` dans votre base de données MySQL.
3. Configurez les informations de connexion à la base de données dans le fichier `config/db_connect.php`.
4. Ouvrez le fichier `public/index.php` dans votre navigateur pour voir le catalogue et commencer à faire des réservations.

### Démarrer le Serveur

Si vous utilisez **XAMPP** ou **MAMP** :

* Placez le projet dans le dossier `htdocs` (pour XAMPP) ou `www` (pour MAMP).
* Ouvrez le serveur Apache et MySQL.
* Accédez à `http://localhost/nom_du_projet/public/index.php` dans votre navigateur.

### Gérer les Vélos et les Réservations (Admin)

1. Connectez-vous à la partie **admin** du site en accédant à `admin/index.php`.
2. Gérez les vélos, les réservations et consultez les statistiques dans le tableau de bord.

## Conception et Design

* Le design a été réalisé avec des **CSS personnalisés** (sans l'utilisation de bibliothèques CSS externes).
* L'interface est **responsive** et s'adapte à différents appareils (mobiles, tablettes, ordinateurs).

## Technologies Utilisées

* **PHP** : Langage côté serveur pour gérer les requêtes et la logique métier.
* **MySQL** : Base de données pour stocker les vélos et les réservations.
* **PDO** : Extension PHP pour accéder à la base de données de manière sécurisée.
* **CSS** : Styles personnalisés pour l'interface utilisateur.
* **JavaScript** (facultatif) : Pour des interactions et des améliorations dynamiques (par exemple, tri des réservations).

## Contribution

Si vous souhaitez contribuer à ce projet, vous pouvez créer un **fork** du dépôt et soumettre une **pull request**. N'oubliez pas de respecter les bonnes pratiques de développement et de documenter vos modifications.

## License

Ce projet est sous licence MIT.

---

### Conclusion

Ce **README** devrait donner toutes les informations nécessaires pour comprendre et installer le projet **RESAVELO**. Si vous avez des questions ou souhaitez ajouter des fonctionnalités supplémentaires, n'hésitez pas à ouvrir une **issue** ou à soumettre une **pull request**.

---

