DELIMITER //
CREATE OR REPLACE PROCEDURE u618751335_db_conectivida.GET_FUNCIONARIOS_BY_IPS (
    IN V_USER VARCHAR(2000),
    IN V_IPS VARCHAR(2000),
    OUT V_CODIGO INT,
    OUT V_RESULTADO VARCHAR(200)
)
BEGIN
    DECLARE V_CANTIDAD INT;
    
    -- Verificar si existen funcionarios para la IPS
    SELECT COUNT(*) INTO V_CANTIDAD
    FROM u618751335_db_conectivida.TBL_PERMISOS P
    WHERE P.PE_PERMISO = V_IPS
    AND P.PE_ESTATUS = 'ACTIVO';
    
    IF V_CANTIDAD > 0 THEN
        -- Seleccionar funcionarios con nombres concatenados
        SELECT 
            P.PE_CODIGO,
        	Pe_Nombre,
        	Pe_Seg_Nombre,
        	Pe_Apellido,
        	Pe_Seg_Apellido
        FROM u618751335_db_conectivida.TBL_PERMISOS P
        WHERE P.PE_PERMISO = V_IPS
        AND P.PE_ESTATUS = 'ACTIVO'
        ORDER BY P.PE_NOMBRE, P.PE_APELLIDO;
        
        SET V_CODIGO = 0;
        SET V_RESULTADO = 'FUNCIONARIOS ENCONTRADOS EXITOSAMENTE';
    ELSE
        SET V_CODIGO = 1;
        SET V_RESULTADO = 'NO SE ENCONTRARON FUNCIONARIOS PARA ESTA IPS';
    END IF;
END;
//

DELIMITER ;