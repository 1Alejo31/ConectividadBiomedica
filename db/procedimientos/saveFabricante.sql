DELIMITER //
CREATE OR REPLACE PROCEDURE u618751335_db_conectivida.SAVE_FABRICANTE (
    IN V_TYPE VARCHAR(2000),
    IN V_NOMBRE VARCHAR(2000),
    IN V_DIRECCION VARCHAR(2000),
    IN V_TELEFONO VARCHAR(2000),
    IN V_WEB VARCHAR(2000),
    IN V_EMAIL VARCHAR(2000),
    IN V_IPS VARCHAR(2000),
    IN V_USER VARCHAR(2000),
    OUT V_CODIGO INT,
    OUT V_RESULTADO VARCHAR(200)
)
BEGIN
    DECLARE V_CANTIDAD INT;

    SELECT COUNT(*) INTO V_CANTIDAD
    FROM u618751335_db_conectivida.TBL_DETALLEEQUIPO
    WHERE DE_DETALLE = V_TYPE
    AND DE_DETALLE1 = V_NOMBRE
    AND DE_DETALLE6 = V_IPS
    AND DE_USUARIO_CREACION = V_USER
    AND DE_ESTATUS = 'ACTIVO';

    IF V_CANTIDAD = 0 THEN

        INSERT INTO u618751335_db_conectivida.TBL_DETALLEEQUIPO (
            DE_DETALLE,
            DE_DETALLE1,
            DE_DETALLE2,
            DE_DETALLE3,
            DE_DETALLE4,
            DE_DETALLE5,
            DE_DETALLE6,
            DE_USUARIO_CREACION,
            DE_ESTATUS
        )
        VALUES (
            V_TYPE,
            V_NOMBRE,
            V_DIRECCION,
            V_TELEFONO,
            V_WEB,
            V_EMAIL,
            V_IPS,
            V_USER,
            'ACTIVO'
        );

        SET V_CODIGO = 0;
        SET V_RESULTADO = 'Fabricante registrado exitosamente';

    ELSE
        SET V_CODIGO = 1;
        SET V_RESULTADO = 'El fabricante ya está registrado con los mismos datos';
    END IF;

END
//

DELIMITER ;