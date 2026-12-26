# NAS  

#### Connect to NAS
``` shell
ssh gian@NASako -p 57995
```

#### XXX
``` shell
cd /volume3/web/Symfony/Karlito-Web/Asphalt/
```

#### XXX
``` shell
git status
```

#### XXX
``` shell
git add -A
```

#### XXX
``` shell
git commit -m "Commit Before Update"
```

#### Update Repo
``` shell
git pull origin main --no-rebase
```

#### XXX
``` shell
git add -A
```

#### XXX
``` shell
git commit -m "Merge Commit"
```

#### XXX
``` shell
cd app/
```

## Composer
``` shell
php84 -d memory_limit=2048M /volume3/web/WWW-CDN/composer.phar update --no-dev --no-scripts
```

## Clear Cache (Symfony & Doctrine)
``` shell
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console cache:clear --env prod
```
``` shell
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console doctrine:cache:clear-metadata
```
``` shell
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console doctrine:cache:clear-query
```
``` shell
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console doctrine:cache:clear-result
```

## Assets
``` shell
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console assets:install public
```
``` shell
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console importmap:install
```
``` shell
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console importmap:update
```
``` shell
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console asset-map:compile
```

## A9 :: Commands
#### XXX
``` shell
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console asphalt:cron:garage
```
#### XXX
``` shell
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console asphalt:cron:setting
```
#### XXX
``` shell
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console asphalt:cron:statistical
```
#### Export CSV
``` shell
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console asphalt:csv:migration export
```
