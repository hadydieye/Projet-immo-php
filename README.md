# Gestion Immobilière — Immo Guinée (ImmoDash)

Application web de gestion immobilière réalisée en **PHP**, **MySQL** et **JavaScript** (Highcharts).
Destinée au marché guinéen : prix en **GNF**, villes de Guinée, interface en français.

---

## Fonctionnalités

| # | Fonctionnalité | Détail |
|---|---------------|--------|
| 1 | **Authentification** | Connexion/inscription, sessions, rôles admin/client |
| 2 | **Page publique** | Landing page avec biens, villes, recherche, carte — sans connexion |
| 3 | **Dashboard admin** | Statistiques globales, graphiques Highcharts (transactions/mois, biens/ville) |
| 4 | **Dashboard client** | Statistiques personnelles, graphique transactions, dernières transactions |
| 5 | **Propriétés (CRUD)** | Ajout/modif/suppression avec photo upload, ville (select 29 villes), adresse |
| 6 | **Clients (CRUD)** | Gestion des clients avec attribution du rôle admin/client |
| 7 | **Transactions** | CRUD complet, liste admin + liste client, recherche par client/propriété |
| 8 | **Demandes (workflow)** | Achat/location → demande → admin accepte/refuse → client voit le statut |
| 9 | **Utilisateurs** | Création d'utilisateurs admin ou client directement depuis l'interface |
| 10 | **Rapports** | Graphiques et statistiques globaux |
| 11 | **Photos** | Upload d'une photo par propriété (stockée dans `assets/uploads/`) |
| 12 | **Devise GNF** | Prix formatés en Franc Guinéen (ex: `1 500 000 GNF`) |
| 13 | **Mot de passe** | Changement de mot de passe pour les clients |

---

## Prérequis

- PHP 8+ avec les extensions `pdo_mysql` et `mysqli`
- MySQL / MariaDB 10+

---

## Installation pas à pas

### 1. Activer les extensions PHP (Arch Linux)

```bash
sudo nano /etc/php/php.ini
```

Enlève le `;` devant ces lignes :

```ini
extension=pdo_mysql
extension=mysqli
```

Sauvegarde (Ctrl+O, Entrée) et quitte (Ctrl+X).

> **Autres OS** : `sudo apt install php-mysql` (Debian/Ubuntu) ou `sudo dnf install php-mysqlnd` (Fedora)

### 2. Créer la base de données

```bash
mysql -u root
```

```sql
CREATE DATABASE gestion_immo;
EXIT;
```

### 3. Importer la structure des tables

```bash
mysql -u root gestion_immo < init.sql
```

### 4. (Optionnel) Ajouter les données d'exemple

20 biens immobiliers réalistes + un client de démo :

```bash
mysql -u root gestion_immo < seed.sql
```

### 5. Créer le compte administrateur

```bash
php setup.php
```

### 6. Vérifier la configuration

`includes/config.php` — modifie user/pass si besoin :

```php
$host = "localhost";
$dbname = "gestion_immo";
$user = "root";
$pass = "";
```

### 7. Lancer le serveur

```bash
php -S localhost:8000
```

### 8. Ouvrir le navigateur

**http://localhost:8000**

---

## Comptes de test

| Rôle   | Identifiant       | Mot de passe | URL |
|--------|-------------------|-------------|-----|
| Admin  | `admin@immo.com`  | `admin123`  | Connexion → dashboard admin |
| Client | `client@demo.com` | `password`  | Connexion → dashboard client |
| Client | Inscription libre | (au choix)  | `http://localhost:8000/auth.php` |

---

## Page publique (sans connexion)

`http://localhost:8000/biens.php`

- Hero avec recherche
- Navigation par ville (29 villes de Guinée)
- Grille de biens avec photos, prix achat/location
- Section "Comment ça marche" + avantages + contact
- Données mockées automatiques si la base est vide

---

## Structure du projet

```
├── admin/
│   ├── user.php              # Création d'utilisateurs (admin/client)
│   └── rapports.php          # Statistiques et graphiques
├── assets/
│   ├── css/                  # Feuilles de styles
│   ├── js/                   # Scripts (Highcharts, interactions)
│   ├── images/               # Images statiques
│   └── uploads/              # Photos des propriétés
├── clients/
│   ├── listeC.php            # Liste des clients avec recherche
│   ├── ajouterC.php          # Ajout d'un client
│   ├── modifierC.php         # Modification d'un client
│   └── supprimerC.php        # Suppression d'un client
├── Demandes/
│   ├── demandes_admin.php    # Toutes les demandes (admin)
│   ├── mes_demandesC.php     # Mes demandes (client)
│   └── traiter_demande.php   # Accepter/refuser une demande
├── includes/
│   ├── config.php            # Connexion PDO
│   ├── function.php          # Fonctions utilitaires
│   ├── sidebar.php           # Sidebar admin
│   └── sidebarClient.php     # Sidebar client
├── proprietes/
│   ├── listeP.php            # Liste des propriétés
│   ├── ajouterP.php          # Ajout avec photo + ville
│   ├── modifierP.php         # Modification avec photo
│   ├── supprimerP.php        # Suppression + nettoyage photo
│   ├── AcheterP.php          # Demande d'achat
│   └── LocationP.php         # Demande de location
├── transactions/
│   ├── listeT.php            # Liste admin
│   ├── TransationC.php       # Liste client
│   ├── ajouterT.php          # Ajout transaction
│   ├── modifierT.php         # Modification
│   └── supprimerT.php        # Suppression
├── biens.php                 # Page publique (landing)
├── index.php                 # Connexion
├── auth.php                  # Inscription
├── dashboard.php             # Dashboard admin
├── dashboradCl.php           # Dashboard client
├── changer_motdepasse.php    # Changement MDP client
├── logout.php                # Déconnexion
├── setup.php                 # Création du compte admin
├── init.sql                  # Structure de la base
└── seed.sql                  # Données d'exemple
```

---

## Workflow : demande d'achat/location

```
Client voit un bien → clique Acheter/Louer → remplit le formulaire
    → INSERT dans `demandes` (statut = 'en attente')
    → Admin voit la demande dans "Les demandes"
    → Admin accepte ou refuse
    → Client voit le statut (Acceptée/Refusée) dans "Mes demandes"
```

---

## Base de données

### Table `clients`
`id`, `nom`, `prenom`, `email` (UNIQUE), `telephone`, `password` (hashé), `adresse`, `role` (admin/client)

### Table `proprietes`
`id`, `titre`, `description`, `ville` (select), `adresse`, `prix_location`, `prix_achat`, `photo`

### Table `transactions`
`id`, `client_id` (FK), `propriete_id` (FK), `date_transaction`, `montant`

### Table `demandes`
`id`, `id_client` (FK), `id_propriete` (FK), `type` (achat/location), `prix`, `message`, `duree_location`, `statut` (en attente/accepter/refuser), `date_demande`

---

## Technologies

| Technologie | Usage |
|-------------|-------|
| PHP 8+ | Backend, PDO |
| MySQL/MariaDB | Base de données |
| Bootstrap 5.3 | Interface responsive |
| Highcharts | Graphiques |
| Font Awesome 6 | Icônes |

---

## Commandes utiles

```bash
# Recréer la base depuis zéro
mysql -u root -e "DROP DATABASE gestion_immo; CREATE DATABASE gestion_immo;"
mysql -u root gestion_immo < init.sql
mysql -u root gestion_immo < seed.sql
php setup.php

# Lancer le serveur
php -S localhost:8000
```
