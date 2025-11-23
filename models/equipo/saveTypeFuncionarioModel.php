<?php

require '../../models/conection/conection.php';

class SaveTypeFuncionarioModel extends ConectionDb
{
    private $conection;

    public function __construct()
    {
        $this->conection = self::conectionDb();
    }

    public function saveTypeFuncionario($typeFuncionario, $idIps)
    {
        $conection = $this->conection;

        session_start();
        if ($conection) {
            try {
                $typeFuncionarioEncrypted = EnCrypt($typeFuncionario);
                
                $stmt = $conection->prepare("CALL db_conectividad_biomedica.SAVE_TYPE_FUNCIONARIO(:V_TYPE_FUNCIONARIO, :V_ID_IPS, :V_USER, @V_CODIGO, @V_RESULTADO)");
                
                $stmt->bindParam(':V_TYPE_FUNCIONARIO', $typeFuncionarioEncrypted);
                $stmt->bindParam(':V_ID_IPS', $idIps);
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
                "message" => "Error de conexión a la base de datos"
            ];
        }

        return $responseArray;
    }
}

?>