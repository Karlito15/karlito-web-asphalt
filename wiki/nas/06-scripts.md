# NAS 

## Scripts  

### Composer Scripts
``` shell
php84 -d memory_limit=2048M /volume3/web/WWW-CDN/composer.phar run-script post-update-cmd
```

### Clear Cache
``` shell
php84 -d memory_limit=2048M bin/console cache:clear --env prod
```

### Install Assets
``` shell
php84 -d memory_limit=2048M bin/console assets:install public
```

### Import Install
``` shell
php84 -d memory_limit=2048M bin/console importmap:install
```

### Assets Compile
``` shell
php84 -d memory_limit=2048M bin/console asset-map:compile
```
