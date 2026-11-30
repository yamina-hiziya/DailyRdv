# DailyRdv

DailyRdv est une application web de prise de rendez-vous pour un cabinet médical. Les patients réservent une consultation en ligne ; le praticien consulte son planning et annule des rendez-vous depuis un espace protégé.

Projet réalisé par Yamina dans le cadre de la formation **Développeur Web et Web Mobile** (Studi).

---

## Fonctionnalités

**Côté patient (sans compte)**

- Choix d'un service (consultation standard de 30 min ou approfondie de 60 min), d'une date et d'une heure
- Confirmation immédiate de la réservation

**Côté praticien (espace protégé)**

- Connexion par email et mot de passe
- Planning de tous les rendez-vous avec leur statut
- Annulation d'un rendez-vous (le rendez-vous est conservé avec le statut « annulé »)
- Déconnexion

---

## Règles métier

| Règle | Comment elle est vérifiée |
| --- | --- |
| Pas de chevauchement | Requête SQL qui compare le nouveau créneau aux rendez-vous existants en tenant compte de la **durée** de chaque service |
| Horaires d'ouverture | Du lundi au vendredi, de 9h à 18h ; le rendez-vous doit **se terminer** au plus tard à 18h |
| Pas de rendez-vous dans le passé | Comparaison avec la date et l'heure actuelles |
| Service existant | Le service choisi est recherché en base |
| Données du patient | Nom obligatoire (100 caractères maximum), email valide (`filter_var`) |
| Historique conservé | Une annulation change le statut, elle ne supprime pas le rendez-vous |

Toutes ces règles sont vérifiées **côté serveur** ; les contrôles du formulaire (`min`, `max`, `step`) ne servent qu'au confort de l'utilisateur.

---

## Technologies

| Domaine | Outils |
| --- | --- |
| Back-end | PHP 8.2 orienté objet, architecture MVC sans framework, PDO |
| Base de données | MySQL 8 |
| Front-end | HTML, CSS, Bootstrap 5.3, Font Awesome |
| Environnement | Docker, Docker Compose, phpMyAdmin |
| Versionnement | Git, GitHub |

---

## Architecture

```
DailyRdv/
├── index.php                 Point d'entrée : session sécurisée, chargement du .env, routeur
├── .htaccess                 Blocage des fichiers et dossiers sensibles
├── load_env.php              Lecture du fichier .env
├── config.php                Paramètres de connexion (lus dans les variables d'environnement)
├── App/
│   ├── Controller/           Controller (routeur), RdvController, AuthController
│   ├── Entity/               RendezVous, Service, Praticien
│   ├── Repository/           Requêtes SQL : RendezVousRepository, ServiceRepository, PraticienRepository
│   ├── Db/Mysql.php          Connexion à la base (Singleton)
│   └── Tools/                Security (CSRF, connexion), StringTools
├── templates/                Vues : header, footer, rdv/, auth/, errors/
├── assets/                   CSS et images
├── Docker/init.sql           Création des tables et données de départ
├── Dockerfile
└── docker-compose.yml
```

---

## Base de données

| Table | Contenu | Contraintes |
| --- | --- | --- |
| `service` | Consultations proposées (nom, durée en minutes, prix) | Clé primaire |
| `rendezvous` | Rendez-vous (patient, date et heure, statut) | Clé étrangère vers `service` |
| `praticien` | Compte du praticien (mot de passe haché) | Clé primaire, email unique |

---

## Sécurité

| Risque | Protection mise en place |
| --- | --- |
| Accès aux données des patients | Planning et annulation réservés au praticien connecté |
| Injection SQL | Requêtes préparées PDO |
| Faille XSS | Données affichées avec `htmlspecialchars` |
| Faille CSRF | Jeton aléatoire (`random_bytes`) dans tous les formulaires, vérifié avec `hash_equals` |
| Annulation par un simple lien | Annulation et déconnexion uniquement en POST avec jeton CSRF |
| Mots de passe | `password_hash` en base, `password_verify` à la connexion |
| Vol de session | `session_regenerate_id` à la connexion, cookie `HttpOnly` et `SameSite` |
| Indices sur les comptes | Même message si l'email est inconnu ou si le mot de passe est faux |
| Fichiers sensibles | `.htaccess` : `.env`, configuration, scripts SQL, dossiers `App/`, `Docker/` et `templates/` en 403 |
| Fuite d'informations techniques | `display_errors` désactivé, erreurs de base de données dans les logs avec un message neutre à l'écran |
| Identifiants | Fichier `.env` ignoré par Git |

---

## Installation en local

### Prérequis

- Docker Desktop
- Git

### 1. Cloner le projet

```bash
git clone https://github.com/yamina-hiziya/DailyRdv.git
cd DailyRdv
```

### 2. Créer le fichier `.env`

```bash
cp .env.example .env
```

Puis le remplir, par exemple :

```ini
DB_NAME=dailyrdv
DB_USER=dailyrdv_user
DB_PASS=choisissez_un_mot_de_passe
DB_HOST=db
DB_PORT=3306
```

> Ces identifiants servent à l'environnement de développement local : la base est créée dans Docker sur votre machine. En production, il faudrait un utilisateur dédié avec un mot de passe fort, fourni par des variables d'environnement.

### 3. Lancer les conteneurs

```bash
docker compose up -d --build
```

Au premier lancement, MySQL exécute `Docker/init.sql` : les tables et les données de départ sont créées automatiquement.

### 4. Ouvrir l'application

| Service | Adresse |
| --- | --- |
| Application | http://localhost:8083 |
| phpMyAdmin | http://localhost:8081 |

### Compte de démonstration du praticien

| Email | Mot de passe |
| --- | --- |
| praticien@dailyrdv.fr | DemoPraticien2026! |

---

## Améliorations possibles

- Envoi d'un email de confirmation au patient
- Lien d'annulation sécurisé pour le patient (jeton unique)
- Affichage des créneaux libres sous forme d'agenda
- Plusieurs praticiens, chacun avec son planning
