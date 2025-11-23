<?php

require '../../models/conection/conection.php';

class SaveInformeMantenimientoModel extends ConectionDb
{
    private $conection;

    public function __construct()
    {
        $this->conection = self::conectionDb();
    }

    public function saveInformeMantenimiento($equipo, $biomedico, $tiempoEjecucion, $ubicacion, $tipoMantenimiento, $fecha, $procedimiento, $idIps)
    {
        $conection = $this->conection;
        $response = [];
        session_start();
        
        if ($conection) {
            try {
                // Encriptar datos sensibles
                $equipoEncrypted = Encrypt($equipo);
                $biomedicoEncrypted = Encrypt($biomedico);
                $tiempoEjecucionEncrypted = Encrypt($tiempoEjecucion);
                $ubicacionEncrypted = Encrypt($ubicacion);
                $tipoMantenimientoEncrypted = Encrypt($tipoMantenimiento);
                $fechaEncrypted = Encrypt($fecha);
                $procedimientoEncrypted = Encrypt($procedimiento);
                $userEncrypted = $_SESSION['K_US'];

                // Preparar llamada al procedimiento almacenado
                $stmt = $conection->prepare("CALL SAVE_INFORME_MANTENIMIENTO(:V_EQUIPO, :V_BIOMEDICO, :V_TIEMPO_EJECUCION, :V_UBICACION, :V_TIPO_MANTENIMIENTO, :V_FECHA, :V_PROCEDIMIENTO, :V_ID_IPS, :V_USER, @V_STATUS, @V_MESSAGE)");
                
                $stmt->bindParam(':V_EQUIPO', $equipoEncrypted);
                $stmt->bindParam(':V_BIOMEDICO', $biomedicoEncrypted);
                $stmt->bindParam(':V_TIEMPO_EJECUCION', $tiempoEjecucionEncrypted);
                $stmt->bindParam(':V_UBICACION', $ubicacionEncrypted);
                $stmt->bindParam(':V_TIPO_MANTENIMIENTO', $tipoMantenimientoEncrypted);
                $stmt->bindParam(':V_FECHA', $fechaEncrypted);
                $stmt->bindParam(':V_PROCEDIMIENTO', $procedimientoEncrypted);
                $stmt->bindParam(':V_ID_IPS', $idIps);
                $stmt->bindParam(':V_USER', $userEncrypted);

                $stmt->execute();
                $stmt->closeCursor();

                // Obtener parámetros de salida
                $out = $conection->query("SELECT @V_STATUS AS status, @V_MESSAGE AS message")->fetch(PDO::FETCH_ASSOC);

                if ($out['status'] == 0) {
                    $response = [
                        "status" =>  $out['status'],
                        "message" => $out['message']
                    ];
                } else {
                    $response = [
                        "status" => $out['status'],
                        "message" => $out['message']
                    ];
                }
            } catch (Exception $e) {
                $response = [
                    "status" => "1",
                    "message" => "Error: " . $e->getMessage()
                ];
            }
        } else {
            $response = [
                "status" => "1",
                "message" => "Error de conexión a la base de datos"
            ];
        }

        return $response;
    }
}
?>