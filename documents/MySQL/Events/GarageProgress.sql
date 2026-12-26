### Progress
UPDATE `sym-asphalt-v6`.`garage_progress` SET `is_full_speed`=0 WHERE  `is_full_speed`!=0;
UPDATE `sym-asphalt-v6`.`garage_progress` SET `is_full_acceleration`=0 WHERE  `is_full_acceleration`!=0;
UPDATE `sym-asphalt-v6`.`garage_progress` SET `is_full_handling`=0 WHERE  `is_full_handling`!=0;
UPDATE `sym-asphalt-v6`.`garage_progress` SET `is_full_nitro`=0 WHERE  `is_full_nitro`!=0;
UPDATE `sym-asphalt-v6`.`garage_progress` SET `is_full_upgrade`=0 WHERE  `is_full_upgrade`!=0;
UPDATE `sym-asphalt-v6`.`garage_progress` SET `is_full_common`=0 WHERE  `is_full_common`!=0;
UPDATE `sym-asphalt-v6`.`garage_progress` SET `is_full_rare`=0 WHERE  `is_full_rare`!=0;
UPDATE `sym-asphalt-v6`.`garage_progress` SET `is_full_epic`=0 WHERE  `is_full_epic`!=0;
UPDATE `sym-asphalt-v6`.`garage_progress` SET `is_full_import`=0 WHERE  `is_full_import`!=0;

UPDATE `sym-asphalt-v6`.`garage_progress` SET `is_full_star1`=0 WHERE  `is_full_star1`!=0;
UPDATE `sym-asphalt-v6`.`garage_progress` SET `is_full_star2`=0 WHERE  `is_full_star2`!=0;
UPDATE `sym-asphalt-v6`.`garage_progress` SET `is_full_star3`=0 WHERE  `is_full_star3`!=0;
UPDATE `sym-asphalt-v6`.`garage_progress` SET `is_full_star4`=0 WHERE  `is_full_star4`!=0;
UPDATE `sym-asphalt-v6`.`garage_progress` SET `is_full_star5`=0 WHERE  `is_full_star5`!=0;
UPDATE `sym-asphalt-v6`.`garage_progress` SET `is_full_star6`=0 WHERE  `is_full_star6`!=0;
UPDATE `sym-asphalt-v6`.`garage_progress` SET `is_full_blueprint`=0 WHERE  `is_full_blueprint`!=0;

UPDATE `sym-asphalt-v6`.`garage_progress` SET `is_to_install_speed`=0 WHERE  `is_to_install_speed`!=0;
UPDATE `sym-asphalt-v6`.`garage_progress` SET `is_to_install_acceleration`=0 WHERE  `is_to_install_acceleration`!=0;
UPDATE `sym-asphalt-v6`.`garage_progress` SET `is_to_install_handling`=0 WHERE  `is_to_install_handling`!=0;
UPDATE `sym-asphalt-v6`.`garage_progress` SET `is_to_install_nitro`=0 WHERE  `is_to_install_nitro`!=0;
UPDATE `sym-asphalt-v6`.`garage_progress` SET `is_to_install_upgrade`=0 WHERE  `is_to_install_upgrade`!=0;
UPDATE `sym-asphalt-v6`.`garage_progress` SET `is_to_install_common`=0 WHERE  `is_to_install_common`!=0;
UPDATE `sym-asphalt-v6`.`garage_progress` SET `is_to_install_rare`=0 WHERE  `is_to_install_rare`!=0;
UPDATE `sym-asphalt-v6`.`garage_progress` SET `is_to_install_epic`=0 WHERE  `is_to_install_epic`!=0;
UPDATE `sym-asphalt-v6`.`garage_progress` SET `is_to_install_import`=0 WHERE  `is_to_install_import`!=0;

SELECT
  (SELECT COUNT(id) FROM garage_app) AS TOTAL,
  (SELECT COUNT(is_full_star1) FROM `sym-asphalt-v6`.garage_progress WHERE is_full_star1 = 1) AS STAR1,
  (SELECT COUNT(is_full_star2) FROM `sym-asphalt-v6`.garage_progress WHERE is_full_star2 = 1) AS STAR2,
  (SELECT COUNT(is_full_star3) FROM `sym-asphalt-v6`.garage_progress WHERE is_full_star3 = 1) AS STAR3,
  (SELECT COUNT(is_full_star4) FROM `sym-asphalt-v6`.garage_progress WHERE is_full_star4 = 1) AS STAR4,
  (SELECT COUNT(is_full_star5) FROM `sym-asphalt-v6`.garage_progress WHERE is_full_star5 = 1) AS STAR5,
  (SELECT COUNT(is_full_star6) FROM `sym-asphalt-v6`.garage_progress WHERE is_full_star6 = 1) AS STAR6,
  (SELECT COUNT(is_full_blueprint) FROM `sym-asphalt-v6`.garage_progress WHERE is_full_blueprint = 1) AS FULLBP
;

SELECT
  (SELECT COUNT(id) FROM garage_app) AS TOTAL,
  (SELECT COUNT(is_evo) FROM `sym-asphalt-v6`.garage_status WHERE is_evo = 1) AS ISEVO,
  (SELECT COUNT(is_full_evo) FROM `sym-asphalt-v6`.garage_progress WHERE is_full_evo = 1) AS FULLEVO,
  (SELECT COUNT(is_full_blueprint) FROM `sym-asphalt-v6`.garage_progress WHERE is_full_blueprint = 1) AS FULLBP,
  (SELECT COUNT(is_to_gold) FROM `sym-asphalt-v6`.garage_progress WHERE is_to_gold = 1) AS TO_GOLD
;

SELECT
  (SELECT COUNT(id) FROM garage_app) AS TOTAL,
  (SELECT COUNT(is_full_speed) FROM `sym-asphalt-v6`.garage_progress WHERE is_full_speed = 1) AS SPEED,
  (SELECT COUNT(is_full_acceleration) FROM `sym-asphalt-v6`.garage_progress WHERE is_full_acceleration = 1) AS ACCEL,
  (SELECT COUNT(is_full_handling) FROM `sym-asphalt-v6`.garage_progress WHERE is_full_handling = 1) AS HAND,
  (SELECT COUNT(is_full_nitro) FROM `sym-asphalt-v6`.garage_progress WHERE is_full_nitro = 1) AS NITRO,
  (SELECT COUNT(is_to_install_speed) FROM `sym-asphalt-v6`.garage_progress WHERE is_to_install_speed = 1) AS INSSPEED,
  (SELECT COUNT(is_to_install_acceleration) FROM `sym-asphalt-v6`.garage_progress WHERE is_to_install_acceleration = 1) AS INSACCEL,
  (SELECT COUNT(is_to_install_handling) FROM `sym-asphalt-v6`.garage_progress WHERE is_to_install_handling = 1) AS INSHAND,
  (SELECT COUNT(is_to_install_nitro) FROM `sym-asphalt-v6`.garage_progress WHERE is_to_install_nitro = 1) AS INSNITRO
;

-- -- -- -- -- -- -- -- -- -- -- -- -- -- -- --
