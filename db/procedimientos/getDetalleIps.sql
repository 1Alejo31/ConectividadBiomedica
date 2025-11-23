DELIMITER //
CREATE OR REPLACE PROCEDURE u618751335_db_conectivida.GET_LIST_IPS (
    IN V_USER VARCHAR(200),
    IN V_DTL VARCHAR(200),
    OUT V_CODIGO INT,
    OUT V_RESULTADO VARCHAR(200)
)
BEGIN
    DECLARE V_CANTIDAD INT;

    -- VALIDAR CANTIDAD DE COINCIDENCIAS
    SELECT COUNT(*) INTO V_CANTIDAD
    FROM u618751335_db_conectivida.tbl_Detalle_Csalud WHERE
    Dc_Usuario_Creacion = V_USER
      AND Dc_Detalle = V_DTL
      AND Dc_Estatus = 'ACTIVO';

    IF V_CANTIDAD > 0 THEN
        SET V_CODIGO = 0;
        SET V_RESULTADO = 'CONSULTA EXITOSA';

        -- RETORNAR DATOS SI LA VALIDACIÓN PASA
        SELECT
            Dc_Codigo AS ID_US,
            Dc_Detalle1 AS NOMBRE
        FROM u618751335_db_conectivida.tbl_Detalle_Csalud
        WHERE
        Dc_Usuario_Creacion = V_USER
        AND Dc_Detalle = V_DTL
        AND Dc_Estatus = 'ACTIVO';

    ELSEIF V_CANTIDAD = 0 THEN
        SET V_CODIGO = 1;
        SET V_RESULTADO = 'SIN REGISTROS';
    END IF;

END

//

DELIMITER ;