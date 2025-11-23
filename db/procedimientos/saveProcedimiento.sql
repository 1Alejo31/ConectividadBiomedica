DELIMITER //
CREATE OR REPLACE PROCEDURE u618751335_db_conectivida.SAVE_PROCEDIMIENTO (
    IN V_NOMBRE_EQUIPO VARCHAR(2000),
    IN V_PROCEDIMIENTO VARCHAR(2000),
    IN V_IPS VARCHAR(2000),
    IN V_USER VARCHAR(2000),
    OUT V_CODIGO INT,
    OUT V_RESULTADO VARCHAR(200)
)
BEGIN
    DECLARE V_CANTIDAD INT;

    SELECT COUNT(*) INTO V_CANTIDAD
    FROM u618751335_db_conectivida.TBL_ESTANDAR
    WHERE Es_Detalle = 'PROCEDIMIENTO'
    AND Es_Detalle2 = V_NOMBRE_EQUIPO
    AND Es_Detalle3 = V_IPS
    AND Es_Usuario_Creacion = V_USER
    AND Es_Estatus = 'ACTIVO';

    IF V_CANTIDAD = 0 THEN
        INSERT INTO u618751335_db_conectivida.TBL_ESTANDAR (
            Es_Detalle,
            Es_Detalle1,
            Es_Detalle2,
            Es_Detalle3,
            Es_Usuario_Creacion,
            Es_Estatus
        )
        VALUES (
            'PROCEDIMIENTO',
            V_NOMBRE_EQUIPO,
            V_PROCEDIMIENTO,
            V_IPS,
            V_USER,
            'ACTIVO'
        );

        SET V_CODIGO = 0;
        SET V_RESULTADO = 'PROCEDIMIENTO GUARDADO EXITOSAMENTE';
    ELSE
        SET V_CODIGO = 1;
        SET V_RESULTADO = 'YA EXISTE UN PROCEDIMIENTO PARA ESTE EQUIPO E IPS';
    END IF;
END;
    //

DELIMITER ;