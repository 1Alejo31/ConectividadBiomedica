<?php

require '../../models/conection/conection.php';

class GetTypeIpsModel extends ConectionDb
{

    private $conection;

    public function __construct()
    {
        $this->conection = self::conectionDb();
    }

    public function getIps()
    {
        $conection = $this->conection;
        $response = [];
        session_start();

        if ($conection) {
            try {
                $type = EnCrypt("TIPO IPS");
                $stmt = $conection->prepare("CALL db_conectividad_biomedica.GET_LIST_IPS(:V_USER, :V_DTL, @V_CODIGO, @V_RESULTADO)");
                $stmt->bindParam(':V_USER', $_SESSION['K_US']);
                $stmt->bindParam(':V_DTL', $type);
                $stmt->execute();

                // Primero recuperar el resultado del SELECT del procedimiento
                $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
                $stmt->closeCursor(); // Luego de capturar los resultados, cerramos el cursor

                // Recuperar los valores OUT
                $out = $conection->query("SELECT @V_CODIGO AS codigo, @V_RESULTADO AS resultado")->fetch(PDO::FETCH_ASSOC);

                if ($out['codigo'] == 0) {

                    $ipsDesencriptadas = [];

                    foreach ($resultado as $item) {
                        $ipsDesencriptadas[] = [
                            "ID" => $item["ID_US"],
                            "NOMBRE" => DeCrypt($item["NOMBRE"]),
                        ];
                    }
                    $response = [
                        "status" => $out['codigo'],
                        "message" => $out['resultado'],
                        "ips" => $ipsDesencriptadas,
                    ];
                } elseif ($out['codigo'] == 1) {
                    $response = [
                        "status" => $out['codigo'],
                        "message" => $out['resultado'],
                        "ips" => [],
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
