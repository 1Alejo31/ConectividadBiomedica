<?php

require '../../models/conection/conection.php';

class GetFechasCronogramaModel extends ConectionDb
{
    private $conection;

    public function __construct()
    {
        $this->conection = self::conectionDb();
    }

    public function getFechasCronograma($ips)
    {
        $conection = $this->conection;
        $response = [];
        session_start();
        
        if ($conection) {
            try {
                $stmt = $conection->prepare("CALL db_conectividad_biomedica.GET_FECHAS_CRONOGRAMA(:V_USER, :V_IPS, @V_CODIGO, @V_RESULTADO)");
                $stmt->bindParam(':V_USER', $_SESSION['K_US']);
                $stmt->bindParam(':V_IPS', $ips);
                $stmt->execute();

                $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
                $stmt->closeCursor();

                $out = $conection->query("SELECT @V_CODIGO AS codigo, @V_RESULTADO AS resultado")->fetch(PDO::FETCH_ASSOC);

                if ($out['codigo'] == 0) {
                    $fechasDesencriptadas = [];

                    foreach ($resultado as $item) {
                        $fechasDesencriptadas[] = [
                            "ID" => $item["ID"],
                            "ANIO" => DeCrypt($item["ANIO"]),
                        ];
                    }
                    $response = [
                        "status" => $out['codigo'],
                        "message" => $out['resultado'],
                        "list" => [
                            "fechas" => $fechasDesencriptadas
                        ]
                    ];
                } elseif ($out['codigo'] == 1) {
                    $response = [
                        "status" => $out['codigo'],
                        "message" => $out['resultado'],
                        "list" => [
                            "fechas" => []
                        ]
                    ];
                } else {
                    $response = [
                        "status" => "1",
                        "message" => "Error en la ejecución del proceso",
                        "list" => [
                            "fechas" => []
                        ]
                    ];
                }
            } catch (Exception $e) {
                $response = [
                    "status" => "1",
                    "message" => "Error: " . $e->getMessage(),
                    "list" => [
                        "fechas" => []
                    ]
                ];
            }
        } else {
            $response = [
                "status" => "1",
                "message" => "Error de conexión a la base de datos",
                "list" => [
                    "fechas" => []
                ]
            ];
        }

        return $response;
    }
}
?>