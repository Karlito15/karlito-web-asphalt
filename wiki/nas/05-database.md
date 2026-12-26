# NAS 

## Database  

### Drop
``` shell
php84 -d memory_limit=2048M bin/console doctrine:database:drop --force --if-exists
```

### Create
``` shell
php84 -d memory_limit=2048M bin/console doctrine:database:create --if-not-exists
```

### Migration
``` shell
php84 -d memory_limit=2048M bin/console doctrine:migrations:migrate --no-interaction
```

``` shell
php84 -d memory_limit=2048M bin/console doctrine:migrations:migrate prev --no-interaction
```
