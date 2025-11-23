<?php

require '../../models/conection/conection.php';

class GetListHvModel extends ConectionDb
{

    private $conection;

    public function __construct()
    {
        $this->conection = self::conectionDb();
    }

    public function getEquipos()
    {
        $conection = $this->conection;
        $response = [];
        session_start();

        if ($conection) {
            try {
                // Cambio del procedimiento a GET_LIST_EQUIPOS
                $stmt = $conection->prepare("CALL db_conectividad_biomedica.GET_LIST_EQUIPOS(:V_USER, @V_CODIGO, @V_RESULTADO)");
                $stmt->bindParam(':V_USER', $_SESSION['K_US']);
                $stmt->execute();

                $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
                $stmt->closeCursor();

                $out = $conection->query("SELECT @V_CODIGO AS codigo, @V_RESULTADO AS resultado")->fetch(PDO::FETCH_ASSOC);

                if ($out['codigo'] == 0) {

                    $equiposDesencriptados = [];

                    foreach ($resultado as $item) {
                        $equiposDesencriptados[] = [
                            "ID" => $item["ID_HV"],
                            "NOMBRE_EQUIPO" => DeCrypt($item["NOMBRE"]),
                            "FABRICANTE" => DeCrypt($item["FABRICANTE"]),
                            "LOCALIZACION" => DeCrypt($item["UBICACION"])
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

    public function getDetalleEquipo($equipoId)
    {
        $conection = $this->conection;
        $response = [];
        session_start();

        if ($conection) {
            try {
                // Procedimiento para obtener detalle completo del equipo
                $stmt = $conection->prepare("CALL db_conectividad_biomedica.GET_DETALLE_EQUIPO(:V_USER, :V_EQUIPO_ID, @V_CODIGO, @V_RESULTADO)");
                $stmt->bindParam(':V_USER', $_SESSION['K_US']);
                $stmt->bindParam(':V_EQUIPO_ID', $equipoId);
                $stmt->execute();

                $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
                $stmt->closeCursor();

                $out = $conection->query("SELECT @V_CODIGO AS codigo, @V_RESULTADO AS resultado")->fetch(PDO::FETCH_ASSOC);

                if ($out['codigo'] == 0 && !empty($resultado)) {
                    $detalle = $resultado[0];
                    $detalleDesencriptado = [
                        "ID" => $detalle["ID_EQUIPO"],
                        "NOMBRE_EQUIPO" => DeCrypt($detalle["NOMBRE_EQUIPO"]),
                        "FABRICANTE" => DeCrypt($detalle["FABRICANTE"]),
                        "LOCALIZACION" => DeCrypt($detalle["LOCALIZACION"]),
                        "MODELO" => DeCrypt($detalle["MODELO"]),
                        "SERIE" => DeCrypt($detalle["SERIE"]),
                        "FECHA_INSTALACION" => $detalle["FECHA_INSTALACION"],
                        "ESTADO" => DeCrypt($detalle["ESTADO"]),
                        "OBSERVACIONES" => DeCrypt($detalle["OBSERVACIONES"]),
                        "FECHA_CREACION" => $detalle["FECHA_CREACION"]
                    ];
                    
                    $response = [
                        "status" => $out['codigo'],
                        "message" => $out['resultado'],
                        "detalle" => $detalleDesencriptado,
                    ];
                } else {
                    $response = [
                        "status" => $out['codigo'],
                        "message" => $out['resultado'],
                        "detalle" => null,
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