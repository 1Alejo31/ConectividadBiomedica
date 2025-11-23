<?php

require '../../models/conection/conection.php';

class GetDetalleEquipoModalModel extends ConectionDb
{
    private $conection;

    public function __construct()
    {
        $this->conection = self::conectionDb();
    }

    public function getDetalleEquipoModal($hvCodigo, $peUsuario)
    {
        $conection = $this->conection;
        $response = [];

        if ($conection) {
            try {
                $stmt = $conection->prepare("CALL db_conectividad_biomedica.GET_DETALLE_EQUIPO_MODAL(:V_HV, :V_PE, @V_CODIGO, @V_RESULTADO)");
                $stmt->bindParam(':V_HV', $hvCodigo);
                $stmt->bindParam(':V_PE', $peUsuario);
                $stmt->execute();

                $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
                $stmt->closeCursor();

                $out = $conection->query("SELECT @V_CODIGO AS codigo, @V_RESULTADO AS resultado")->fetch(PDO::FETCH_ASSOC);

                if ($out['codigo'] == 0) {
                    $datosDesencriptados = [];

                    foreach ($resultado as $item) {
                        $datosDesencriptados[] = [
                            // Información básica del equipo
                            "nombre_equipo" => DeCrypt($item["nombre_equipo"]),
                            "marca" => DeCrypt($item["marca_equipo"]),
                            "modelo" => DeCrypt($item["modelo_equipo"]),
                            "serie" => DeCrypt($item["serie_equipo"]),
                            "inventario" => DeCrypt($item["inventario"]),
                            "clasificacion" => DeCrypt($item["clasificacion_equipo"]),
                            "registro_invima" => DeCrypt($item["invima_equipo"]),
                            "claseIce" => DeCrypt($item["claseIce_equipo"]),
                            
                            // Información técnica
                            "conexion_externa" => DeCrypt($item["conexionEquipos_equipo"]),
                            "accesorios" => DeCrypt($item["accesorios_equipo"]),
                            "fabricante" => DeCrypt($item["fabricante"]),
                            "direccion_fabricante" => DeCrypt($item["direccion_fabricante"]),
                            "telefono_fabricante" => DeCrypt($item["telefono_fabricante"]),
                            "web_fabricante" => DeCrypt($item["web_fabricante"]),
                            "email_fabricante" => DeCrypt($item["correo_fabricante"]),
                            "localizacion" => DeCrypt($item["unidad_funcional"]),
                            
                            // Unidad funcional y servicio
                            "unidad_funcional" => DeCrypt($item["unidad_funcional"]),
                            "servicio" => DeCrypt($item["servicio"]),
                            
                            // Datos de adquisición
                            "FECHA_COMPRA" => DeCrypt($item["FECHA_COMPRA"]),
                            "FECHA_INSTALACION" => DeCrypt($item["FECHA_INSTALACION"]),
                            "COSTO_ADQUISICION" => DeCrypt($item["COSTO_ADQUISICION"]),
                            "VENDEDOR" => DeCrypt($item["vendedor"]),
                            "direccion_vendedor" => DeCrypt($item["direccion_vendedor"]),
                            "telefono_vendedor" => DeCrypt($item["telefono_vendedor"]),
                            "web_vendedor" => DeCrypt($item["web_vendedor"]),
                            "email_vendedor" => DeCrypt($item["correo_vendedor"]),
                            
                            // Garantía y manuales
                            "GARANTIA" => DeCrypt($item["GARANTIA"]),
                            "VENCIMIENTO_GARANTIA" => DeCrypt($item["VENCIMIENTO_GARANTIA"]),
                            "MANUALES" => DeCrypt($item["MANUALES"]),
                            "OTROS" => DeCrypt($item["OTROS"]),
                            "REPUESTOS_STOCK" => DeCrypt($item["REPUESTOS_STOCK"]),
                            
                            // Especificaciones técnicas
                            "voltaje" => DeCrypt($item["voltaje_equipo"]),
                            "corriente" => DeCrypt($item["corriente_equipo"]),
                            "vatios" => DeCrypt($item["vatios_equipo"]),
                            "frecuencia" => DeCrypt($item["frecuencia_equipo"]),
                            "temperatura" => DeCrypt($item["temperatura_equipo"]),
                            "radiacion" => DeCrypt($item["radiacion_equipo"]),
                            "peso" => DeCrypt($item["peso_equipo"]),
                            "presion" => DeCrypt($item["presion_equipo"]),
                            "velocidad" => DeCrypt($item["velocidad_equipo"]),
                            
                            // Datos de la IPS
                            "NOMBRE_IPS" => DeCrypt($item["NOMBRE_IPS"]),
                            "NIT" => DeCrypt($item["NIT"]),
                            "DIRECTION" => DeCrypt($item["DIRECTION"]),
                            "PHONE" => DeCrypt($item["PHONE"]),
                            "MAIL" => DeCrypt($item["MAIL"]),
                            "TIPO_IPS" => DeCrypt($item["TIPO_IPS"])
                        ];
                    }

                    $response = [
                        "status" => $out['codigo'],
                        "message" => $out['resultado'],
                        "datosEquipo" => $datosDesencriptados,
                    ];
                } elseif ($out['codigo'] == 1) {
                    $response = [
                        "status" => $out['codigo'],
                        "message" => $out['resultado'],
                        "datosEquipo" => [],
                    ];
                } else {
                    $response = [
                        "status" => $out['codigo'],
                        "message" => $out['resultado'],
                        "datosEquipo" => [],
                    ];
                }
            } catch (PDOException $e) {
                $response = [
                    "status" => 99,
                    "message" => "Error en la consulta: " . $e->getMessage(),
                    "datosEquipo" => [],
                ];
            }
        } else {
            $response = [
                "status" => 98,
                "message" => "Error de conexión a la base de datos",
                "datosEquipo" => [],
            ];
        }

        return $response;
    }
}
?>