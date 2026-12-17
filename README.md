# Rémilefabo — Application de gestion de troc pour fabophiles

Projet de **Conception de Systèmes d'Information (M1 MIAGE — Groupe FA-1, IDMC — Université de Lorraine)**.

## Stack technique

- **Backend :** PHP 8 (natif, sans framework) + extension `pdo_pgsql`
- **Base de données :** PostgreSQL 18.4 (hébergée sur Kappsul)
- **Front-end :** HTML / PHP + Pico.css (CDN)

## Prérequis

- **PHP 8.2+** avec l'extension `pdo_pgsql` activée dans `php.ini` (`extension=pdo_pgsql`).
- Connexion au réseau de l'Université de Lorraine (ou **VPN UL** actif).
- Accès à l'instance PostgreSQL 18.4 `remilefabo` sur Kappsul.

## Installation et lancement en local

1. Cloner le dépôt :
   ```bash
   git clone https://github.com/babachanakh-kateryna/csi-project-master.git
   cd csi-project-master
   ```
2. Copier `.env.example` en `.env` et renseigner les identifiants `app_remilefabo` (communiqués sur Discord) :
   ```bash
   cp .env.example .env
   ```
3. Démarrer le serveur web PHP intégré en pointant sur `public/` :
   ```bash
   php -S localhost:8000 -t public
   ```
4. Ouvrir `http://localhost:8000` : la page d'accueil vérifie automatiquement la connexion à PostgreSQL.

## Structure du dépôt

- `public/` : point d'entrée web (`DocumentRoot`), pages accessibles et assets statiques.
- `src/` : configuration, connexion PDO, helpers (authentification/RBAC, vues), services métier et templates.
- `sql/` : scripts DDL, privilèges PostgreSQL et jeu de données de test.
- `docs/` : livrables et schémas sources du projet.

## Liens utiles

- **Trello (Kanban) :** https://trello.com/b/NdVqy01A
