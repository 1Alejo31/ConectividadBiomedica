<?php

require '../../models/conection/conection.php';

class GetProcedimientoGenericoModel extends ConectionDb
{
    private $conection;

    public function __construct()
    {
        $this->conection = self::conectionDb();
    }

    public function getProcedimientoGenerico()
    {
        $conection = $this->conection;
        $response = [];
        
        if ($conection) {
            try {
                $stmt = $conection->prepare("CALL u618751335_db_conectivida.GET_PROCEDIMIENTO_GENERICO(@V_CODIGO, @V_RESULTADO)");
                $stmt->execute();

                $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
                $stmt->closeCursor();

                $out = $conection->query("SELECT @V_CODIGO AS codigo, @V_RESULTADO AS resultado")->fetch(PDO::FETCH_ASSOC);

                if ($out['codigo'] == 0) {
                    $procedimientosDesencriptados = [];

                    foreach ($resultado as $item) {
                        $procedimientosDesencriptados[] = [
                            "ES_THRE_DETALLE1" => DeCrypt($item["ES_THRE_DETALLE"]),
                            "ES_THRE_DETALLE2" => DeCrypt($item["ES_THRE_DETALLE1"])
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