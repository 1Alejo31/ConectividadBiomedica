DELIMITER //
CREATE OR REPLACE PROCEDURE u618751335_db_conectivida.SAVE_USUARIO (
    IN V_CEDULA VARCHAR(2000),
    IN V_PRIMER_NOMBRE VARCHAR(2000),
    IN V_SEGUNDO_NOMBRE VARCHAR(2000),
    IN V_PRIMER_APELLIDO VARCHAR(2000),
    IN V_SEGUNDO_APELLIDO VARCHAR(2000),
    IN V_TELEFONO VARCHAR(2000),
    IN V_CELULAR VARCHAR(2000),
    IN V_DIRECCION VARCHAR(2000),
    IN V_TIPO_FUNCIONARIO VARCHAR(2000),
    IN V_IPS VARCHAR(200),
    IN V_USER VARCHAR(2000),
    OUT V_CODIGO INT,
    OUT V_RESULTADO VARCHAR(200)
)
BEGIN
    DECLARE V_CANTIDAD INT;
    DECLARE V_ID_INSERTADO INT;

    -- Verificar si ya existe un usuario con la misma cédula (comparando encriptado)
    SELECT COUNT(*) INTO V_CANTIDAD
    FROM u618751335_db_conectivida.TBL_PERMISOS P
    WHERE P.PE_DOCUMENTO = V_CEDULA
    AND P.PE_ESTATUS = 'ACTIVO';

    IF V_CANTIDAD = 0 THEN
        -- Insertar en tbl_permisos con datos encriptados
        INSERT INTO u618751335_db_conectivida.TBL_PERMISOS (
            PE_NOMBRE,
            PE_SEG_NOMBRE,
            PE_APELLIDO,
            PE_SEG_APELLIDO,
            PE_TIPO_DOCUMENTO,
            PE_DOCUMENTO,
            PE_TELEFONS_FIJO,
            PE_CEL,
            PE_DIRECCION,
            PE_PERMISO,
            PE_USUARIO_CREACION,
            PE_ESTATUS
        )
        VALUES (
            V_PRIMER_NOMBRE,
            IFNULL(V_SEGUNDO_NOMBRE, ''),
            V_PRIMER_APELLIDO,
            IFNULL(V_SEGUNDO_APELLIDO, ''),
            '4151523041514578415178304D443D3D',
            V_CEDULA,
            IFNULL(V_TELEFONO, ''),
            IFNULL(V_CELULAR, ''),
            IFNULL(V_DIRECCION, ''),
            v_IPS,
            V_USER,
            'ACTIVO'
        );

        SET V_ID_INSERTADO = LAST_INSERT_ID();

        -- Insertar en tbl_Credencial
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
            V_CEDULA,
            V_CEDULA,
            '41515A304C6D4435415148304D4748304151483D',
            V_TIPO_FUNCIONARIO,
            '4151523041514578415178304D443D3D',
            V_USER,
            'ACTIVO'
        );

        SET V_CODIGO = 0;
        SET V_RESULTADO = 'USUARIO REGISTRADO EXITOSAMENTE';
    ELSE
        SET V_CODIGO = 1;
        SET V_RESULTADO = 'YA EXISTE UN USUARIO CON LA MISMA CÉDULA';
    END IF;
END;
    //

DELIMITER ;