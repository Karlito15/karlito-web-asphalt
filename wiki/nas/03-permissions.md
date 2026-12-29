# NAS 

## Permissions  

### Create Directory
``` shell
mkdir vars
```

### Modify Permissions
``` shell
sudo chmod -R a+rw app/.env.local.php
```
OR
``` shell
sudo chmod -R 0777 app/.env.local.php
```

``` shell
sudo chmod -R a+rw documents/
```
OR
``` shell
sudo chmod -R 0777 documents/
```

``` shell
sudo chmod -R a+rw vars/
```
OR
``` shell
sudo chmod -R 0777 vars/
```

``` shell
sudo chmod -R a+rw app/bin/
```
OR
``` shell
sudo chmod -R 0777 app/bin/
```

``` shell
sudo chmod -R a+rw app/public/
```
OR
``` shell
sudo chmod -R 0777 app/public/
```

``` shell
sudo chmod -R a+rw app/vendor/
```
OR
``` shell
sudo chmod -R 0777 app/vendor/
```

### Modify Groups
``` shell
sudo chgrp -R http app/public/
```
