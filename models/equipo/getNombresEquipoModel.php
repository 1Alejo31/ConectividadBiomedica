<?php

require '../../models/conection/conection.php';

class GetNombresEquipoModel extends ConectionDb
{

    private $conection;

    public function __construct()
    {
        $this->conection = self::conectionDb();
    }

    public function getNombresEquipo($name, $ipsGet)
    {
        $conection = $this->conection;
        $response = [];
        session_start();

        if ($conection) {
            try {
                $type = EnCrypt($name);
                $stmt = $conection->prepare("CALL db_conectividad_biomedica.GET_LIST_DETAIL_EQUIPOAll(:V_USER, :V_DTL, :V_IPS, @V_CODIGO, @V_RESULTADO)");
                $stmt->bindParam(':V_USER', $_SESSION['K_US']);
                $stmt->bindParam(':V_DTL', $type);
                $stmt->bindParam(':V_IPS', $ipsGet);
                $stmt->execute();

                $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
                $stmt->closeCursor();

                $out = $conection->query("SELECT @V_CODIGO AS codigo, @V_RESULTADO AS resultado")->fetch(PDO::FETCH_ASSOC);

                if ($out['codigo'] == 0) {

                    $equiposDesencriptados = [];

                    foreach ($resultado as $item) {
                        $equiposDesencriptados[] = [
                            "ID" => $item["ID_US"],
                            "NOMBRE" => DeCrypt($item["NOMBRE"]),
                        ];
                    }
                    $response = [
                        "status" => $out['codigo'],
                        "message" => $out['resultado'],
                        "equipos" => $equiposDesencriptados,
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