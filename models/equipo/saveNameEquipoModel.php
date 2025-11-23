<?php

require '../../models/conection/conection.php';

class SaveNameEquipoModel extends ConectionDb
{
    private $conection;

    public function __construct()
    {
        $this->conection = self::conectionDb();
    }

    public function saveNameEquipo($nameEquipo, $ips)
    {
        $conection = $this->conection;

        session_start();
        if ($conection) {
            try {
                
                $type = "EQUIPO-NAME";
                $code = EnCrypt($type);
                $nameEquipoEncrypted = EnCrypt($nameEquipo);
                
                $stmt = $conection->prepare("CALL db_conectividad_biomedica.SAVE_NAME_EQUIPO(:V_TYPE, :V_NAME, :V_IPS, :V_USER, @V_CODIGO, @V_RESULTADO)");
                
                $stmt->bindParam(':V_TYPE', $code);
                $stmt->bindParam(':V_NAME', $nameEquipoEncrypted);
                $stmt->bindParam(':V_IPS', $ips);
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