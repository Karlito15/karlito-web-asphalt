# to launch the script : sh /volume3/web/Symfony/Karlito-Web/Asphalt/files/bash/assets.sh

#!/bin/bash
clear

# Clear Cache (Symfony & Doctrine)
# php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console cache:clear --env dev
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console cache:clear --env prod
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console doctrine:cache:clear-metadata
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console doctrine:cache:clear-query
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console doctrine:cache:clear-result

# Assets
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console assets:install public
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console importmap:install
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console importmap:update
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console asset-map:compile
