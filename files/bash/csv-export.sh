# to launch the script : sh /volume3/web/Symfony/Karlito-Web/Asphalt/files/bash/csv-export.sh

#!/bin/bash
clear

# Clear Cache (Symfony & Doctrine)
# php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console cache:clear --env dev
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console cache:clear --env prod
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console doctrine:cache:clear-metadata
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console doctrine:cache:clear-query
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console doctrine:cache:clear-result

# Export Commands
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console asphalt:setting:brand:export
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console asphalt:setting:type:export
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console asphalt:setting:task:export
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console asphalt:pattern:blueprint:export
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console asphalt:pattern:cost:export
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console asphalt:pattern:upgrade:export
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console asphalt:race:mode:export
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console asphalt:race:region:export
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console asphalt:race:season:export
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console asphalt:race:time:export
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console asphalt:race:track:export
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console asphalt:app:event:export
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console asphalt:app:inventory:export
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console asphalt:app:mission:export
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console asphalt:app:race:export
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console asphalt:app:garage:export
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console asphalt:garage:status:export
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console asphalt:garage:blueprint:export
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console asphalt:garage:rank:export
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console asphalt:garage:stat:export
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console asphalt:garage:statmax:export
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console asphalt:garage:statmin:export
php84 -d memory_limit=2048M /volume3/web/Symfony/Karlito-Web/Asphalt/app/bin/console asphalt:garage:upgrade:export
