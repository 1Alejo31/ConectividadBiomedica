DELIMITER //
CREATE OR REPLACE PROCEDURE u618751335_db_conectivida.GET_LIST_DETAIL_EQUIPO_HV (
    IN V_USER VARCHAR(2000),
    IN V_DTL VARCHAR(2000),
    IN V_IPS VARCHAR(2000),
    OUT V_CODIGO INT,
    OUT V_RESULTADO VARCHAR(200)
)
BEGIN
    DECLARE V_CANTIDAD INT;
    -- Contar registros que coincidan con los criterios
    SELECT COUNT(*) INTO V_CANTIDAD
    FROM u618751335_db_conectivida.TBL_DETALLEEQUIPO
        LEFT JOIN u618751335_db_conectivida.TBL_EQUIPO 
            ON EQ_DETALLE = DE_CODIGO
        LEFT JOIN u618751335_db_conectivida.tbl_centro_salud 
            ON CS_DETALLE1 = DE_CODIGO
    WHERE DE_USUARIO_CREACION = V_USER
        AND DE_DETALLE2 = V_IPS
        AND DE_DETALLE = V_DTL
        AND EQ_DETALLE = DE_CODIGO
        AND CS_DETALLE1 = DE_CODIGO
        AND DE_ESTATUS = 'ACTIVO';
        
    -- Evaluar resultado de la consulta
    IF V_CANTIDAD > 0 THEN
        SET V_CODIGO = 0;
        SET V_RESULTADO = 'CONSULTA EXITOSA';

        -- Retornar los datos encontrados
        SELECT 
            DE_CODIGO AS ID_US,
            DE_DETALLE1 AS NOMBRE
        FROM u618751335_db_conectivida.TBL_DETALLEEQUIPO
            LEFT JOIN u618751335_db_conectivida.TBL_EQUIPO 
                ON EQ_DETALLE = DE_CODIGO
            LEFT JOIN u618751335_db_conectivida.tbl_centro_salud 
                ON CS_DETALLE1 = DE_CODIGO
        WHERE DE_USUARIO_CREACION = V_USER
            AND DE_DETALLE2 = V_IPS
            AND DE_DETALLE = V_DTL
            AND EQ_DETALLE = DE_CODIGO
            AND CS_DETALLE1 = DE_CODIGO
            AND DE_ESTATUS = 'ACTIVO';

    ELSEIF V_CANTIDAD = 0 THEN
        SET V_CODIGO = 1;
        SET V_RESULTADO = 'SIN REGISTROS';
    END IF;
END;


//

DELIMITER ;