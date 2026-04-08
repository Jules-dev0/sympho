# CMS DISII sous Symfony 7

CMS complet realise avec Symfony 7.4, Doctrine et EasyAdmin pour gerer:

- les utilisateurs et roles (`ROLE_ADMIN`, `ROLE_REDACTEUR`, `ROLE_USER`)
- les pages avec arborescence, meta-description et galerie associee
- les articles avec categories, tags, moderation et commentaires
- les galeries photo et uploads d images

## Demarrage local

1. Installer les dependances

```bash
composer install
```

2. Configurer la connexion a la base

Le depot contient une valeur generique dans `.env`. Pour MAMP en local, creer ou conserver `.env.local` avec par exemple:

```env
mysql://root:root@127.0.0.1:3306/sympho_cms?serverVersion=8.0.35&charset=utf8mb4
```

`.env.local` est ignore par Git et ne doit pas etre pousse.

3. Creer la base puis charger le schema et les fixtures

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate -n
php bin/console doctrine:fixtures:load -n
```

4. Lancer le serveur Symfony ou votre serveur web local

```bash
symfony server:start
```

## Comptes de demonstration

- `admin@example.com` / `Admin123!`
- `redacteur@example.com` / `Redacteur123!`
- `lecteur@example.com` / `Lecteur123!`

## Acces rapide pour le jury

Si le projet est ouvert avec MAMP dans `htdocs`, l'application est accessible sur:

- `http://localhost/sympho/`
- ou `http://localhost:8888/sympho/` selon la configuration MAMP

Le projet redirige automatiquement vers `public/`.

Pour une evaluation locale depuis le depot:

```bash
composer install
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate -n
php bin/console doctrine:fixtures:load -n
```

## Sauvegarde

Une commande de sauvegarde SQL est fournie:

```bash
php bin/console app:backup:database
```

Les exports sont places dans `var/backups/`.

Exemple de planification cron:

```cron
0 2 * * * /usr/bin/php /chemin/vers/le-projet/bin/console app:backup:database
```

## Deploiement

- definir `APP_ENV=prod`
- adapter `DATABASE_URL`
- executer `composer install --no-dev --optimize-autoloader`
- lancer `php bin/console doctrine:migrations:migrate -n`
- vider le cache prod si necessaire
