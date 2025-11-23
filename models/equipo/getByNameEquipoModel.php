<?php

require '../../models/conection/conection.php';

class GetByNameEquipoModel extends ConectionDb
{
    private $conection;

    public function __construct()
    {
        $this->conection = self::conectionDb();
    }

    public function getByNameEquipo($nombreEquipo)
    {
        $conection = $this->conection;
        $response = [];

        if ($conection) {
            try {
                $stmt = $conection->prepare("CALL u618751335_db_conectivida.GET_BY_NAME_EQUIPO(:V_NAME, @V_CODIGO, @V_RESULTADO)");
                $stmt->bindParam(':V_NAME', $nombreEquipo);
                $stmt->execute();

                // Primero recuperar el resultado del SELECT del procedimiento
                $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
                $stmt->closeCursor(); // Luego de capturar los resultados, cerramos el cursor

                // Recuperar los valores OUT
                $out = $conection->query("SELECT @V_CODIGO AS codigo, @V_RESULTADO AS resultado")->fetch(PDO::FETCH_ASSOC);

                if ($out['codigo'] == 0) {
                    $equiposData = [];

                    foreach ($resultado as $item) {
                        $equiposData[] = [
                            "ES_THRE_DETALLE1" => $item["ES_THRE_DETALLE1"],
                            "ES_THRE_DETALLE2" => $item["ES_THRE_DETALLE2"],
                            "ES_THRE_DETALLE3" => $item["ES_THRE_DETALLE3"],
                            "ES_THRE_DETALLE4" => $item["ES_THRE_DETALLE4"],
                            "ES_THRE_DETALLE5" => $item["ES_THRE_DETALLE5"],
                            "ES_THRE_DETALLE6" => $item["ES_THRE_DETALLE6"],
                            "ES_THRE_DETALLE7" => $item["ES_THRE_DETALLE7"],
                            "ES_THRE_DETALLE8" => $item["ES_THRE_DETALLE8"],
                            "ES_THRE_DETALLE9" => $item["ES_THRE_DETALLE9"],
                            "ES_THRE_DETALLE10" => $item["ES_THRE_DETALLE10"],
                            "ES_THRE_DETALLE11" => $item["ES_THRE_DETALLE11"],
                            "ES_THRE_DETALLE12" => $item["ES_THRE_DETALLE12"],
                            "ES_THRE_DETALLE13" => $item["ES_THRE_DETALLE13"],
                            "ES_THRE_DETALLE14" => $item["ES_THRE_DETALLE14"],
                            "ES_THRE_DETALLE15" => $item["ES_THRE_DETALLE15"],
                            "ES_THRE_DETALLE16" => $item["ES_THRE_DETALLE16"],
                            "ES_THRE_DETALLE17" => $item["ES_THRE_DETALLE17"],
                            "ES_THRE_DETALLE18" => $item["ES_THRE_DETALLE18"]
                        ];
                    }
                    $response = [
                        "status" => $out['codigo'],
                        "message" => $out['resultado'],
                        "equipos" => $equiposData,
                    ];
                } elseif ($out['codigo'] == 1) {
                    $response = [
                        "status" => $out['codigo'],
                        "message" => $out['resultado'],
                        "equipos" => [],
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
?>