DELIMITER //
    CREATE OR REPLACE PROCEDURE u618751335_db_conectivida.SAVE_NAME_EQUIPO (
        IN V_TYPE VARCHAR(2000),
        IN V_NAME VARCHAR(2000),
        IN V_IPS VARCHAR(2000),
        IN V_USER VARCHAR(2000),
        OUT V_CODIGO INT,
        OUT V_RESULTADO VARCHAR(200)
    )
    BEGIN
        DECLARE V_CANTIDAD INT;

        SELECT COUNT(*) INTO V_CANTIDAD
        FROM u618751335_db_conectivida.tbl_DetalleEquipo S
        WHERE S.De_Detalle = V_TYPE
        AND S.De_Detalle1 = V_NAME
        AND S.De_Detalle2 = V_IPS
        AND S.De_Usuario_Creacion = V_USER
        AND S.De_Estatus = 'ACTIVO';

        IF V_CANTIDAD = 0 THEN
            INSERT INTO u618751335_db_conectivida.tbl_DetalleEquipo (De_Detalle, De_Detalle1, De_Detalle2, De_Usuario_Creacion, De_Estatus)
            VALUES (V_TYPE, V_NAME, V_IPS, V_USER, 'ACTIVO');

            SET V_CODIGO = 0;
            SET V_RESULTADO = 'REGISTRADO EXITOSAMENTE';
        ELSE
            SET V_CODIGO = 1;
            SET V_RESULTADO = 'YA EXISTE ESE NOMBRE REGISTRADO';
        END IF;
    END;
    //

DELIMITER ;