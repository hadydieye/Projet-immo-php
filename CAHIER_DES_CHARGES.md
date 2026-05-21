# Cahier des Charges — Application de Gestion Immobilière

## 1. Présentation du projet

**Nom du projet :** ImmoDash — Gestion Immobilière  
**Type :** Application web  
**Langages :** PHP, JavaScript, HTML, CSS, SQL  
**Base de données :** MySQL / MariaDB  
**Bibliothèques externes :** Bootstrap 5.3, Highcharts, PDO  

**Objectif :** Permettre à une agence immobilière de gérer ses biens, ses clients, ses transactions et les demandes d'achat/location, avec un espace dédié pour les clients.

---

## 2. Profils utilisateurs

### 2.1 Administrateur
- Compte stocké en base de données (`role = 'admin'`) : `admin@immo.com` / `admin123`
- Accès complet à toutes les fonctionnalités de gestion
- Vue d'ensemble via un tableau de bord statistique

### 2.2 Client
- S'inscrit via un formulaire public
- Accès restreint à son espace personnel
- Peut parcourir les propriétés, soumettre des demandes et gérer ses transactions

---

## 3. Fonctionnalités détaillées

### 3.1 Authentification
| Fonction | Visibilité | Détails |
|----------|-----------|---------|
| Connexion | Publique | Formulaire email + mot de passe, distinction admin/client |
| Inscription | Publique | Nom, prénom, email, téléphone, mot de passe (hashé) |
| Déconnexion | Connecté | Destruction de session |
| Changement de mot de passe | Client | Ancien MDP → Nouveau MDP → Confirmation |

### 3.2 Dashboard / Statistiques

**Administrateur :**
- 3 cartes statistiques : nombre de clients, propriétés, transactions
- Graphique Highcharts : transactions par mois
- Graphique Highcharts : clients vs propriétés par adresse

**Client :**
- Carte : nombre de ses transactions
- Carte : date de sa dernière transaction
- Graphique Highcharts : historique de ses transactions par mois
- Tableau : 5 dernières transactions

### 3.3 Gestion des Propriétés (CRUD)
| Action | Accès | Détails |
|--------|-------|---------|
| Liste avec filtres | Admin + Client | Filtres par titre, ville |
| Ajouter | Admin | Titre, description, ville (select), adresse, prix location, prix achat, photo |
| Modifier | Admin | Tous les champs + changement de photo |
| Supprimer | Admin | Avec confirmation + suppression de la photo |
| Acheter/Louer | Client | Redirige vers formulaire de demande |
| Photo | Admin | Upload d'une seule photo par propriété (stockée dans `assets/uploads/`) |
| Villes | Admin + Client | Sélecteur des 29 villes de Guinée |

### 3.4 Gestion des Clients (CRUD)
| Action | Accès | Détails |
|--------|-------|---------|
| Liste avec recherche | Admin | Recherche par nom/prénom |
| Ajouter | Admin | Nom, prénom, email, téléphone |
| Modifier | Admin | Tous les champs |
| Supprimer | Admin | Avec confirmation |

### 3.5 Gestion des Transactions (CRUD)
| Action | Accès | Détails |
|--------|-------|---------|
| Liste complète | Admin | Toutes les transactions avec nom client + titre propriété |
| Liste personnelle | Client | Ses propres transactions uniquement |
| Ajouter | Client | Sélection propriété + montant |
| Modifier | Admin | Client, propriété, date, montant |
| Supprimer | Admin | Avec confirmation |

### 3.6 Gestion des Demandes (Workflow)
| Action | Accès | Détails |
|--------|-------|---------|
| Demander un achat | Client | Type 'achat', prix, message optionnel |
| Demander une location | Client | Type 'location', prix, message, durée (mois) |
| Liste des demandes | Admin | Toutes les demandes avec statut |
| Mes demandes | Client | Ses demandes avec statut (Acceptée/Refusée/En attente) |
| Accepter/Refuser | Admin | Mise à jour du statut |

### 3.7 Page publique
- Page `biens.php` accessible sans authentification
- Liste des biens en format cartes (photo, titre, description, ville, prix)
- Filtres par titre et ville
- Liens vers connexion et inscription en haut de page

