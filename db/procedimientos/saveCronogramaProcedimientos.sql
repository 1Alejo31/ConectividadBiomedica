DELIMITER //
CREATE OR REPLACE PROCEDURE u618751335_db_conectivida.SAVE_CRONOGRAMA_PROCEDIMIENTOS (
    IN V_PROCEDIMIENTO1 VARCHAR(2000),
    IN V_PROCEDIMIENTO2 VARCHAR(2000),
    IN V_PROCEDIMIENTO3 VARCHAR(2000),
    IN V_PROCEDIMIENTO4 VARCHAR(2000),
    IN V_PROCEDIMIENTO5 VARCHAR(2000),
    IN V_PROCEDIMIENTO6 VARCHAR(2000),
    IN V_PROCEDIMIENTO7 VARCHAR(2000),
    IN V_PROCEDIMIENTO8 VARCHAR(2000),
    IN V_PROCEDIMIENTO9 VARCHAR(2000),
    IN V_PROCEDIMIENTO10 VARCHAR(2000),
    IN V_FECHA VARCHAR(200),
    IN V_EQUIPO VARCHAR(200),
    IN V_IPS VARCHAR(200),
    IN V_USER VARCHAR(200),
    OUT V_CODIGO INT,
    OUT V_RESULTADO VARCHAR(200)
)
BEGIN
    DECLARE V_CANTIDAD INT;
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        SET V_CODIGO = 1;
        SET V_RESULTADO = 'ERROR AL GUARDAR LOS PROCEDIMIENTOS DEL CRONOGRAMA';
    END;

    -- Verificar si ya existe un registro para este usuario e IPS
    SELECT COUNT(*) INTO V_CANTIDAD
    FROM u618751335_db_conectivida.tbl_Cronograma
    WHERE Cr_Detalle = 'PROCEDIMIENTOS'
    and Cr_Detalle11 = V_FECHA
    AND Cr_Detalle13 = V_IPS
    AND Cr_Usuario_Creacion = V_USER
    AND Cr_Estatus = 'ACTIVO';

    IF V_CANTIDAD = 0 THEN
        -- Insertar nuevo registro
        INSERT INTO u618751335_db_conectivida.tbl_Cronograma (
            Cr_Detalle,
            Cr_Detalle1,
            Cr_Detalle2,
            Cr_Detalle3,
            Cr_Detalle4,
            Cr_Detalle5,
            Cr_Detalle6,
            Cr_Detalle7,
            Cr_Detalle8,
            Cr_Detalle9,
            Cr_Detalle10,
            Cr_Detalle11,
            Cr_Detalle12,
            Cr_Detalle13,
            Cr_Usuario_Creacion,
            Cr_Estatus
        )
        VALUES (
            'PROCEDIMIENTOS',
            V_PROCEDIMIENTO1,
            V_PROCEDIMIENTO2,
            V_PROCEDIMIENTO3,
            V_PROCEDIMIENTO4,
            V_PROCEDIMIENTO5,
            V_PROCEDIMIENTO6,
            V_PROCEDIMIENTO7,
            V_PROCEDIMIENTO8,
            V_PROCEDIMIENTO9,
            V_PROCEDIMIENTO10,
            V_FECHA,
            V_EQUIPO,
            V_IPS,
            V_USER,
            'ACTIVO'
        );

        SET V_CODIGO = 0;
        SET V_RESULTADO = 'PROCEDIMIENTOS DEL CRONOGRAMA GUARDADOS EXITOSAMENTE';
    ELSE
        SET V_CODIGO = 1;
        SET V_RESULTADO = 'PROCEDIMIENTOS DEL CRONOGRAMA YA EXISTE';
    END IF;
END;
//

DELIMITER ;