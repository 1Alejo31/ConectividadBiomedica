<?php

require '../../models/conection/conection.php';

class SaveHojaVidaModel extends ConectionDb
{
    private $conection;

    public function __construct()
    {
        $this->conection = self::conectionDb();
    }

    public function saveHojaVida($nombreEquipo, $inventario, $fabricante, $unidadFuncional, $servicio, $fechaCompra, $fechaInstalacion, $costoAdquisicion, $vendedor, $garantia, $vencimientoGarantia, $manuales, $otros, $repuestosStock, $idIps)
    {
        $conection = $this->conection;

        session_start();
        if ($conection) {
            try {

                $type = EnCrypt('HV');
                $inventarioEnc = EnCrypt($inventario);
                $servicioEnc = EnCrypt($servicio);
                $fechaCompraEnc = EnCrypt($fechaCompra);
                $fechaInstalacionEnc = EnCrypt($fechaInstalacion);
                $costoAdquisicionEnc = EnCrypt($costoAdquisicion);
                $garantiaEnc = EnCrypt($garantia);
                $vencimientoGarantiaEnc = EnCrypt($vencimientoGarantia);
                $manualesEnc = EnCrypt($manuales);
                $otrosEnc = EnCrypt($otros);
                $repuestosStockEnc = EnCrypt($repuestosStock);

                $stmt = $conection->prepare("CALL db_conectividad_biomedica.SAVE_HOJA_VIDA(:V_TYPE, :V_NOMBRE_EQUIPO, :V_INVENTARIO, :V_FABRICANTE, :V_UNIDAD_FUNCIONAL, :V_SERVICIO, :V_FECHA_COMPRA, :V_FECHA_INSTALACION, :V_COSTO_ADQUISICION, :V_VENDEDOR, :V_GARANTIA, :V_VENCIMIENTO_GARANTIA, :V_MANUALES, :V_OTROS, :V_REPUESTOS_STOCK, :V_ID_IPS, :V_USER, @V_CODIGO, @V_RESULTADO)");

                $stmt->bindParam(':V_TYPE', $type);
                $stmt->bindParam(':V_NOMBRE_EQUIPO', $nombreEquipo);
                $stmt->bindParam(':V_INVENTARIO', $inventarioEnc);
                $stmt->bindParam(':V_FABRICANTE', $fabricante);
                $stmt->bindParam(':V_UNIDAD_FUNCIONAL', $unidadFuncional);
                $stmt->bindParam(':V_SERVICIO', $servicioEnc);
                $stmt->bindParam(':V_FECHA_COMPRA', $fechaCompraEnc);
                $stmt->bindParam(':V_FECHA_INSTALACION', $fechaInstalacionEnc);
                $stmt->bindParam(':V_COSTO_ADQUISICION', $costoAdquisicionEnc);
                $stmt->bindParam(':V_VENDEDOR', $vendedor);
                $stmt->bindParam(':V_GARANTIA', $garantiaEnc);
                $stmt->bindParam(':V_VENCIMIENTO_GARANTIA', $vencimientoGarantiaEnc);
                $stmt->bindParam(':V_MANUALES', $manualesEnc);
                $stmt->bindParam(':V_OTROS', $otrosEnc);
                $stmt->bindParam(':V_REPUESTOS_STOCK', $repuestosStockEnc);
                $stmt->bindParam(':V_ID_IPS', $idIps);
                $stmt->bindParam(':V_USER', $_SESSION['K_US']);

                $stmt->execute();

                $stmt2 = $conection->prepare("SELECT @V_CODIGO AS CODIGO, @V_RESULTADO AS RESULTADO");
                $stmt2->execute();
                $result = $stmt2->fetch(PDO::FETCH_ASSOC);

                return [
                    'status' => $result['CODIGO'],
                    'message' => $result['RESULTADO']
                ];
            } catch (PDOException $e) {
                return [
                    'status' => '1',
                    'message' => 'Error en la base de datos: ' . $e->getMessage()
                ];
            }
        } else {
            return [
                'status' => '1',
                'message' => 'Error de conexión a la base de datos'
            ];
        }
    }
}
