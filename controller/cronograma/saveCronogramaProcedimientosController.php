<?php
require '../../models/cronograma/saveCronogramaProcedimientosModel.php';

class SaveCronogramaProcedimientosController extends SaveCronogramaProcedimientosModel
{

    private $saveCronogramaProcedimientosModel;

    public function __construct()
    {
        $this->saveCronogramaProcedimientosModel = new SaveCronogramaProcedimientosModel();
    }

    public function save(
        $procedimiento1,
        $procedimiento2,
        $procedimiento3,
        $procedimiento4,
        $procedimiento5,
        $procedimiento6,
        $procedimiento7,
        $procedimiento8,
        $procedimiento9,
        $procedimiento10,
        $fecha,
        $equipo,
        $ips
    ) {
        $statusSave = $this->saveCronogramaProcedimientosModel->saveCronogramaProcedimientos(
            $procedimiento1,
            $procedimiento2,
            $procedimiento3,
            $procedimiento4,
            $procedimiento5,
            $procedimiento6,
            $procedimiento7,
            $procedimiento8,
            $procedimiento9,
            $procedimiento10,
            $fecha,
            $equipo,
            $ips
        );

        if (isset($statusSave)) {
            $response = [
                'status' => $statusSave["status"],
                'message' => $statusSave["message"]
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
    $controller = new SaveCronogramaProcedimientosController();
    $data = json_decode(file_get_contents('php://input'), true);

    // Sanitizar datos
    $procedimiento1 = htmlspecialchars($data['procedimiento1'] ?? '', ENT_QUOTES, 'UTF-8');
    $procedimiento2 = htmlspecialchars($data['procedimiento2'] ?? '', ENT_QUOTES, 'UTF-8');
    $procedimiento3 = htmlspecialchars($data['procedimiento3'] ?? '', ENT_QUOTES, 'UTF-8');
    $procedimiento4 = htmlspecialchars($data['procedimiento4'] ?? '', ENT_QUOTES, 'UTF-8');
    $procedimiento5 = htmlspecialchars($data['procedimiento5'] ?? '', ENT_QUOTES, 'UTF-8');
    $procedimiento6 = htmlspecialchars($data['procedimiento6'] ?? '', ENT_QUOTES, 'UTF-8');
    $procedimiento7 = htmlspecialchars($data['procedimiento7'] ?? '', ENT_QUOTES, 'UTF-8');
    $procedimiento8 = htmlspecialchars($data['procedimiento8'] ?? '', ENT_QUOTES, 'UTF-8');
    $procedimiento9 = htmlspecialchars($data['procedimiento9'] ?? '', ENT_QUOTES, 'UTF-8');
    $procedimiento10 = htmlspecialchars($data['procedimiento10'] ?? '', ENT_QUOTES, 'UTF-8');
    $fecha = htmlspecialchars($data['fecha'], ENT_QUOTES, 'UTF-8');
    $equipo = htmlspecialchars($data['equipo'], ENT_QUOTES, 'UTF-8');
    $ips = htmlspecialchars($data['ips'], ENT_QUOTES, 'UTF-8');

    $response = $controller->save(
        $procedimiento1,
        $procedimiento2,
        $procedimiento3,
        $procedimiento4,
        $procedimiento5,
        $procedimiento6,
        $procedimiento7,
        $procedimiento8,
        $procedimiento9,
        $procedimiento10,
        $fecha,
        $equipo,
        $ips
    );

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
