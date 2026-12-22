# Gestion des dépenses

## Présentation

Gestion des dépenses est une application web
permettant de gérer ses dépenses personnelles.

Le projet est réalisé avec PHP, MySQL, HTML et CSS.
Docker est utilisé pour faciliter le lancement
de l'application.

## Fonctionnalités

- Consulter le tableau de bord
- Ajouter une dépense
- Modifier une dépense
- Supprimer une dépense
- Consulter l'historique
- Organiser les dépenses par catégories
- Afficher les montants en CHF

## Technologies utilisées

- PHP 8.4
- MySQL 8.4
- HTML5
- CSS3
- Docker
- Git / GitHub

## Structure du projet

```text
gestion-depenses/
├── public/             Pages accessibles depuis le navigateur
│   ├── css/     Feuilles de styles
│   └── *.php           Pages de l'application
├── src/                Code partagé côté PHP
│   └── config.php      Configuration et fonctions communes
├── database/           Scripts d'initialisation de la base
├── Dockerfile          Image Apache/PHP
├── docker-compose.yml  Services application, MySQL et phpMyAdmin
└── README.md
```

## Installation

1. Installer Docker Desktop.
2. Cloner le repository.
3. Ouvrir un terminal dans le dossier du projet.
4. Lancer les conteneurs :

```bash
docker compose up --build -d
```

5. Ouvrir l'application :

http://localhost:8080

## Encodage de la base de données

La base utilise `utf8mb4` pour stocker correctement les accents. Le service
`db-init` réapplique `database/init.sql` chaque fois que Docker Compose démarre,
y compris avec un volume de base de données existant. Le script crée les tables
en `utf8mb4` et ajoute les catégories manquantes sans supprimer les données.

## phpMyAdmin

http://localhost:8081

## Auteur

Bhagya Masachchige

## Projet scolaire

Application réalisée dans le cadre
d'un projet de développement web.
