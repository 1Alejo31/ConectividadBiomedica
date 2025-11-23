<?php

require '../../models/conection/conection.php';

class SaveEquipoModel extends ConectionDb
{
    private $conection;

    public function __construct()
    {
        $this->conection = self::conectionDb();
    }

    public function saveEquipo($codeEquipo, $marca, $modelo, $serie, $peso, $presion, $velocidad, $vatios, $frecuencia, $clasificacion, $registroInvima, $claseIce, $conexionOtroEquipo, $accesorios, $voltaje, $corriente, $temperatura, $radiacion, $ips)
    {
        $conection = $this->conection;

        session_start();
        if ($conection) {
            try {
                $marca = EnCrypt($marca);
                $modelo = EnCrypt($modelo);
                $serie = EnCrypt($serie);
                $peso = EnCrypt($peso);
                $presion = EnCrypt($presion);
                $velocidad = EnCrypt($velocidad);
                $vatios = EnCrypt($vatios);
                $frecuencia = EnCrypt($frecuencia);
                $clasificacion = EnCrypt($clasificacion);
                $registroInvima = EnCrypt($registroInvima);
                $claseIce = EnCrypt($claseIce);
                $conexionOtroEquipo = EnCrypt($conexionOtroEquipo);
                $accesorios = EnCrypt($accesorios);
                $voltaje = EnCrypt($voltaje);
                $corriente = EnCrypt($corriente);
                $temperatura = EnCrypt($temperatura);
                $radiacion = EnCrypt($radiacion);
                
                $stmt = $conection->prepare("CALL db_conectividad_biomedica.SAVE_EQUIPO(:V_CODE, :V_MARCA, :V_MODELO, :V_SERIE, :V_PESO, :V_PRESION, :V_VELOCIDAD, :V_VATIOS, :V_FRECUENCIA, :V_CLASIFICACION, :V_REGISTRO_INVIMA, :V_CLASE_ICE, :V_CONEXION_OTRO_EQUIPO, :V_ACCESORIOS, :V_VOLTAJE, :V_CORRIENTE, :V_TEMPERATURA, :V_RADIACION, :V_IPS, :V_USER, @V_CODIGO, @V_RESULTADO)");
                
                $stmt->bindParam(':V_CODE', $codeEquipo);
                $stmt->bindParam(':V_MARCA', $marca);
                $stmt->bindParam(':V_MODELO', $modelo);
                $stmt->bindParam(':V_SERIE', $serie);
                $stmt->bindParam(':V_PESO', $peso);
                $stmt->bindParam(':V_PRESION', $presion);
                $stmt->bindParam(':V_VELOCIDAD', $velocidad);
                $stmt->bindParam(':V_VATIOS', $vatios);
                $stmt->bindParam(':V_FRECUENCIA', $frecuencia);
                $stmt->bindParam(':V_CLASIFICACION', $clasificacion);
                $stmt->bindParam(':V_REGISTRO_INVIMA', $registroInvima);
                $stmt->bindParam(':V_CLASE_ICE', $claseIce);
                $stmt->bindParam(':V_CONEXION_OTRO_EQUIPO', $conexionOtroEquipo);
                $stmt->bindParam(':V_ACCESORIOS', $accesorios);
                $stmt->bindParam(':V_VOLTAJE', $voltaje);
                $stmt->bindParam(':V_CORRIENTE', $corriente);
                $stmt->bindParam(':V_TEMPERATURA', $temperatura);
                $stmt->bindParam(':V_RADIACION', $radiacion);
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
                "message" => "Error de conexión"
            ];
        }

        return $responseArray;
    }
}