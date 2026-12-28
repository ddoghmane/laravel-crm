# CRM Nova Pro

**CRM Nova Pro** est une application web de gestion de la relation client développée avec Laravel 10. Elle permet de centraliser les clients, suivre les prospects et visualiser l'activité commerciale depuis une interface moderne et responsive.

## Aperçu de l'application

### Tableau de bord
![Dashboard](screenshots/dashboard.png)

### Gestion des clients
![Clients](screenshots/clients.png)

### Gestion des prospects
![Prospects](screenshots/prospects.png)

### Rapports commerciaux
![Rapports](screenshots/rapports.png)

## Fonctionnalités

- Tableau de bord avec indicateurs clés.
- Gestion complète des clients (CRUD).
- Gestion complète des prospects (CRUD).
- Suivi des statuts des prospects.
- Conversion d'un prospect en client.
- Rapports et statistiques commerciales.
- Paramètres de l'application.
- Authentification et protection des routes.

## Technologies

| Domaine | Technologies |
|---|---|
| Backend | PHP 8.1+, Laravel 10 |
| Frontend | Blade, JavaScript, Vue.js |
| CSS | Tailwind CSS 3 |
| Build | Vite 5 |
| Base de données | MySQL |
| Tests | PHPUnit |

## Architecture

Le projet repose sur l'architecture MVC de Laravel :

- **Models** : gestion des entités Client et Prospect.
- **Controllers** : traitement des opérations et logique applicative.
- **Views** : interfaces Blade.
- **Routes** : définition des points d'entrée.
- **Migrations** : structure de la base de données.

## Installation

### Prérequis

- PHP 8.1 ou supérieur
- Composer
- Node.js et npm
- MySQL
- Git

### 1. Cloner le projet

```bash
git clone https://github.com/ddoghmane/laravel-crm.git
cd laravel-crm
```

### 2. Installer les dépendances

```bash
composer install
npm install
```

### 3. Configurer l'environnement

```bash
cp .env.example .env
php artisan key:generate
```

Créer une base de données MySQL nommée `laravel_crm`, puis configurer les identifiants dans `.env`.

### 4. Exécuter les migrations et compiler

```bash
php artisan migrate
npm run build
```

### 5. Démarrer l'application

```bash
php artisan serve
```

Accéder à http://127.0.0.1:8000.

## Tests

```bash
php artisan test
```

Dernière vérification réalisée : **45 tests réussis et 133 assertions**.

Les tests couvrent notamment l'authentification, les opérations CRUD, les validations et la conversion des prospects.

## Règles métier

La conversion d'un prospect en client utilise une transaction de base de données. Le client est créé et le prospect est conservé avec le statut « Converti », un lien vers sa fiche client et une date de conversion. Un prospect converti ne peut plus être modifié ou supprimé depuis le suivi des prospects.

## Auteur

**Daoud Doghmane**

Développeur Fullstack

- GitHub : [@ddoghmane](https://github.com/ddoghmane)
- Projet : [CRM Nova Pro](https://github.com/ddoghmane/laravel-crm)

---

*Projet réalisé dans le cadre du développement de compétences Fullstack avec Laravel.*
