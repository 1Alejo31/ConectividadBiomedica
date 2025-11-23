<?php
require '../../models/equipo/saveHojaVidaModel.php';

class SaveHojaVidaController extends SaveHojaVidaModel
{

    private $saveHojaVidaModel;

    public function __construct()
    {
        $this->saveHojaVidaModel = new SaveHojaVidaModel();
    }

    public function save($nombreEquipo, $inventario, $fabricante, $unidadFuncional, $servicio, $fechaCompra, $fechaInstalacion, $costoAdquisicion, $vendedor, $garantia, $vencimientoGarantia, $manuales, $otros, $repuestosStock, $idIps)
    {

        $statusSave = $this->saveHojaVidaModel->saveHojaVida(
            $nombreEquipo,
            $inventario,
            $fabricante,
            $unidadFuncional,
            $servicio,
            $fechaCompra,
            $fechaInstalacion,
            $costoAdquisicion,
            $vendedor,
            $garantia,
            $vencimientoGarantia,
            $manuales,
            $otros,
            $repuestosStock,
            $idIps
        );

        if (isset($statusSave)) {
            $response = [
                'status' => $statusSave['status'],
                'message' => $statusSave['message']
            ];

            return $response;
        } else {
            $response = [
                'status' => '1',
                'message' => 'Error en la ejecución del proceso'
            ];
            return $response;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new SaveHojaVidaController();
    $data = json_decode(file_get_contents('php://input'), true);

    // Sanitizar todos los datos de entrada
    $nombreEquipo = htmlspecialchars($data['nombreEquipo'], ENT_QUOTES, 'UTF-8');
    $inventario = htmlspecialchars($data['inventario'], ENT_QUOTES, 'UTF-8');
    $fabricante = htmlspecialchars($data['fabricante'], ENT_QUOTES, 'UTF-8');
    $unidadFuncional = htmlspecialchars($data['unidadFuncional'], ENT_QUOTES, 'UTF-8');
    $servicio = htmlspecialchars($data['servicio'], ENT_QUOTES, 'UTF-8');
    $fechaCompra = htmlspecialchars($data['fechaCompra'], ENT_QUOTES, 'UTF-8');
    $fechaInstalacion = htmlspecialchars($data['fechaInstalacion'], ENT_QUOTES, 'UTF-8');
    $costoAdquisicion = htmlspecialchars($data['costoAdquisicion'], ENT_QUOTES, 'UTF-8');
    $vendedor = htmlspecialchars($data['vendedor'], ENT_QUOTES, 'UTF-8');
    $garantia = htmlspecialchars($data['garantia'], ENT_QUOTES, 'UTF-8');
    $vencimientoGarantia = htmlspecialchars($data['vencimientoGarantia'], ENT_QUOTES, 'UTF-8');
    $manuales = htmlspecialchars($data['manuales'], ENT_QUOTES, 'UTF-8');
    $otros = htmlspecialchars($data['otros'], ENT_QUOTES, 'UTF-8');
    $repuestosStock = htmlspecialchars($data['repuestosStock'], ENT_QUOTES, 'UTF-8');
    $idIps = htmlspecialchars($data['idIps'], ENT_QUOTES, 'UTF-8');

    $response = $controller->save(
        $nombreEquipo,
        $inventario,
        $fabricante,
        $unidadFuncional,
        $servicio,
        $fechaCompra,
        $fechaInstalacion,
        $costoAdquisicion,
        $vendedor,
        $garantia,
        $vencimientoGarantia,
        $manuales,
        $otros,
        $repuestosStock,
        $idIps
    );

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
