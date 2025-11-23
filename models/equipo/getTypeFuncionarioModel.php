<?php

require '../../models/conection/conection.php';

class GetTypeFuncionarioModel extends ConectionDb
{
    private $conection;

    public function __construct()
    {
        $this->conection = self::conectionDb();
    }

    public function getTypeFuncionario($idIps)
    {
        $conection = $this->conection;
        $response = [];

        if ($conection) {
            try {
                $stmt = $conection->prepare("CALL db_conectividad_biomedica.GET_TYPE_FUNCIONARIO_LIST(:V_ID_IPS, @V_CODIGO, @V_RESULTADO)");
                $stmt->bindParam(':V_ID_IPS', $idIps);
                $stmt->execute();

                // Primero recuperar el resultado del SELECT del procedimiento
                $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
                $stmt->closeCursor(); // Luego de capturar los resultados, cerramos el cursor

                // Recuperar los valores OUT
                $out = $conection->query("SELECT @V_CODIGO AS codigo, @V_RESULTADO AS resultado")->fetch(PDO::FETCH_ASSOC);

                if ($out['codigo'] == 0) {
                    $tiposDesencriptados = [];

                    foreach ($resultado as $item) {
                        $tiposDesencriptados[] = [
                            "ID" => $item["ID_TIPO"],
                            "NOMBRE" => DeCrypt($item["NOMBRE_TIPO"]),
                        ];
                    }
                    $response = [
                        "status" => $out['codigo'],
                        "message" => $out['resultado'],
                        "tipos" => $tiposDesencriptados,
                    ];
                } elseif ($out['codigo'] == 1) {
                    $response = [
                        "status" => $out['codigo'],
                        "message" => $out['resultado'],
                        "tipos" => [],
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