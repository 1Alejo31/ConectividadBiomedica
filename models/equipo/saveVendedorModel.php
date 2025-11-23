<?php
require '../../models/conection/conection.php';

class SaveVendedorModel extends ConectionDb
{

    private $conection;

    public function __construct()
    {
        $this->conection = self::conectionDb();
    }

    public function saveVendedor($vendedorData)
    {
        $conection = $this->conection;
        $response = [];
        session_start();

        if ($conection) {
            try {

                $type = EnCrypt("VENDEDOR");
                $nombre = EnCrypt($vendedorData['nombre']);
                $direccion = EnCrypt($vendedorData['direccion']);
                $telefono = EnCrypt($vendedorData['telefono']);
                $web = EnCrypt($vendedorData['web']);
                $email = EnCrypt($vendedorData['email']);
                $ips = $vendedorData['ips'];
                $usuario = $_SESSION['K_US'];

                $stmt = $conection->prepare("CALL db_conectividad_biomedica.SAVE_VENDEDOR(:V_TYPE, :V_NOMBRE, :V_DIRECCION, :V_TELEFONO, :V_WEB, :V_EMAIL, :V_IPS, :V_USER, @V_CODIGO, @V_RESULTADO)");

                $stmt->bindParam(':V_TYPE', $type);
                $stmt->bindParam(':V_NOMBRE', $nombre);
                $stmt->bindParam(':V_DIRECCION', $direccion);
                $stmt->bindParam(':V_TELEFONO', $telefono);
                $stmt->bindParam(':V_WEB', $web);
                $stmt->bindParam(':V_EMAIL', $email);
                $stmt->bindParam(':V_IPS', $ips);
                $stmt->bindParam(':V_USER', $usuario);

                $stmt->execute();
                $stmt->closeCursor();

                $out = $conection->query("SELECT @V_CODIGO AS codigo, @V_RESULTADO AS resultado")->fetch(PDO::FETCH_ASSOC);

                $response = [
                    "status" => $out['codigo'],
                    "message" => $out['resultado']
                ];
            } catch (PDOException $e) {
                $response = [
                    "status" => "500",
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
