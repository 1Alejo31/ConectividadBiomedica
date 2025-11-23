<?php

require '../../models/conection/conection.php';

class SaveTypeIpsModel extends ConectionDb
{

    private $conection;

    public function __construct()
    {
        $this->conection = self::conectionDb();
    }

    public function saveTypeIps($typeIps)
    {
        $conection = $this->conection;

        session_start();
        if ($conection) {
            try {
                $type = EnCrypt("TIPO IPS");
                $typeIps = EnCrypt($typeIps);
                $stmt = $conection->prepare("CALL db_conectividad_biomedica.SAVE_DETALLE_IPS(:V_TYPE, :V_NAME, :V_USER, @V_CODIGO, @V_RESULTADO)");
                $stmt->bindParam(':V_TYPE', $type);
                $stmt->bindParam(':V_NAME', $typeIps);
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
