<?php

require '../../models/conection/conection.php';

class SaveIpsModel extends ConectionDb
{
    private $conection;

    public function __construct()
    {
        $this->conection = self::conectionDb();
    }

    public function saveIps($nameIps, $nitIps, $directionIps, $phoneIps, $mailIps, $typeIps)
    {
        $conection = $this->conection;

        session_start();
        if ($conection) {
            try {
                // Encriptar los datos sensibles
                $type = "IPS";
                $code = EnCrypt($type);
                $nameIps = EnCrypt($nameIps);
                $nitIps = EnCrypt($nitIps);
                $directionIps = EnCrypt($directionIps);
                $phoneIps = EnCrypt($phoneIps);
                $mailIps = EnCrypt($mailIps);
                
                $stmt = $conection->prepare("CALL db_conectividad_biomedica.SAVE_IPS(:V_CODE, :V_NAME, :V_NIT, :V_DIRECTION, :V_PHONE, :V_MAIL, :V_TYPE, :V_USER, @V_CODIGO, @V_RESULTADO)");
                
                $stmt->bindParam(':V_CODE', $code);
                $stmt->bindParam(':V_NAME', $nameIps);
                $stmt->bindParam(':V_NIT', $nitIps);
                $stmt->bindParam(':V_DIRECTION', $directionIps);
                $stmt->bindParam(':V_PHONE', $phoneIps);
                $stmt->bindParam(':V_MAIL', $mailIps);
                $stmt->bindParam(':V_TYPE', $typeIps);
                $stmt->bindParam(':V_USER', $_SESSION['K_US']);
                $stmt->execute();

                $query = "SELECT @V_CODIGO AS codigo, @V_RESULTADO AS resultado";
                $out = $conection->query($query)->fetch(PDO::FETCH_ASSOC);

                if ($out['codigo'] == "0") {
                    $responseArray = [
                        "status" => $out['codigo'],
                        "message" => $out['resultado'],
                    ];
                } else if ($out['codigo'] == "1") {
                    $responseArray = [
                        "status" => $out['codigo'],
                        "message" => $out['resultado'],
                    ];
                }
            } catch (PDOException $e) {
                $responseArray = [
                    "status" => 500,
                    "message" => "Error en base de datos: " . $e->getMessage()
                ];
            }
        } else {
            $responseArray = [
                "status" => 500,
                "message" => "Error de conexión"
            ];
        }

        return $responseArray;
    }
}