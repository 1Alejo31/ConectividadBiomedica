DELIMITER //
CREATE OR REPLACE PROCEDURE u618751335_db_conectivida.SAVE_IPS (
    IN V_CODE VARCHAR(2000),
    IN V_NAME VARCHAR(2000),
    IN V_NIT VARCHAR(2000),
    IN V_DIRECTION VARCHAR(2000),
    IN V_PHONE VARCHAR(2000),
    IN V_MAIL VARCHAR(2000),
    IN V_TYPE VARCHAR(2000),
    IN V_USER VARCHAR(2000),
    OUT V_CODIGO INT,
    OUT V_RESULTADO VARCHAR(200)
)
BEGIN
    DECLARE V_CANTIDAD INT;
    DECLARE V_ID_INSERTADO INT;

    SELECT COUNT(*) INTO V_CANTIDAD
    FROM u618751335_db_conectivida.TBL_CENTRO_SALUD S
    WHERE S.CS_DETALLE1 = V_NAME
    AND S.CS_DETALLE2 = V_NIT
    AND S.CS_USUARIO_CREACION = V_USER
    AND S.CS_ESTATUS = 'ACTIVO';

    IF V_CANTIDAD = 0 THEN
        INSERT INTO u618751335_db_conectivida.TBL_CENTRO_SALUD (
            CS_DETALLE,
            CS_DETALLE1,
            CS_DETALLE2,
            CS_DETALLE3,
            CS_DETALLE4,
            CS_DETALLE5,
            CS_DETALLE6,
            CS_USUARIO_CREACION,
            CS_ESTATUS
        )
        VALUES (
            V_CODE,
            V_NAME,
            V_NIT,
            V_DIRECTION,
            V_PHONE,
            V_MAIL,
            V_TYPE,
            V_USER,
            'ACTIVO'
        );

        INSERT INTO u618751335_db_conectivida.TBL_PERMISOS (
            PE_NOMBRE,
            PE_TIPO_DOCUMENTO,
            PE_DOCUMENTO,
            PE_CEL,
            PE_CORREO,
            PE_DIRECCION,
            PE_USUARIO_CREACION,
            PE_ESTATUS
        )
        VALUES (
            V_NAME,
            '2',
            V_NIT,
            V_PHONE,
            V_MAIL,
            V_DIRECTION,
            V_USER,
            'ACTIVO'
        );

        SET V_ID_INSERTADO = LAST_INSERT_ID();

        INSERT INTO u618751335_db_conectivida.TBL_CREDENCIAL(
            CR_EM_CODIGO,
            CR_NOMBRE_USUARIO,
            CR_PASSWORD,
            CR_PERFIL,
            CR_TIPO_USUARIO,
            CR_TIPO_CLIENTE,
            CR_QUIEN_CREACION,
            CR_ESTATUS
        )
        VALUES (
            V_ID_INSERTADO,
            V_NIT,
            V_NIT,
            '41515A304C6D4435415148304D4748304151483D',
            '4151523041514578415178304D443D3D',
            '4151523041514578415178304D443D3D',
            V_USER,
            'ACTIVO'
        );

        SET V_CODIGO = 0;
        SET V_RESULTADO = 'REGISTRO GUARDADO EXITOSAMENTE';
    ELSE
        SET V_CODIGO = 1;
        SET V_RESULTADO = 'YA EXISTE UNA IPS CON LOS MISMOS DATOS';
    END IF;
END;
//

DELIMITER ;