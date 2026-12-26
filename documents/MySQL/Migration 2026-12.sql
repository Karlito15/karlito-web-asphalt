---
## NAS
SELECT 
setting_brand.`name` AS Brand, 
garage_app.model as Model, 
setting_class.`value` AS Class,
garage_app.stars AS Stars, 
garage_app.`game_update` AS GameUpdate,
## garage_app.car_order AS OrderCar, 
## garage_app.stat_order AS OrderStat, 
garage_app.`level` AS `Level`,
garage_app.`epic` AS Epic, 
garage_app.`evo` AS Evo,
# BLUEPRINT
garage_blueprint.`star1` AS Star1,
garage_blueprint.`star2` AS Star2,
garage_blueprint.`star3` AS Star3,
garage_blueprint.`star4` AS Star4,
garage_blueprint.`star5` AS Star5,
garage_blueprint.`star6` AS Star6,
# STAT CURRENT
garage_stat_actual.`speed` AS CurrentSpeed,
garage_stat_actual.`acceleration` AS CurrentAcceleration,
garage_stat_actual.`handling` AS CurrentHandling,
garage_stat_actual.`nitro` AS CurrentNitro,
# STATUS
garage_status.`unblock` AS Unblock,
garage_status.`to_upgrade` AS ToUpgrade,
garage_status.`evo` AS Evo,
garage_status.`event_class` AS EventClass,
# UPGRADE
garage_upgrade.`speed` AS UpgSpeed,
garage_upgrade.`acceleration` AS UpgAcceleration,
garage_upgrade.`handling` AS UpgHandling,
garage_upgrade.`nitro` AS UpgNitro,
garage_upgrade.`common` AS UpgCommon,
garage_upgrade.`rare` AS UpgRare,
garage_upgrade.`epic` AS UpgEpic
FROM garage_app
LEFT JOIN setting_brand ON setting_brand.id=garage_app.setting_brand_id
LEFT JOIN setting_class ON setting_class.id=garage_app.setting_class_id
LEFT JOIN garage_blueprint ON garage_blueprint.garage_id=garage_app.id
LEFT JOIN garage_stat_actual ON garage_stat_actual.garage_id=garage_app.id
LEFT JOIN garage_status ON garage_status.garage_id=garage_app.id
LEFT JOIN garage_upgrade ON garage_upgrade.garage_id=garage_app.id
ORDER BY Brand ASC, Model ASC
---
## LOCAL
SELECT 
setting_brand.`name` AS Brand, 
garage_app.model as Model, 
garage_app.class AS Class,
garage_app.stars AS Stars, 
garage_app.`game_update` AS GameUpdate,
## garage_app.car_order AS OrderCar, 
## garage_app.stat_order AS OrderStat, 
garage_app.`level` AS `Level`,
garage_app.`epic` AS Epic, 
garage_app.`evo` AS Evo,
# BLUEPRINT
garage_blueprint.`star1` AS Star1,
garage_blueprint.`star2` AS Star2,
garage_blueprint.`star3` AS Star3,
garage_blueprint.`star4` AS Star4,
garage_blueprint.`star5` AS Star5,
garage_blueprint.`star6` AS Star6,
# STAT CURRENT
garage_stat_current.`speed` AS CurrentSpeed,
garage_stat_current.`acceleration` AS CurrentAcceleration,
garage_stat_current.`handling` AS CurrentHandling,
garage_stat_current.`nitro` AS CurrentNitro,
# STATUS
garage_status.`is_need_key` AS NeedKey,
garage_status.`is_unblock` AS Unblock,
garage_status.`is_to_upgrade` AS ToUpgrade,
garage_status.`is_evo` AS Evo,
garage_status.`is_event_class` AS EventClass,
# UPGRADE
garage_upgrade.`speed` AS UpgSpeed,
garage_upgrade.`acceleration` AS UpgAcceleration,
garage_upgrade.`handling` AS UpgHandling,
garage_upgrade.`nitro` AS UpgNitro,
garage_upgrade.`common` AS UpgCommon,
garage_upgrade.`rare` AS UpgRare,
garage_upgrade.`epic` AS UpgEpic
FROM garage_app
LEFT JOIN setting_brand ON setting_brand.id=garage_app.setting_brand_id
LEFT JOIN garage_blueprint ON garage_blueprint.garage_id=garage_app.id
LEFT JOIN garage_stat_current ON garage_stat_current.garage_id=garage_app.id
LEFT JOIN garage_status ON garage_status.garage_id=garage_app.id
LEFT JOIN garage_upgrade ON garage_upgrade.garage_id=garage_app.id
ORDER BY Brand ASC, Model ASC
