<?php

require '../../models/conection/conection.php';

class SaveCronogramaProcedimientosModel extends ConectionDb
{
    private $conection;

    public function __construct()
    {
        $this->conection = self::conectionDb();
    }

    public function saveCronogramaProcedimientos(
        $procedimiento1, $procedimiento2, $procedimiento3, $procedimiento4, $procedimiento5,
        $procedimiento6, $procedimiento7, $procedimiento8, $procedimiento9, $procedimiento10,
        $fecha, $equipo,$ips
    ) {
        $conection = $this->conection;
        $response = [];
        session_start();
        
        if ($conection) {
            try {
                // Encriptar los procedimientos
                $procedimiento1_encrypted = EnCrypt($procedimiento1);
                $procedimiento2_encrypted = EnCrypt($procedimiento2);
                $procedimiento3_encrypted = EnCrypt($procedimiento3);
                $procedimiento4_encrypted = EnCrypt($procedimiento4);
                $procedimiento5_encrypted = EnCrypt($procedimiento5);
                $procedimiento6_encrypted = EnCrypt($procedimiento6);
                $procedimiento7_encrypted = EnCrypt($procedimiento7);
                $procedimiento8_encrypted = EnCrypt($procedimiento8);
                $procedimiento9_encrypted = EnCrypt($procedimiento9);
                $procedimiento10_encrypted = EnCrypt($procedimiento10);
                $ips_encrypted = EnCrypt($ips);

                $stmt = $conection->prepare("CALL db_conectividad_biomedica.SAVE_CRONOGRAMA_PROCEDIMIENTOS(
                    :V_PROCEDIMIENTO1, :V_PROCEDIMIENTO2, :V_PROCEDIMIENTO3, :V_PROCEDIMIENTO4, :V_PROCEDIMIENTO5,
                    :V_PROCEDIMIENTO6, :V_PROCEDIMIENTO7, :V_PROCEDIMIENTO8, :V_PROCEDIMIENTO9, :V_PROCEDIMIENTO10,
                    :V_FECHA, :V_EQUIPO, :V_IPS, :V_USER, @V_CODIGO, @V_RESULTADO
                )");
                
                $stmt->bindParam(':V_PROCEDIMIENTO1', $procedimiento1_encrypted);
                $stmt->bindParam(':V_PROCEDIMIENTO2', $procedimiento2_encrypted);
                $stmt->bindParam(':V_PROCEDIMIENTO3', $procedimiento3_encrypted);
                $stmt->bindParam(':V_PROCEDIMIENTO4', $procedimiento4_encrypted);
                $stmt->bindParam(':V_PROCEDIMIENTO5', $procedimiento5_encrypted);
                $stmt->bindParam(':V_PROCEDIMIENTO6', $procedimiento6_encrypted);
                $stmt->bindParam(':V_PROCEDIMIENTO7', $procedimiento7_encrypted);
                $stmt->bindParam(':V_PROCEDIMIENTO8', $procedimiento8_encrypted);
                $stmt->bindParam(':V_PROCEDIMIENTO9', $procedimiento9_encrypted);
                $stmt->bindParam(':V_PROCEDIMIENTO10', $procedimiento10_encrypted);
                $stmt->bindParam(':V_FECHA', $fecha);
                $stmt->bindParam(':V_EQUIPO', $equipo);
                $stmt->bindParam(':V_IPS', $ips_encrypted);
                $stmt->bindParam(':V_USER', $_SESSION['K_US']);
                
                $stmt->execute();
                $stmt->closeCursor();

                $out = $conection->query("SELECT @V_CODIGO AS codigo, @V_RESULTADO AS resultado")->fetch(PDO::FETCH_ASSOC);

                $response = [
                    "status" => $out['codigo'],
                    "message" => $out['resultado']
                ];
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