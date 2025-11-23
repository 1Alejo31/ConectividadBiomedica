<?php

require '../../models/conection/conection.php';

class SaveFechasModel extends ConectionDb
{
    private $conection;

    public function __construct()
    {
        $this->conection = self::conectionDb();
    }

    public function saveFechas($anio, $enero, $febrero, $marzo, $abril, $mayo, $junio, $julio, $agosto, $septiembre, $octubre, $noviembre, $diciembre, $ips)
    {
        $conection = $this->conection;

        session_start();
        if ($conection) {
            try {
                $anio = EnCrypt($anio);
                $enero = EnCrypt($enero);
                $febrero = EnCrypt($febrero);
                $marzo = EnCrypt($marzo);
                $abril = EnCrypt($abril);
                $mayo = EnCrypt($mayo);
                $junio = EnCrypt($junio);
                $julio = EnCrypt($julio);
                $agosto = EnCrypt($agosto);
                $septiembre = EnCrypt($septiembre);
                $octubre = EnCrypt($octubre);
                $noviembre = EnCrypt($noviembre);
                $diciembre = EnCrypt($diciembre);
                
                $stmt = $conection->prepare("CALL db_conectividad_biomedica.SAVE_FECHAS_CRONOGRAMA(:V_ANIO, :V_ENERO, :V_FEBRERO, :V_MARZO, :V_ABRIL, :V_MAYO, :V_JUNIO, :V_JULIO, :V_AGOSTO, :V_SEPTIEMBRE, :V_OCTUBRE, :V_NOVIEMBRE, :V_DICIEMBRE, :V_IPS, :V_USER, @V_CODIGO, @V_RESULTADO)");
                
                $stmt->bindParam(':V_ANIO', $anio);
                $stmt->bindParam(':V_ENERO', $enero);
                $stmt->bindParam(':V_FEBRERO', $febrero);
                $stmt->bindParam(':V_MARZO', $marzo);
                $stmt->bindParam(':V_ABRIL', $abril);
                $stmt->bindParam(':V_MAYO', $mayo);
                $stmt->bindParam(':V_JUNIO', $junio);
                $stmt->bindParam(':V_JULIO', $julio);
                $stmt->bindParam(':V_AGOSTO', $agosto);
                $stmt->bindParam(':V_SEPTIEMBRE', $septiembre);
                $stmt->bindParam(':V_OCTUBRE', $octubre);
                $stmt->bindParam(':V_NOVIEMBRE', $noviembre);
                $stmt->bindParam(':V_DICIEMBRE', $diciembre);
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
                "message" => "Error de conexión a la base de datos"
            ];
        }

        return $responseArray;
    }
}

?>