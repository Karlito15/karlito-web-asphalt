# NAS 

## Composer  

### Self Update Composer
``` shell
php84 -d memory_limit=2048M /volume3/web/WWW-CDN/composer.phar self-update
```

### Install
``` shell
php84 -d memory_limit=2048M /volume3/web/WWW-CDN/composer.phar install --no-dev --no-scripts --optimize-autoloader
```

### Update
``` shell
php84 -d memory_limit=2048M /volume3/web/WWW-CDN/composer.phar update --no-dev --no-scripts --optimize-autoloader
```

### Dump Local
``` shell
php84 -d memory_limit=2048M /volume3/web/WWW-CDN/composer.phar dump-env prod
```

### Composer Run Scripts
``` shell
php84 -d memory_limit=2048M /volume3/web/WWW-CDN/composer.phar run-script post-update-cmd
```
