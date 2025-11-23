DELIMITER //
CREATE OR REPLACE PROCEDURE u618751335_db_conectivida.GET_DETALLE_EQUIPO_MODAL(
    IN V_HV VARCHAR(200),
    IN V_PE VARCHAR(200),
    OUT V_CODIGO INT,
    OUT V_RESULTADO VARCHAR(200)
)
BEGIN
    DECLARE V_CANTIDAD_D INT;
    DECLARE Cs_Codigor INT;

    -- Obtener el código de la IPS basado en V_PE
    SELECT CS_CODIGO INTO Cs_Codigor
    FROM u618751335_db_conectivida.tbl_permisos
    LEFT JOIN u618751335_db_conectivida.tbl_Centro_Salud ON Pe_Documento = Cs_Detalle2
    WHERE Pe_Codigo = V_PE
    AND Pe_Estatus = 'ACTIVO'
    AND Cs_Estatus = 'ACTIVO'
    LIMIT 1;

    -- VALIDAR SI EXISTE EL REGISTRO
    SELECT COUNT(*) INTO V_CANTIDAD_D
    FROM u618751335_db_conectivida.tbl_Centro_Salud
    LEFT JOIN u618751335_db_conectivida.tbl_detalle_csalud ON CS_CODIGO = DC_DETALLE
    WHERE CS_CODIGO = V_HV;

    IF V_CANTIDAD_D > 0 then
    
    SET V_CODIGO = 0;
        SET V_RESULTADO = 'CONSULTA EXITOSA';

        -- CONSULTA PRINCIPAL: Datos completos del equipo
        SELECT
            (SELECT DE_DETALLE1 FROM u618751335_db_conectivida.tbl_detalleequipo WHERE DE_CODIGO = CS_DETALLE1) AS nombre_equipo,
            (SELECT Eq_Detalle1 FROM u618751335_db_conectivida.tbl_Equipo WHERE EQ_CODIGO = V_PE) AS marca_equipo,
            (SELECT Eq_Detalle2 FROM u618751335_db_conectivida.tbl_Equipo WHERE EQ_CODIGO = V_PE) AS modelo_equipo,
            (SELECT Eq_Detalle3 FROM u618751335_db_conectivida.tbl_Equipo WHERE EQ_CODIGO = V_PE) AS serie_equipo,
            (SELECT Eq_Detalle4 FROM u618751335_db_conectivida.tbl_Equipo WHERE EQ_CODIGO = V_PE) AS peso_equipo,
            (SELECT Eq_Detalle5 FROM u618751335_db_conectivida.tbl_Equipo WHERE EQ_CODIGO = V_PE) AS presion_equipo,
            (SELECT Eq_Detalle6 FROM u618751335_db_conectivida.tbl_Equipo WHERE EQ_CODIGO = V_PE) AS velocidad_equipo,
            (SELECT Eq_Detalle7 FROM u618751335_db_conectivida.tbl_Equipo WHERE EQ_CODIGO = V_PE) AS vatios_equipo,
            (SELECT Eq_Detalle8 FROM u618751335_db_conectivida.tbl_Equipo WHERE EQ_CODIGO = V_PE) AS frecuencia_equipo,
            (SELECT Eq_Detalle9 FROM u618751335_db_conectivida.tbl_Equipo WHERE EQ_CODIGO = V_PE) AS clasificacion_equipo,
            (SELECT Eq_Detalle10 FROM u618751335_db_conectivida.tbl_Equipo WHERE EQ_CODIGO = V_PE) AS invima_equipo,



            (SELECT DE_DETALLE2 FROM u618751335_db_conectivida.tbl_DetalleEquipo WHERE De_Detalle = V_PE) AS claseIce_equipo,
            (SELECT DE_DETALLE3 FROM u618751335_db_conectivida.tbl_DetalleEquipo WHERE De_Detalle = V_PE) AS conexionEquipos_equipo,
            (SELECT DE_DETALLE4 FROM u618751335_db_conectivida.tbl_DetalleEquipo WHERE De_Detalle = V_PE) AS accesorios_equipo,
            (SELECT DE_DETALLE5 FROM u618751335_db_conectivida.tbl_DetalleEquipo WHERE De_Detalle = V_PE) AS voltaje_equipo,
            (SELECT DE_DETALLE6 FROM u618751335_db_conectivida.tbl_DetalleEquipo WHERE De_Detalle = V_PE) AS corriente_equipo,
            (SELECT DE_DETALLE7 FROM u618751335_db_conectivida.tbl_DetalleEquipo WHERE De_Detalle = V_PE) AS temperatura_equipo,
            (SELECT DE_DETALLE8 FROM u618751335_db_conectivida.tbl_DetalleEquipo WHERE De_Detalle = V_PE) AS radiacion_equipo,

            CS_DETALLE2 AS inventario,
            (SELECT DE_DETALLE1 FROM u618751335_db_conectivida.tbl_detalleequipo WHERE DE_CODIGO = CS_DETALLE3) AS fabricante,
            (SELECT DE_DETALLE2 FROM u618751335_db_conectivida.tbl_detalleequipo WHERE DE_CODIGO = CS_DETALLE3) AS direccion_fabricante,
            (SELECT DE_DETALLE3 FROM u618751335_db_conectivida.tbl_detalleequipo WHERE DE_CODIGO = CS_DETALLE3) AS telefono_fabricante,
            (SELECT DE_DETALLE4 FROM u618751335_db_conectivida.tbl_detalleequipo WHERE DE_CODIGO = CS_DETALLE3) AS web_fabricante,
            (SELECT DE_DETALLE5 FROM u618751335_db_conectivida.tbl_detalleequipo WHERE DE_CODIGO = CS_DETALLE3) AS correo_fabricante,

            (SELECT DE_DETALLE1 FROM u618751335_db_conectivida.tbl_detalleequipo WHERE DE_CODIGO = CS_DETALLE4) AS unidad_funcional,
            CS_DETALLE5 AS servicio,
            CS_DETALLE6 AS FECHA_COMPRA,
            CS_DETALLE7 AS FECHA_INSTALACION,
            CS_DETALLE8 AS COSTO_ADQUISICION,
            (SELECT DE_DETALLE1 FROM u618751335_db_conectivida.tbl_detalleequipo WHERE DE_CODIGO = CS_DETALLE9) AS vendedor,
            (SELECT DE_DETALLE2 FROM u618751335_db_conectivida.tbl_detalleequipo WHERE DE_CODIGO = CS_DETALLE9) AS direccion_vendedor,
            (SELECT DE_DETALLE3 FROM u618751335_db_conectivida.tbl_detalleequipo WHERE DE_CODIGO = CS_DETALLE9) AS telefono_vendedor,
            (SELECT DE_DETALLE4 FROM u618751335_db_conectivida.tbl_detalleequipo WHERE DE_CODIGO = CS_DETALLE9) AS web_vendedor,
            (SELECT DE_DETALLE5 FROM u618751335_db_conectivida.tbl_detalleequipo WHERE DE_CODIGO = CS_DETALLE9) AS correo_vendedor,
            CS_DETALLE10 AS GARANTIA,
            DC_DETALLE1 AS VENCIMIENTO_GARANTIA,
            DC_DETALLE2 AS MANUALES,
            DC_DETALLE3 AS OTROS,
            DC_DETALLE4 AS REPUESTOS_STOCK,
            (SELECT ips.CS_DETALLE1 FROM u618751335_db_conectivida.tbl_Centro_Salud ips WHERE CS_CODIGO = Cs_Codigor) AS NOMBRE_IPS,
            (SELECT IPS.CS_DETALLE2 FROM u618751335_db_conectivida.tbl_Centro_Salud ips WHERE CS_CODIGO = Cs_Codigor) AS NIT,
            (SELECT IPS.CS_DETALLE3 FROM u618751335_db_conectivida.tbl_Centro_Salud ips WHERE CS_CODIGO = Cs_Codigor) AS DIRECTION,
            (SELECT IPS.CS_DETALLE4 FROM u618751335_db_conectivida.tbl_Centro_Salud ips WHERE CS_CODIGO = Cs_Codigor) AS PHONE,
            (SELECT IPS.CS_DETALLE5 FROM u618751335_db_conectivida.tbl_Centro_Salud ips WHERE CS_CODIGO = Cs_Codigor) AS MAIL,
            (SELECT TIP.DC_DETALLE1 FROM u618751335_db_conectivida.tbl_detalle_csalud TIP LEFT JOIN u618751335_db_conectivida.tbl_Centro_Salud ON CS_DETALLE6 = DC_CODIGO WHERE CS_CODIGO = Cs_Codigo
            ) AS TIPO_IPS
        FROM u618751335_db_conectivida.tbl_Centro_Salud
        LEFT JOIN u618751335_db_conectivida.tbl_detalle_csalud ON CS_CODIGO = DC_DETALLE
        WHERE CS_CODIGO = V_HV;
    ELSEIF V_CANTIDAD_D = 0 THEN
        SET V_CODIGO = 1;
        SET V_RESULTADO = CONCAT('NO SE ENCONTRARON REGISTROS PARA LA HOJA DE VIDA ESPECIFICADA CANTIDAD = ', V_CANTIDAD_D , ' Y EL Cs_Codigor ES = ', Cs_Codigor);
    END IF;

END

//

DELIMITER ;