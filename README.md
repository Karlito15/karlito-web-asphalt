# Asphalt 9

## Symfony App for Asphalt Garage Database
 
#### Version : 9.0.3
- Commande Launchers
``` shell
php bin/console asphalt:launcher:event
php bin/console asphalt:launcher:migration:export
php bin/console asphalt:launcher:migration:import
```
- Commande ReOrderGarage
``` shell
php bin/console asphalt:launcher:order:class S
php bin/console asphalt:launcher:order:class A
php bin/console asphalt:launcher:order:class B
php bin/console asphalt:launcher:order:class C
php bin/console asphalt:launcher:order:class D
```
- Dashboard Stats
- Cache Dashboard Stats 

#### Version : 9.0.2
- Active des Events pour le Garage
- Pages Order
- Copie (Marque + Model) au clic sur la Class
- Active Bootstrap Table sur la Page Index du Garage

#### Version : 9.0.1
###### Ajouter uuid à la table GarageApp
``` shell
php bin/console doctrine:migrations:migrate --no-interaction
```

#### Version : 9.0.0
- Nouvelle version avec refonte des tables en BDD.
- Ajout des données grâce au site ASEC

#### Base on : Symfony 8.1.X
#### PHP     : 8.4

#### Charset
``` text
UTF-8
```

[Github](https://github.com/Karlito15/karlito-web-asphalt)
