<?php

require '../../models/conection/conection.php';

class SaveFabricanteModel extends ConectionDb
{
    private $conection;

    public function __construct()
    {
        $this->conection = self::conectionDb();
    }

    public function saveFabricante($nombre, $direccion, $telefono, $web, $email, $ips)
    {
        $conection = $this->conection;

        session_start();
        if ($conection) {
            try {
                $type = EnCrypt("FABRICANTE");
                $nombre = EnCrypt($nombre);
                $direccion = EnCrypt($direccion);
                $telefono = EnCrypt($telefono);
                $web = EnCrypt($web);
                $email = EnCrypt($email);
                
                $stmt = $conection->prepare("CALL db_conectividad_biomedica.SAVE_FABRICANTE(:V_TYPE, :V_NOMBRE, :V_DIRECCION, :V_TELEFONO, :V_WEB, :V_EMAIL, :V_IPS, :V_USER, @V_CODIGO, @V_RESULTADO)");
                
                $stmt->bindParam(':V_TYPE', $type);
                $stmt->bindParam(':V_NOMBRE', $nombre);
                $stmt->bindParam(':V_DIRECCION', $direccion);
                $stmt->bindParam(':V_TELEFONO', $telefono);
                $stmt->bindParam(':V_WEB', $web);
                $stmt->bindParam(':V_EMAIL', $email);
                $stmt->bindParam(':V_IPS', $ips);
                $stmt->bindParam(':V_USER', $_SESSION['K_US']);
                
                $stmt->execute();
                
                $result = $conection->query("SELECT @V_CODIGO as codigo, @V_RESULTADO as resultado");
                $row = $result->fetch(PDO::FETCH_ASSOC);
                
                if ($row['codigo'] == 0) {
                    return [
                        'status' => '0',
                        'message' => $row['resultado']
                    ];
                } else {
                    return [
                        'status' => '1',
                        'message' => $row['resultado']
                    ];
                }
                
            } catch (PDOException $e) {
                return [
                    'status' => '1',
                    'message' => 'Error en la base de datos: ' . $e->getMessage()
                ];
            }
        } else {
            return [
                'status' => '1',
                'message' => 'Error de conexión a la base de datos'
            ];
        }
    }
}
?>