### 3.8 Devise
- Prix affichés en **GNF** (Franc Guinéen)
- Format : `1 234 567 GNF` (sans décimales, espace comme séparateur de milliers)

### 3.9 Sécurité
- Sessions PHP pour l'authentification
- Hachage des mots de passe (`password_hash`)
- Vérification des rôles sur chaque page
- Requêtes préparées PDO (protection contre les injections SQL)

---

## 4. Structure de la base de données

### Table `clients`
| Champ | Type | Contraintes |
|-------|------|-------------|
| id | INT | PRIMARY KEY, AUTO_INCREMENT |
| nom | VARCHAR(100) | |
| prenom | VARCHAR(100) | |
| email | VARCHAR(100) | UNIQUE |
| telephone | VARCHAR(20) | |
| password | VARCHAR(255) | Hashé |
| adresse | VARCHAR(255) | |

### Table `proprietes`
| Champ | Type | Contraintes |
|-------|------|-------------|
| id | INT | PRIMARY KEY, AUTO_INCREMENT |
| titre | VARCHAR(255) | |
| description | TEXT | |
| ville | VARCHAR(100) | Ville de Guinée (select) |
| adresse | VARCHAR(255) | Adresse détaillée |
| prix_location | DECIMAL(10,2) | |
| prix_achat | DECIMAL(10,2) | |
| photo | VARCHAR(255) | Nom du fichier photo |

### Table `transactions`
| Champ | Type | Contraintes |
|-------|------|-------------|
| id | INT | PRIMARY KEY, AUTO_INCREMENT |
| client_id | INT | FOREIGN KEY → clients(id) |
| propriete_id | INT | FOREIGN KEY → proprietes(id) |
| date_transaction | DATE | |
| montant | DECIMAL(10,2) | |

### Table `demandes`
| Champ | Type | Contraintes |
|-------|------|-------------|
| id | INT | PRIMARY KEY, AUTO_INCREMENT |
| id_client | INT | FOREIGN KEY → clients(id) |
| id_propriete | INT | FOREIGN KEY → proprietes(id) |
| type | VARCHAR(50) | 'achat' ou 'location' |
| prix | DECIMAL(10,2) | |
| message | TEXT | |
| duree_location | INT | En mois (pour location) |
| statut | VARCHAR(50) | DEFAULT 'en attente' |
| date_demande | DATE | |

---

## 5. Technologies utilisées

| Technologie | Version | Usage |
|-------------|---------|-------|
| PHP | 8+ | Backend, logique métier |
| MySQL / MariaDB | 10+ | Stockage des données |
| PDO | - | Accès sécurisé à la base |
| Bootstrap | 5.3 | Interface responsive |
| Highcharts | - | Graphiques statistiques |
| HTML5 / CSS3 | - | Structure et styles |

---

## 6. Évolutions possibles

- Envoi d'email de confirmation pour les demandes
- Pagination sur les listes
- Mot de passe oublié (reset par email)
- Recherche avancée (prix, type de bien, etc.)
- Interface multilingue
- API REST pour applications mobiles
- Galerie multi-photos pour les propriétés
- Export PDF/Excel des rapports

---

## 7. Bugs corrigés

| Bug | Correction |
|-----|-----------|
| Fichiers inclus `auth.php` inexistant dans `includes/` | Remplacé par `session_start()` |
| `changer_motdepasse.php` utilisait `mot_de_passe` au lieu de `password` | Changé pour `password` |
| `changer_motdepasse.php` lien cassé vers `dashboardCl.php` | Corrigé en `dashboradCl.php` |
| `admin/user.php` vide | Page fonctionnelle de gestion des utilisateurs |
| `admin/rapports.php` vide | Page fonctionnelle avec graphiques |
| `includes/function.php` vide | Contient la fonction `format_gnf()` |
| Actions Modifier/Supprimer commentées dans `transactions/listeT.php` | Décommentées et actives |
| Admin hardcodé dans `index.php` | Admin stocké en base de données avec `role` |
| `auth.php` redirigeait vers `dashboard.php` au lieu de `dashboradCl.php` | Redirection corrigée |
| Dashboard utilisait `adresse` pour les statistiques | Changé pour `ville` |
