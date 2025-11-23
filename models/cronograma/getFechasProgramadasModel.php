<?php

require '../../models/conection/conection.php';

class GetFechasProgramadasModel extends ConectionDb
{
    private $conection;

    public function __construct()
    {
        $this->conection = self::conectionDb();
    }

    public function getFechasProgramadas($ips)
    {
        $conection = $this->conection;
        $response = [];
        session_start();
        
        if ($conection) {
            try {
                $stmt = $conection->prepare("CALL db_conectividad_biomedica.GET_FECHAS_PROGRAMADAS(:V_USER, :V_IPS, @V_CODIGO, @V_RESULTADO)");
                
                $stmt->bindParam(':V_USER', $_SESSION['K_US']);
                $stmt->bindParam(':V_IPS', $ips);
                
                $stmt->execute();
                $fechas = $stmt->fetchAll(PDO::FETCH_ASSOC);
                $stmt->closeCursor();

                $out = $conection->query("SELECT @V_CODIGO AS codigo, @V_RESULTADO AS resultado")->fetch(PDO::FETCH_ASSOC);

                // Desencriptar los datos
                $fechasDesencriptadas = [];
                foreach ($fechas as $fecha) {
                    $fechasDesencriptadas[] = [
                        'ANIO' => DeCrypt($fecha['ANIO']),
                        'ENERO' => DeCrypt($fecha['ENERO']),
                        'FEBRERO' => DeCrypt($fecha['FEBRERO']),
                        'MARZO' => DeCrypt($fecha['MARZO']),
                        'ABRIL' => DeCrypt($fecha['ABRIL']),
                        'MAYO' => DeCrypt($fecha['MAYO']),
                        'JUNIO' => DeCrypt($fecha['JUNIO']),
                        'JULIO' => DeCrypt($fecha['JULIO']),
                        'AGOSTO' => DeCrypt($fecha['AGOSTO']),
                        'SEPTIEMBRE' => DeCrypt($fecha['SEPTIEMBRE']),
                        'OCTUBRE' => DeCrypt($fecha['OCTUBRE']),
                        'NOVIEMBRE' => DeCrypt($fecha['NOVIEMBRE']),
                        'DICIEMBRE' => DeCrypt($fecha['DICIEMBRE'])
                    ];
                }

                $response = [
                    "status" => $out['codigo'],
                    "message" => $out['resultado'],
                    "data" => $fechasDesencriptadas
                ];
            } catch (Exception $e) {
                $response = [
                    "status" => "1",
                    "message" => "Error: " . $e->getMessage(),
                    "data" => []
                ];
            }
        } else {
            $response = [
                "status" => "1",
                "message" => "Error de conexión a la base de datos",
                "data" => []
            ];
        }

        return $response;
    }
}

?>