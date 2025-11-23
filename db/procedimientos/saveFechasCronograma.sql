DELIMITER //
CREATE OR REPLACE PROCEDURE u618751335_db_conectivida.SAVE_FECHAS_CRONOGRAMA (
    IN V_ANIO VARCHAR(2000),
    IN V_ENERO VARCHAR(2000),
    IN V_FEBRERO VARCHAR(2000),
    IN V_MARZO VARCHAR(2000),
    IN V_ABRIL VARCHAR(2000),
    IN V_MAYO VARCHAR(2000),
    IN V_JUNIO VARCHAR(2000),
    IN V_JULIO VARCHAR(2000),
    IN V_AGOSTO VARCHAR(2000),
    IN V_SEPTIEMBRE VARCHAR(2000),
    IN V_OCTUBRE VARCHAR(2000),
    IN V_NOVIEMBRE VARCHAR(2000),
    IN V_DICIEMBRE VARCHAR(2000),
    IN V_IPS VARCHAR(2000),
    IN V_USER VARCHAR(2000),
    OUT V_CODIGO INT,
    OUT V_RESULTADO VARCHAR(200)
)
BEGIN
    DECLARE V_CANTIDAD INT;

    SELECT COUNT(*) INTO V_CANTIDAD
    FROM u618751335_db_conectivida.tbl_detalle_cronograma  -- Agregar prefijo correcto
    WHERE Dcr_Detalle = V_ANIO
    AND Dcr_Detalle13 = V_IPS 
    AND Dcr_Usuario_Creacion = V_USER
    AND Dcr_Estatus = 'ACTIVO';

    IF V_CANTIDAD = 0 THEN
        INSERT INTO u618751335_db_conectivida.tbl_detalle_cronograma (
            Dcr_Detalle,
            Dcr_Detalle1,
            Dcr_Detalle2,
            Dcr_Detalle3,
            Dcr_Detalle4,
            Dcr_Detalle5,
            Dcr_Detalle6,
            Dcr_Detalle7,
            Dcr_Detalle8,
            Dcr_Detalle9,
            Dcr_Detalle10,
            Dcr_Detalle11,
            Dcr_Detalle12,
            Dcr_Detalle13,
            Dcr_Usuario_Creacion,
            Dcr_Estatus
        )
        VALUES (
            V_ANIO,
            V_ENERO,
            V_FEBRERO,
            V_MARZO,
            V_ABRIL,
            V_MAYO,
            V_JUNIO,
            V_JULIO,
            V_AGOSTO,
            V_SEPTIEMBRE,
            V_OCTUBRE,
            V_NOVIEMBRE,
            V_DICIEMBRE,
            V_IPS,
            V_USER,
            'ACTIVO'
        );

        SET V_CODIGO = 0;
        SET V_RESULTADO = 'FECHAS DEL CRONOGRAMA GUARDADAS EXITOSAMENTE';
    ELSE
        SET V_CODIGO = 1;
        SET V_RESULTADO = 'YA SE ENCUENTRA REGISTRADO UN CRONOGRAMA DE FECHAS PARA ESE AÑO';
    END IF;
END;
//

DELIMITER ;