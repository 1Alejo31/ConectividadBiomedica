<?php

require '../../models/conection/conection.php';

class SaveUsuarioModel extends ConectionDb
{
    private $conection;

    public function __construct()
    {
        $this->conection = self::conectionDb();
    }

    public function saveUsuario($cedula, $primerNombre, $segundoNombre, $primerApellido, $segundoApellido, $telefono, $celular, $direccion, $tipoFuncionario, $ips)
    {
        $conection = $this->conection;
        $response = [];
        session_start();

        if ($conection) {
            try {
                // Encriptar los datos sensibles
                $cedulaEncriptada = EnCrypt($cedula);
                $primerNombreEncriptado = EnCrypt($primerNombre);
                $segundoNombreEncriptado = !empty($segundoNombre) ? EnCrypt($segundoNombre) : '';
                $primerApellidoEncriptado = EnCrypt($primerApellido);
                $segundoApellidoEncriptado = !empty($segundoApellido) ? EnCrypt($segundoApellido) : '';
                $telefonoEncriptado = !empty($telefono) ? EnCrypt($telefono) : '';
                $celularEncriptado = !empty($celular) ? EnCrypt($celular) : '';
                $direccionEncriptada = !empty($direccion) ? EnCrypt($direccion) : '';
                $tipoFuncionarioEncriptado = EnCrypt($tipoFuncionario);

                $stmt = $conection->prepare("CALL db_conectividad_biomedica.SAVE_USUARIO(:V_CEDULA, :V_PRIMER_NOMBRE, :V_SEGUNDO_NOMBRE, :V_PRIMER_APELLIDO, :V_SEGUNDO_APELLIDO, :V_TELEFONO, :V_CELULAR, :V_DIRECCION, :V_TIPO_FUNCIONARIO, :V_IPS,:V_USER, @V_CODIGO, @V_RESULTADO)");
                
                $stmt->bindParam(':V_CEDULA', $cedulaEncriptada);
                $stmt->bindParam(':V_PRIMER_NOMBRE', $primerNombreEncriptado);
                $stmt->bindParam(':V_SEGUNDO_NOMBRE', $segundoNombreEncriptado);
                $stmt->bindParam(':V_PRIMER_APELLIDO', $primerApellidoEncriptado);
                $stmt->bindParam(':V_SEGUNDO_APELLIDO', $segundoApellidoEncriptado);
                $stmt->bindParam(':V_TELEFONO', $telefonoEncriptado);
                $stmt->bindParam(':V_CELULAR', $celularEncriptado);
                $stmt->bindParam(':V_DIRECCION', $direccionEncriptada);
                $stmt->bindParam(':V_TIPO_FUNCIONARIO', $tipoFuncionarioEncriptado);
                $stmt->bindParam(':V_IPS', $ips);
                $stmt->bindParam(':V_USER', $_SESSION['K_US']);
                
                $stmt->execute();
                $stmt->closeCursor();

                // Recuperar los valores OUT
                $out = $conection->query("SELECT @V_CODIGO AS codigo, @V_RESULTADO AS resultado")->fetch(PDO::FETCH_ASSOC);

                if ($out['codigo'] == 0) {
                    $response = [
                        "status" => $out['codigo'],
                        "message" => $out['resultado']
                    ];
                } else {
                    $response = [
                        "status" => $out['codigo'],
                        "message" => $out['resultado']
                    ];
                }
            } catch (PDOException $e) {
                $response = [
                    "status" => 500,
                    "message" => "Error en base de datos: " . $e->getMessage()
                ];
            }
        } else {
            $response = [
                "status" => "1",
                "message" => "No se pudo establecer conexión con la base de datos"
            ];
        }

        return $response;
    }
}
?>
