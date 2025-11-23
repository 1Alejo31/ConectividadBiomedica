DELIMITER //
CREATE OR REPLACE PROCEDURE u618751335_db_conectivida.SAVE_TYPE_FUNCIONARIO (
    IN V_TYPE_FUNCIONARIO VARCHAR(2000),
    IN V_ID_IPS VARCHAR(2000),
    IN V_USER VARCHAR(2000),
    OUT V_CODIGO INT,
    OUT V_RESULTADO VARCHAR(200)
)
BEGIN
    DECLARE V_CANTIDAD INT;

    SELECT COUNT(*) INTO V_CANTIDAD
    FROM u618751335_db_conectivida.tbl_Estandar
    WHERE Es_Detalle = 'TIPO FUNCIONARIO'
    AND Es_Detalle1 = V_TYPE_FUNCIONARIO
    AND Es_Detalle2 = V_ID_IPS
    AND Es_Estatus = 'ACTIVO';

    IF V_CANTIDAD = 0 THEN
        INSERT INTO u618751335_db_conectivida.tbl_Estandar (
            Es_Detalle,
            Es_Detalle1,
            Es_Detalle2,
            Es_Usuario_Creacion,
            Es_Estatus
        )
        VALUES (
            'TIPO FUNCIONARIO',
            V_TYPE_FUNCIONARIO,
            V_ID_IPS,
            V_USER,
            'ACTIVO'
        );

        SET V_CODIGO = 0;
        SET V_RESULTADO = 'REGISTRO GUARDADO EXITOSAMENTE';
    ELSE
        SET V_CODIGO = 1;
        SET V_RESULTADO = 'YA EXISTE ESE TIPO DE FUNCIONARIO PARA LA IPS SELECCIONADA';
    END IF;
END;
    //

DELIMITER ;