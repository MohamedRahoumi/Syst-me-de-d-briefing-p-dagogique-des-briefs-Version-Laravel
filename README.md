# Laravel Docker Environment

Ce projet est configuré avec Docker pour un environnement de développement rapide et complet, incluant **Nginx**, **PHP 8.3**, **PostgreSQL** et **PgAdmin**.

## Prérequis
- [Docker Desktop](https://www.docker.com/products/docker-desktop) installé et lancé.

## Installation (Premier Démarrage)

1.  **Cloner ou télécharger le projet**.
2.  **Ouvrir un terminal** à la racine du projet.
3.  **Lancer les conteneurs** :
    ```bash
    docker compose up -d --build
    ```
4.  **Installer les dépendances et configurer Laravel** (si ce n'est pas déjà fait) :
    ```bash
    # Copier le fichier d'environnement
    cp .env.example .env

    # Installer les paquets PHP
    docker compose exec app composer install

    # Générer la clé d'application
    docker compose exec app php artisan key:generate

    # Lancer les migrations
    docker compose exec app php artisan migrate
    ```

## Commandes Quotidiennes

Voici les commandes à utiliser régulièrement.

### Démarrer / Arrêter
- **Démarrer** : `docker compose up -d`
- **Arrêter** : `docker compose stop`
- **Redémarrer** : `docker compose restart`
- **Tout supprimer (conteneurs + réseaux)** : `docker compose down`

### Commandes Laravel (Artisan & Composer)
Ne lancez pas `php` ou `composer` directement sur votre machine Windows. Utilisez `docker compose exec app` pour les exécuter dans le conteneur.

- **Composer** :
  ```bash
  docker compose exec app composer install
  docker compose exec app composer require nom-du-paquet
  ```

- **Artisan** :
  ```bash
  docker compose exec app php artisan migrate
  docker compose exec app php artisan make:controller NomController
  docker compose exec app php artisan route:list
  ```

- **NPM (si besoin)** :
  NPM n'est pas installé dans le conteneur PHP par défaut. Si vous avez Node installé sur votre PC, vous pouvez faire `npm install` et `npm run dev` depuis votre terminal Windows, car les fichiers sont partagés.

## Accès aux Services

- **Site Web** : [http://localhost:8000](http://localhost:8000)
- **PgAdmin** : [http://localhost:5050](http://localhost:5050)
  - **Email** : `admin@admin.com`
  - **Password** : `root`

## Configuration Base de Données

Si vous utilisez un outil externe (DBeaver, TablePlus) ou PgAdmin :
- **Host** : `localhost` (depuis Windows) ou `db` (depuis un autre conteneur Docker)
- **Port** : `5432`
- **User** : `root`
- **Password** : `root`
- **Database** : `laravel`
