### Garage
UPDATE `sym-asphalt-v6`.`garage_app` SET `level`= 0 WHERE `level` !=0;

SELECT `level`, `model`, `stars` FROM `sym-asphalt-v6`.`garage_app` ORDER BY `stars` DESC, `model` ASC;

-- -- -- -- -- -- -- -- -- -- -- -- -- -- -- --

SELECT 
  (SELECT COUNT(is_full_blueprint) FROM garage_progress WHERE is_full_blueprint = 1) AS FullBlueprint,
  (SELECT COUNT(is_to_gold) FROM garage_progress WHERE is_to_gold = 1)  AS IsToGold,
  (SELECT COUNT(is_full_speed) FROM garage_progress WHERE is_full_speed = 1)  AS FullSpeed,
  (SELECT COUNT(is_full_acceleration) FROM garage_progress WHERE is_full_acceleration = 1)  AS FullAccel,
  (SELECT COUNT(is_full_handling) FROM garage_progress WHERE is_full_handling = 1)  AS FullHandling,
  (SELECT COUNT(is_full_nitro) FROM garage_progress WHERE is_full_nitro = 1)  AS FullNitro,
  (SELECT COUNT(is_gold) FROM garage_status WHERE is_gold = 1) AS IsGold
;
