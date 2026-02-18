USE breezedemo2;
DROP PROCEDURE IF EXISTS SP_GetAllUsersPaged;

DELIMITER $$

CREATE PROCEDURE SP_GetAllUsersPaged(
    IN  p_exclude_id INT,
    IN  p_page INT,
    IN  p_per_page INT,
    OUT p_total INT
)
BEGIN
    DECLARE v_offset INT DEFAULT 0;

    IF p_page IS NULL OR p_page < 1 THEN SET p_page = 1; END IF;
    IF p_per_page IS NULL OR p_per_page < 1 THEN SET p_per_page = 10; END IF;

    SET v_offset = (p_page - 1) * p_per_page;

    -- total count (zelfde filter)
    SELECT COUNT(*)
      INTO p_total
      FROM users USRS
     WHERE (p_exclude_id IS NULL OR USRS.id <> p_exclude_id);

    -- page data
    SELECT
        USRS.id,
        USRS.name,
        USRS.email,
        USRS.rolename
    FROM users AS USRS
    WHERE (p_exclude_id IS NULL OR USRS.id <> p_exclude_id)
    ORDER BY USRS.rolename ASC, USRS.id ASC
    LIMIT p_per_page OFFSET v_offset;
END$$

DELIMITER ;
