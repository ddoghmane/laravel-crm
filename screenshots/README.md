# CRM Nova Pro

**CRM Nova Pro** est une application web de gestion de la relation client (CRM) développée avec Laravel. Elle permet de centraliser les clients, suivre les prospects et visualiser l'activité commerciale depuis une interface moderne et responsive.

## Aperçu

### Tableau de bord
![Dashboard CRM Nova Pro](screenshots/dashboard.png)

### Gestion des clients
![Gestion des clients](screenshots/clients.png)

### Suivi des prospects
![Gestion des prospects](screenshots/prospects.png)

### Rapports commerciaux
![Rapports commerciaux](screenshots/rapports.png)

## Fonctionnalités

- **Tableau de bord** : indicateurs clés et aperçu de l'activité commerciale.
- **Gestion des clients** : création, consultation, modification et suppression.
- **Gestion des prospects** : suivi des prospects et de leur statut.
- **Conversion des prospects** : transformation d'un prospect en client.
- **Rapports** : statistiques sur les clients et les prospects.
- **Paramètres** : consultation des informations de l'application et du compte.
- **Authentification** : accès aux fonctionnalités protégées.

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

Le projet repose principalement sur l'architecture MVC de Laravel :

- **Models** : gestion des entités Client et Prospect.
- **Controllers** : traitement des opérations et de la logique applicative.
- **Views** : interfaces Blade organisées par fonctionnalité.
- **Routes** : définition des points d'entrée de l'application.
- **Migrations** : structure et évolution de la base de données.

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

### 2. Installer les dépendances PHP

```bash
composer install
```

### 3. Configurer l'environnement

```bash
cp .env.example .env
php artisan key:generate
```

Créer une base de données MySQL nommée `laravel_crm`, puis configurer les paramètres suivants dans le fichier `.env` :

```env
APP_NAME="CRM Nova Pro"
APP_ENV=local
APP_DEBUG=true

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_crm
DB_USERNAME=root
DB_PASSWORD=
```

Adapter les identifiants à votre installation MySQL.

### 4. Exécuter les migrations

```bash
php artisan migrate
```

### 5. Installer les dépendances frontend

```bash
npm install
npm run build
```

### 6. Lancer l'application

```bash
php artisan serve
```

Ouvrir ensuite :

```text
http://127.0.0.1:8000
```

## Tests

Le projet dispose d'une suite de tests automatisés couvrant notamment :

- L'authentification.
- Les opérations CRUD sur les clients.
- Les opérations CRUD sur les prospects.
- La validation des données.
- La gestion des adresses e-mail uniques.
- La conversion d'un prospect en client.
- La cohérence des données en cas d'échec de conversion.

Lancer les tests :

```bash
php artisan test
```

**Dernière vérification :** 45 tests réussis et 133 assertions.

## Règles métier

La conversion d'un prospect en client est réalisée dans une transaction de base de données. Le client est créé et le prospect est conservé avec le statut « Converti », un lien vers sa fiche client et une date de conversion.

Les données des clients et des prospects sont protégées par les validations applicatives et les contraintes de la base de données.

## Auteur

**Daoud Doghmane**

Développeur Fullstack

- GitHub : [@ddoghmane](https://github.com/ddoghmane)
- Projet : [Laravel CRM – CRM Nova Pro](https://github.com/ddoghmane/laravel-crm)

---

*Projet développé dans une démarche de consolidation des compétences en développement web Fullstack avec Laravel.*
