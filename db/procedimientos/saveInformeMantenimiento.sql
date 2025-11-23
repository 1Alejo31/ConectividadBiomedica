DELIMITER //
CREATE OR REPLACE PROCEDURE u618751335_db_conectivida.SAVE_INFORME_MANTENIMIENTO (
    IN V_EQUIPO VARCHAR(900),
    IN V_BIOMEDICO VARCHAR(900),
    IN V_TIEMPO_EJECUCION VARCHAR(900),
    IN V_UBICACION VARCHAR(900),
    IN V_TIPO_MANTENIMIENTO VARCHAR(900),
    IN V_FECHA VARCHAR(900),
    IN V_PROCEDIMIENTO VARCHAR(900),
    IN V_ID_IPS VARCHAR(255),
    IN V_USER VARCHAR(255),
    OUT V_CODIGO INT,
    OUT V_RESULTADO VARCHAR(255)
)
BEGIN
    DECLARE V_CANTIDAD INT;


        INSERT INTO DB_CONECTIVIDAD_BIOMEDICA.tbl_mantenimiento_informe(
            Im_Detalle,
            Im_Detalle1,
            Im_Detalle2,
            Im_Detalle3,
            Im_Detalle4,
            Im_Detalle5,
            Im_Detalle6,
            Im_Detalle7,
            Im_Detalle8,
            Im_Usuario_Creacion,
            Im_Fecha_Creacion,
            Im_Estatus
        ) VALUES (
            'MANTENIMIENTO',
            V_EQUIPO,
            V_BIOMEDICO,
            V_TIEMPO_EJECUCION,
            V_UBICACION,
            V_TIPO_MANTENIMIENTO,
            V_FECHA,
            V_PROCEDIMIENTO,
            V_ID_IPS,
            V_USER,
            NOW(),
            'ACTIVO'
        );

        SET V_CODIGO = 0;
        SET V_RESULTADO = 'INFORME DE MANTENIMIENTO GUARDADO EXITOSAMENTE';
END
//

DELIMITER ;