# to launch the script : sh /volume3/web/Symfony/Karlito-Web/Asphalt/files/bash/permission.sh

#!/bin/bash
clear

# Permission
sudo chmod -R a+rw app/.env.local.php
sudo chmod -R a+rw app/bin/
sudo chmod -R a+rw app/public/
sudo chmod -R a+rw app/vendor/
sudo chmod -R a+rw vars/

sudo chgrp -R http app/public/
