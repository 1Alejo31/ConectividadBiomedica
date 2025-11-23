DELIMITER //

CREATE OR REPLACE PROCEDURE u618751335_db_conectivida.GET_LIST_EQUIPOS (
    IN V_USER VARCHAR(200),
    OUT V_CODIGO INT,
    OUT V_RESULTADO VARCHAR(200)
)
BEGIN
    DECLARE V_CANTIDAD INT;
    DECLARE V_CS_CODIGO VARCHAR(200);
    DECLARE done INT DEFAULT FALSE;
    
    -- Cursor para iterar sobre las HV
    DECLARE hv_cursor CURSOR FOR 
        SELECT DISTINCT DC_DETALLE as CS_CODIGO
        FROM u618751335_db_conectivida.tbl_detalle_csalud 
        LEFT JOIN u618751335_db_conectivida.tbl_Centro_Salud ON DC_DETALLE5 = CS_CODIGO 
        WHERE DC_DETALLE5 IN (
            SELECT Cs_Codigo 
            FROM tbl_permisos 
            LEFT JOIN u618751335_db_conectivida.tbl_Centro_Salud ON Pe_Documento = Cs_Detalle2 
            WHERE Pe_Codigo = V_USER 
            AND Pe_Estatus = 'ACTIVO' 
            AND Cs_Estatus = 'ACTIVO'
        );
    
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;
    
    -- Crear tabla temporal para almacenar resultados
    CREATE TEMPORARY TABLE IF NOT EXISTS temp_equipos (
        ID_HV VARCHAR(200),
        NOMBRE VARCHAR(500),
        FABRICANTE VARCHAR(500),
        UBICACION VARCHAR(500)
    );
    
    -- Limpiar tabla temporal
    DELETE FROM temp_equipos;
    
    -- Verificar si existen registros
    SELECT COUNT(DISTINCT DC_DETALLE) INTO V_CANTIDAD
    FROM u618751335_db_conectivida.tbl_detalle_csalud 
    LEFT JOIN u618751335_db_conectivida.tbl_Centro_Salud ON DC_DETALLE5 = CS_CODIGO 
    WHERE DC_DETALLE5 IN (
        SELECT Cs_Codigo 
        FROM u618751335_db_conectivida.tbl_permisos 
        LEFT JOIN u618751335_db_conectivida.tbl_Centro_Salud ON Pe_Documento = Cs_Detalle2 
        WHERE Pe_Codigo = V_USER 
        AND Pe_Estatus = 'ACTIVO' 
        AND Cs_Estatus = 'ACTIVO'
    );
    
    IF V_CANTIDAD > 0 THEN
        SET V_CODIGO = 0;
        SET V_RESULTADO = 'CONSULTA EXITOSA';
        
        -- Abrir cursor e iterar
        OPEN hv_cursor;
        
        read_loop: LOOP
            FETCH hv_cursor INTO V_CS_CODIGO;
            IF done THEN
                LEAVE read_loop;
            END IF;
            
            -- Insertar datos en tabla temporal
            INSERT INTO temp_equipos (ID_HV, NOMBRE, FABRICANTE, UBICACION)
            SELECT 
                V_CS_CODIGO as ID_HV,
                COALESCE(
                    (SELECT DE_DETALLE1 
                     FROM u618751335_db_conectivida.tbl_Centro_Salud 
                     LEFT JOIN u618751335_db_conectivida.tbl_detalle_csalud ON CS_CODIGO = DC_DETALLE 
                     LEFT JOIN u618751335_db_conectivida.tbl_detalleequipo ON CS_DETALLE1 = DE_CODIGO 
                     WHERE CS_CODIGO = V_CS_CODIGO 
                     LIMIT 1), 
                    'N/A'
                ) as NOMBRE,
                COALESCE(
                    (SELECT DE_DETALLE1 
                     FROM u618751335_db_conectivida.tbl_Centro_Salud 
                     LEFT JOIN u618751335_db_conectivida.tbl_detalle_csalud ON CS_CODIGO = DC_DETALLE 
                     LEFT JOIN u618751335_db_conectivida.tbl_detalleequipo ON CS_DETALLE3 = DE_CODIGO 
                     WHERE CS_CODIGO = V_CS_CODIGO 
                     LIMIT 1), 
                    'N/A'
                ) as FABRICANTE,
                COALESCE(
                    (SELECT DE_DETALLE1 
                     FROM u618751335_db_conectivida.tbl_Centro_Salud 
                     LEFT JOIN u618751335_db_conectivida.tbl_detalle_csalud ON CS_CODIGO = DC_DETALLE 
                     LEFT JOIN u618751335_db_conectivida.tbl_detalleequipo ON CS_DETALLE4 = DE_CODIGO 
                     WHERE CS_CODIGO = V_CS_CODIGO 
                     LIMIT 1), 
                    'N/A'
                ) as UBICACION;
                
        END LOOP;
        
        CLOSE hv_cursor;
        
        -- Retornar resultados
        SELECT ID_HV, NOMBRE, FABRICANTE, UBICACION 
        FROM temp_equipos
        WHERE NOMBRE != 'N/A' OR FABRICANTE != 'N/A' OR UBICACION != 'N/A';
        
    ELSEIF V_CANTIDAD = 0 THEN
        SET V_CODIGO = 1;
        SET V_RESULTADO = 'SIN REGISTROS';
    END IF;
    
    -- Limpiar tabla temporal
    DROP TEMPORARY TABLE IF EXISTS temp_equipos;
    
END
//

DELIMITER ;