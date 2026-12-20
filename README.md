# Stagio

Plateforme de recrutement de stagiaires et d’alternants développée par [Bouchra El Qartit](https://github.com/bouqrt) à YouCode.

Les étudiants peuvent retrouver leurs candidatures sans fouiller dans leurs e-mails. Les recruteurs disposent d’une file de candidatures par entreprise et prennent une décision directement sur chaque dossier.

![Espace étudiant](docs/screenshots/etudiant-1440.png)

## Découvrir le produit

La démo publique attend la validation de l’hébergeur. Pour essayer la même configuration localement avec Docker Compose, lancer `docker compose up --build demo` puis ouvrir [Stagio sur ce poste](http://localhost:8091). Choisir **Découvrir la démo** ou **Explorer l’espace entreprise**. La déconnexion ramène à l’accueil.

La base SQLite dédiée contient 15 entreprises, 30 offres, 20 étudiants et 100 candidatures fictives. Aucun mot de passe à saisir. Les modifications, les inscriptions et les transferts de fichiers sont bloqués. Les données sont reconstruites lors du remplacement du conteneur.

| Parcours | Fonctions | Captures |
| --- | --- | --- |
| Étudiant | Filtrer par entreprise, poste, lieu et contrat, sauvegarder une offre, déposer un CV et suivre la décision | [Catalogue](docs/screenshots/offres-1440.png) · [Suivi](docs/screenshots/suivi-1440.png) · [Mobile](docs/screenshots/etudiant-375.png) |
| Entreprise | Présenter la société, gérer les annonces, consulter les CV et traiter les candidatures | [Tableau de bord](docs/screenshots/entreprise-1440.png) · [Recrutement](docs/screenshots/recrutement-1440.png) |
| Administration | Consulter les comptes récents et les indicateurs agrégés | [Vue interne](docs/screenshots/administration-1440.png) |

Les captures d’administration et des formulaires d’écriture proviennent d’une base de test distincte. Aucun accès administrateur n’est proposé dans la démo.

## Architecture

Laravel 12, PHP 8.2.30 ou supérieur, Blade, CSS, Vite, Eloquent et PHPUnit. Les routes appliquent les contrôles de session et de rôle. Les contrôleurs limitent les requêtes au propriétaire avant de charger les relations. Le catalogue et le suivi conservent les filtres lors de la pagination.

```mermaid
erDiagram
  USERS ||--o| ENTREPRISES : possede
  ENTREPRISES ||--o{ OFFRES : publie
  USERS ||--o{ CANDIDATURES : depose
  OFFRES ||--o{ CANDIDATURES : recoit
  USERS ||--o{ SAVED_OFFERS : enregistre
  OFFRES ||--o{ SAVED_OFFERS : concerne
```

Une candidature est unique par étudiant et par offre. Une décision définitive remplace uniquement un statut en attente. Une offre avec des candidatures peut être suspendue. Les CV sont limités à 2 Mo et servis en téléchargement privé au candidat ou à l’entreprise concernée.

## Installation locale avec écriture

Exemple pour un terminal POSIX avec Composer 2, PHP et PDO SQLite, Node 22 et npm. Utiliser une base vide.

```sh
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
```

Dans `.env`, définir `DB_CONNECTION=sqlite` et retirer la ligne `DB_DATABASE` pour utiliser le fichier par défaut. Conserver `STAGIO_DEMO=false`. Pour MySQL, renseigner les paramètres de connexion à une base dédiée. Le mode local écrit les e-mails dans le journal avec `MAIL_MAILER=log`.

```sh
php artisan migrate
npm ci
npm run build
php artisan serve
```

Créer les comptes étudiant et entreprise depuis l’inscription. Pour tester le seeder séparément, utiliser un autre environnement avec `STAGIO_DEMO=true`, `DB_CONNECTION=demo`, `SESSION_DRIVER=file`, `CACHE_STORE=file`. Créer le fichier vide `database/demo.sqlite`, puis exécuter `php artisan migrate` et `php artisan db:seed --class=DemoSeeder`.

## Qualité

```sh
php vendor/bin/phpunit
composer audit
npm audit
npm run build
```

Les tests utilisent SQLite en mémoire. Ils couvrent notamment l’inscription par rôle, les filtres, l’unicité des candidatures, les autorisations de téléchargement et les restrictions de démo. La CI vérifie les versions PHP 8.2, 8.3 et 8.4.

## Hébergement

Pour la démo, importer `render.yaml` comme Blueprint Render depuis la branche de modernisation. Vérifier le tarif gratuit avant validation. Le point de contrôle est `/up`. La clé de session est générée au démarrage de la démo. Le redémarrage déconnecte les visiteurs.

Pour une installation persistante, créer un fichier `.env` local avec une clé stable, un mot de passe PostgreSQL inédit, une URL HTTPS et les paramètres SMTP. Ne jamais le versionner. Lancer `docker compose --profile persistent up --build app`. Le port 8092 reste lié à localhost. Les volumes pg et cvs conservent les données PostgreSQL et les fichiers privés. Placer un proxy HTTPS devant Apache, activer `SESSION_SECURE_COOKIE=true` et sauvegarder les deux volumes. Ne pas utiliser de stockage éphémère pour des candidatures réelles.

Avant de migrer une ancienne installation, sauvegarder les fichiers et la base. Rechercher les doublons de (user_id, offre_id) et les réconcilier avant la contrainte unique. Bloquer l’accès HTTP à storage/cvs sur le serveur. Exécuter `php artisan stagio:private-cvs` puis `php artisan stagio:private-cvs --apply` pour déplacer les anciens fichiers après vérification. Ne pas importer les exports historiques dans la démo.

## Suite du projet

Prévoir des notifications de décision, un historique des changements et une procédure de vérification des entreprises avant une ouverture à des recruteurs réels. La création d’un profil ne certifie pas l’identité de son entreprise.

[Guide d’entretien](docs/INTERVIEW_GUIDE.md) · [Audit initial](PROJECT_AUDIT.md)
