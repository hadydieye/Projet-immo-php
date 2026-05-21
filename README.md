# Gestion Immobilière (ImmoDash)

Application web de gestion immobilière réalisée en **PHP**, **MySQL** et **JavaScript** (Highcharts).

---

## Prérequis

- PHP 8+ avec les extensions `pdo_mysql` et `mysqli`
- MySQL / MariaDB
- Un terminal

---

## Installation pas à pas

### 1. Activer les extensions PHP (Arch Linux)

```bash
sudo nano /etc/php/php.ini
```

Cherche ces deux lignes et enlève le `;` devant :

```ini
extension=pdo_mysql
extension=mysqli
```

Sauvegarde (Ctrl+O, Entrée) et quitte (Ctrl+X).

### 2. Créer la base de données

Ouvre MySQL :

```bash
mysql -u root
```

Exécute :

```sql
CREATE DATABASE gestion_immo;
EXIT;
```

### 3. Importer les tables

Depuis le dossier du projet :

```bash
mysql -u root gestion_immo < init.sql
```

### 4. Vérifier la configuration

Ouvre `includes/config.php` et vérifie que les identifiants MySQL sont corrects :

```php
$host = "localhost";
$dbname = "gestion_immo";
$user = "root";
$pass = "";  // Mets ton mot de passe si besoin
```

### 5. Créer le compte admin

```bash
php setup.php
```

### 6. Lancer le serveur

```bash
php -S localhost:8000
```

### 7. Ouvrir le navigateur

Va sur : **http://localhost:8000**

---

## Comptes de test

| Rôle   | Identifiant    | Mot de passe |
|--------|----------------|--------------|
| Admin  | `admin@immo.com` | `admin123` |
| Client | S'inscrire     | (libre)      |

---

## Arborescence

```
├── admin/               # Gestion des utilisateurs, rapports
├── assets/
│   ├── css/
│   ├── js/
│   ├── images/
│   └── uploads/         # Photos des propriétés
├── clients/             # CRUD clients (admin)
├── Demandes/            # Gestion des demandes clients
├── includes/            # Configuration, sidebar, helpers
├── proprietes/          # CRUD propriétés (avec photo + ville)
├── transactions/        # Gestion des transactions
├── auth.php             # Inscription
├── biens.php            # Page publique (sans connexion)
├── changer_motdepasse.php
├── dashboard.php        # Tableau de bord admin
├── dashboradCl.php      # Tableau de bord client
├── index.php            # Page de connexion
├── logout.php           # Déconnexion
├── setup.php            # Création du compte admin
└── init.sql             # Structure de la base
```
