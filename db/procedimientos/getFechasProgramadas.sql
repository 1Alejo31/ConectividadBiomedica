DELIMITER //
CREATE OR REPLACE PROCEDURE u618751335_db_conectivida.GET_FECHAS_PROGRAMADAS (
    IN V_USER VARCHAR(2000),
    IN V_IPS VARCHAR(2000),
    OUT V_CODIGO INT,
    OUT V_RESULTADO VARCHAR(200)
)
BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        SET V_CODIGO = 1;
        SET V_RESULTADO = 'ERROR AL OBTENER LAS FECHAS PROGRAMADAS';
    END;

    SELECT 
        Dcr_Detalle AS ANIO,
        Dcr_Detalle1 AS ENERO,
        Dcr_Detalle2 AS FEBRERO,
        Dcr_Detalle3 AS MARZO,
        Dcr_Detalle4 AS ABRIL,
        Dcr_Detalle5 AS MAYO,
        Dcr_Detalle6 AS JUNIO,
        Dcr_Detalle7 AS JULIO,
        Dcr_Detalle8 AS AGOSTO,
        Dcr_Detalle9 AS SEPTIEMBRE,
        Dcr_Detalle10 AS OCTUBRE,
        Dcr_Detalle11 AS NOVIEMBRE,
        Dcr_Detalle12 AS DICIEMBRE
    FROM u618751335_db_conectivida.tbl_detalle_cronograma
    WHERE Dcr_Detalle13 = V_IPS
    AND Dcr_Usuario_Creacion = V_USER
    AND Dcr_Estatus = 'ACTIVO'
    ORDER BY Dcr_Detalle ASC;

    SET V_CODIGO = 0;
    SET V_RESULTADO = 'FECHAS OBTENIDAS EXITOSAMENTE';
END;

//

DELIMITER ;