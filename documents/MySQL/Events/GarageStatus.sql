### Status
UPDATE `sym-asphalt`.garage_status SET is_unblock = 0 WHERE is_unblock = 1;

UPDATE `sym-asphalt`.garage_status SET is_gold = 0 WHERE is_gold = 1;

SELECT COUNT(is_unblock) AS UNBLOCK FROM `sym-asphalt`.garage_status WHERE is_unblock = 1;

SELECT COUNT(is_need_key) AS NEEDKEY FROM `sym-asphalt`.garage_status WHERE is_need_key = 1;

SELECT garage_app.game_update, garage_app.model, garage_app.class, garage_app.slug
FROM garage_app
LEFT JOIN garage_status ON garage_status.garage_id=garage_app.id
WHERE garage_status.is_unblock = 0
;

SELECT
  (SELECT COUNT(id) FROM garage_app) AS TOTAL,
  (SELECT COUNT(is_need_key) FROM `sym-asphalt`.garage_status WHERE is_need_key = 0) AS NOKEY,
  (SELECT COUNT(is_need_key) FROM `sym-asphalt`.garage_status WHERE is_need_key = 1) AS NEEDKEY,
  (SELECT COUNT(is_unblock) FROM `sym-asphalt`.garage_status WHERE is_unblock = 0) AS BLOCKED,
  (SELECT COUNT(is_unblock) FROM `sym-asphalt`.garage_status WHERE is_unblock = 1) AS UNBLOCKED,
  (SELECT COUNT(is_unblock) FROM `sym-asphalt`.garage_status WHERE is_unblock = 1 AND is_need_key = 1) AS UNBLOCKEDWHITHKEY,
  (SELECT COUNT(is_gold) FROM `sym-asphalt`.garage_status WHERE is_gold) AS GOLD
;

-- -- -- -- -- -- -- -- -- -- -- -- -- -- -- --
