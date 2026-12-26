# ASEC Database

## Récupère les données sur le site ASEC Database 
``` shell
php bin/console asphalt:crawler:asec:code
```
## Transforme les infos JSON en YAML 
``` shell
php bin/console asphalt:crawler:asec:yaml
```
## Extrait les données pour les Patterns Blueprint 
``` shell
php bin/console asphalt:asec:pattern:blueprint
```
## Extrait les données pour les Patterns Cost 
``` shell
php bin/console asphalt:asec:pattern:cost
```
## Extrait les données pour les Patterns Upgrade 
``` shell
php bin/console asphalt:asec:pattern:upgrade
```
## Extrait les données restantes des Voitures 
``` shell
php bin/console asphalt:asec:garage:app
```
``` shell
php bin/console asphalt:asec:garage:blueprint
```
``` shell
php bin/console asphalt:asec:garage:cost
```
``` shell
php bin/console asphalt:asec:garage:rank
```
``` shell
php bin/console asphalt:asec:garage:stat
```
``` shell
php bin/console asphalt:asec:garage:upgrade
```
