<?php

require '../../models/conection/conection.php';

class GetProcedimientosModel extends ConectionDb
{
    private $conection;

    public function __construct()
    {
        $this->conection = self::conectionDb();
    }

    public function getProcedimientos($ips)
    {
        $conection = $this->conection;
        $response = [];
        session_start();
        
        if ($conection) {
            try {
                $stmt = $conection->prepare("CALL db_conectividad_biomedica.GET_PROCEDIMIENTOS(:V_USER, :V_IPS, @V_CODIGO, @V_RESULTADO)");
                $stmt->bindParam(':V_USER', $_SESSION['K_US']);
                $stmt->bindParam(':V_IPS', $ips);
                $stmt->execute();

                $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
                $stmt->closeCursor();

                $out = $conection->query("SELECT @V_CODIGO AS codigo, @V_RESULTADO AS resultado")->fetch(PDO::FETCH_ASSOC);

                if ($out['codigo'] == 0) {
                    $procedimientosDesencriptados = [];

                    foreach ($resultado as $item) {
                        $procedimientosDesencriptados[] = [
                            "ID" => $item["ID"],
                            "PROCEDIMIENTO" => DeCrypt($item["PROCEDIMIENTO"]),
                        ];
                    }
                    $response = [
                        "status" => $out['codigo'],
                        "message" => $out['resultado'],
                        "list" => [
                            "procedimientos" => $procedimientosDesencriptados
                        ]
                    ];
                } elseif ($out['codigo'] == 1) {
                    $response = [
                        "status" => $out['codigo'],
                        "message" => $out['resultado'],
                        "list" => [
                            "procedimientos" => []
                        ]
                    ];
                } else {
                    $response = [
                        "status" => "1",
                        "message" => "Error en la ejecución del proceso",
                        "list" => [
                            "procedimientos" => []
                        ]
                    ];
                }
            } catch (Exception $e) {
                $response = [
                    "status" => "1",
                    "message" => "Error: " . $e->getMessage(),
                    "list" => [
                        "procedimientos" => []
                    ]
                ];
            }
        } else {
            $response = [
                "status" => "1",
                "message" => "Error de conexión a la base de datos",
                "list" => [
                    "procedimientos" => []
                ]
            ];
        }

        return $response;
    }
}
?>