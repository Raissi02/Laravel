# 🚗 AutoMoto — Plateforme Automobile Laravel 11

---

## ⚡ Installation avec Laragon (Windows)

### Étape 1 — Créer un projet Laravel vierge

Ouvrez le terminal Laragon (ou PowerShell) dans `C:\laragon\www\` :

```powershell
composer create-project laravel/laravel automoto-GLID
cd automoto-GLID
```

### Étape 2 — Copier les fichiers du projet

Extrayez le ZIP `automoto_laravel.zip` puis copiez **tout son contenu** dans votre
dossier `automoto-GLID\` en **écrasant** les fichiers existants.

Fichiers copiés :
```
app/            ← Models, Controllers, Middleware, Providers
bootstrap/      ← app.php (avec middleware admin)
config/         ← app, auth, database, session, cache…
database/       ← migrations (11 fichiers) + seeder
resources/views/← 24 vues Blade
routes/         ← web.php, console.php
public/         ← index.php, .htaccess
storage/        ← dossiers framework (sessions, cache, logs)
.env.example
```

### Étape 3 — Configurer l'environnement

```powershell
copy .env.example .env
php artisan key:generate
```

Ouvrez `.env` et adaptez vos identifiants MySQL :
```env
DB_DATABASE=automoto
DB_USERNAME=root
DB_PASSWORD=          # vide par défaut dans Laragon
```

### Étape 4 — Créer la base de données

Dans phpMyAdmin (http://localhost/phpmyadmin) ou en ligne de commande :
```sql
CREATE DATABASE automoto CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Étape 5 — Migrations + Seeders

```powershell
php artisan migrate
php artisan db:seed
php artisan storage:link
```

### Étape 6 — Lancer

```powershell
php artisan serve
```

Ouvrez **http://localhost:8000** 🎉

---

## 🔑 Comptes de démo

| Rôle  | Email                  | Mot de passe |
|-------|------------------------|--------------|
| Admin | admin@auto.com         | password     |
| Client| jean.dupont@email.com  | password     |
| Client| sophie.l@email.com     | password     |

Admin back-office : http://localhost:8000/admin/login

---

## 📂 Architecture

```
app/Http/Controllers/
├── Auth/AuthController.php       login · register · logout · admin-login
├── HomeController.php            page d'accueil
├── CarNewController.php          catalogue · marque · fiche · comparateur
├── CarUsedController.php         annonces · dépôt · suppression
├── ForumController.php           topics · commentaires · likes · modération
└── Admin/
    ├── DashboardController.php   stats + activité récente
    ├── BrandController.php       CRUD marques
    ├── VehicleController.php     CRUD véhicules + modération occasions
    └── ClientController.php      liste + activation/désactivation

app/Models/
    User · Brand · CarNew · CarUsed · CarImage · ForumTopic · ForumComment

database/migrations/   11 fichiers (tables système + tables métier)
database/seeders/      DatabaseSeeder.php — données réalistes françaises

resources/views/
├── layouts/  app.blade.php · admin.blade.php · auth.blade.php
├── auth/     login · register · admin-login
├── cars/     index · brand · show · _card
├── occasions/index · create
├── forum/    index
└── admin/    dashboard · brands/ · vehicles/ · clients/
```

---

## 🗄️ Base de données

| Table               | Description                              |
|---------------------|------------------------------------------|
| users               | Clients + admins, rôle + statut actif    |
| brands              | Marques automobiles avec couleur/logo    |
| cars_new            | Véhicules neufs avec options JSON        |
| car_images          | Galerie photos par véhicule              |
| cars_used           | Annonces occasion (pending/approved)     |
| forum_topics        | Sujets forum par catégorie               |
| forum_comments      | Commentaires de topics                   |
| topic_likes         | Pivot user ↔ topic (like unique)         |
| sessions            | Sessions Laravel (driver file)           |
| password_reset_tokens| Réinitialisation mot de passe           |
| cache / jobs        | Cache et file d'attente Laravel          |

---

## 🔒 Sécurité

- `@csrf` sur tous les formulaires
- Middleware `auth` sur routes protégées
- Middleware `admin` personnalisé sur `/admin/*`
- `abort_unless()` pour les suppressions
- Mots de passe hachés (bcrypt via cast `hashed`)
- Validation serveur sur tous les inputs

---

## 🌐 Routes principales

| URL                               | Page                         |
|-----------------------------------|------------------------------|
| `/`                               | Accueil                      |
| `/connexion`                      | Login client                 |
| `/inscription`                    | Inscription                  |
| `/admin/login`                    | Login administrateur         |
| `/voitures-neuves`                | Catalogue marques            |
| `/voitures-neuves/marque/{brand}` | Modèles d'une marque         |
| `/voitures-neuves/{id}`           | Fiche détaillée              |
| `/occasions`                      | Annonces d'occasion          |
| `/occasions/deposer`              | Déposer une annonce          |
| `/forum`                          | Forum communautaire          |
| `/admin`                          | Dashboard admin              |
| `/admin/marques`                  | Gestion marques              |
| `/admin/vehicules`                | Gestion véhicules            |
| `/admin/clients`                  | Gestion clients              |
