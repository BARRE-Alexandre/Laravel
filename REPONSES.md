TP1:

    Q5 — Premier fichier chargé
    Méthode : ouvert public/index.php.
    Le premier require exécuté à chaque requête, c'est vendor/autoload.php. Il est dans le dossier vendor/, et ce dossier est généré par Composer.
    Petite nuance : juste avant, il y a un require conditionnel sur storage/framework/maintenance.php. Il ne se charge que si le site est en mode maintenance. Ensuite, index.php charge bootstrap/app.php puis appelle $app->handleRequest(Request::capture()).

    Q6 — Routes déclarées au démarrage
    Méthode : ouvert bootstrap/app.php, bloc ->withRouting(...).

    web: routes/web.php : les routes HTTP
    commands: routes/console.php : les commandes Artisan, pas des URL
    health: '/up' : l'URL de santé, à ouvrir sur http://localhost/up. Elle affiche une page « Application up ».

    Q1 — Route d'accueil
    Méthode : ouvert routes/web.php.

    php
    Route::get('/', function () {
        return view('welcome');
    });

    L'URL / (en GET) retourne la vue welcome. Le fichier est wishflix/resources/views/welcome.blade.php.

    Partie B

    Q2 — .env
    APP_ENV=local, DB_CONNECTION=mariadb, SESSION_DRIVER=database.

    Q3 — compose.yaml

    Il y a 2 services : laravel.test (PHP + serveur web) et mariadb.
    La page http://localhost est servie par laravel.test, via le port ${APP_PORT:-80}:80.
    La base est exposée sur le port 3306 de ta machine (${FORWARD_DB_PORT:-3306}:3306).

    Q4 — Migrations
    Il y a 3 fichiers :

    create_users_table : tables users, password_reset_tokens, sessions
    create_cache_table : tables cache, cache_locks
    create_jobs_table : tables jobs, job_batches, failed_jobs

    migrate:status affiche les 3 en Ran (batch 1), donc elles ont bien été exécutées. Laravel a aussi créé la table migrations pour garder ce suivi.

    Q7 — route:list
    Note le nombre exact affiché en bas (« Showing [N] routes »). En général, tu verras :

    GET|HEAD /
    GET|HEAD up : c'est bien l'URL de la Q6
    GET|HEAD storage/{path} (storage.local) : route ajoutée par Laravel 12 pour servir les fichiers du disque local. Selon la version, il peut aussi y avoir un PUT storage/{path}.

    Q8 — config/app.php
    'name' => env('APP_NAME', 'Laravel'),
    La valeur est lue avec la fonction env(). Si APP_NAME est absent du .env, Laravel prend la valeur par défaut, le 2e argument : "Laravel".

    Le .env intervient au démarrage de l'appli (juste après bootstrap/app.php). Laravel le charge, et les fichiers config/*.php le lisent avec env().

    Partie C

    Q9 — Le modèle
    Le seul modèle est app/Models/User.php, qui correspond à la table users. Laravel suit une convention : il met le nom de la classe en snake_case et au pluriel, donc User donne users. On peut forcer un autre nom avec protected $table = '...';.

    Q10 — Le contrôleur inutilisé
    Le fichier est app/Http/Controllers/Controller.php. C'est une classe abstraite de base, dont les futurs contrôleurs hériteront. La route / ne l'utilise pas : elle utilise une closure (fonction anonyme) qui appelle directement view('welcome'). Laravel transforme ensuite cette vue en réponse HTTP.

    Q11 — .gitignore

    .env contient des secrets (APP_KEY, mots de passe de la base) et des réglages propres à ta machine. Il ne doit pas partir sur GitHub.
    .env.example est un modèle sans secrets. Il est versionné pour que les collègues sachent quelles variables remplir.
    vendor/ est lourd et se reconstruit à partir de composer.json et composer.lock. Pas besoin de le versionner.
    Après un clone, la commande à lancer est composer install. Avec Sail et sans PHP en local, on la lance via un conteneur :
    bash
    docker run --rm -u "$(id -u):$(id -g)" -v "$(pwd):/var/www/html" -w /var/www/html laravelsail/php84-composer:latest composer install --ignore-platform-reqs

    Ensuite : cp .env.example .env puis sail artisan key:generate.

    Q12 — public/ seul exposé
    Le serveur web ne peut servir que ce qui est dans public/. Donc .env, config/, vendor/, storage/ et le code source ne sont pas accessibles par URL. Dans un projet « from scratch » où tout est à la racine du site, n'importe qui pourrait télécharger http://site/.env ou config.php, et récupérer les identifiants de la base. Il pourrait aussi appeler directement des scripts internes qui n'étaient pas faits pour ça.

    Bonus
    Commandes : cache:clear vide le cache (il y a aussi config:clear, view:clear, optimize:clear). migrate:status donne l'état des migrations.
    Options de make:controller qui génèrent d'autres fichiers :
    --model (-m) : le modèle
    --requests (-R) : les Form Requests
    --test / --pest : un test
    --resource / --api : un contrôleur avec les méthodes CRUD (ça ne crée pas de fichier en plus)

    Exemple : sail artisan make:controller FilmController --test. Ça crée app/Http/Controllers/FilmController.php et tests/Feature/FilmControllerTest.php. Tu les supprimes ensuite.

    Tinker : config('app.name') affiche la valeur de APP_NAME.
