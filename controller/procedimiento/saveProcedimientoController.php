<?php
require '../../models/procedimiento/saveProcedimientoModel.php';

class SaveProcedimientoController extends SaveProcedimientoModel{

    private $saveProcedimientoModel;

    public function __construct()
    {
        $this->saveProcedimientoModel = new SaveProcedimientoModel();
    }

    public function save($nombreEquipo, $procedimiento, $ips){

        $statusSave = $this->saveProcedimientoModel->saveProcedimiento($nombreEquipo, $procedimiento, $ips);
        if(isset($statusSave)){
            $response = [
                'status' => $statusSave["status"],
                'message' => $statusSave["message"]
            ];

            return $response;
            
        }else{
            $response = [
                'status' => '1',
                'message' => 'Error en la ejecución del proceso'
            ];
            return $response;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new SaveProcedimientoController();
    $data = json_decode(file_get_contents('php://input'), true);
    
    $nombreEquipo = htmlspecialchars($data['nombreEquipo'], ENT_QUOTES, 'UTF-8');
    $procedimiento = htmlspecialchars($data['procedimiento'], ENT_QUOTES, 'UTF-8');
    $ips = htmlspecialchars($data['ips'], ENT_QUOTES, 'UTF-8');
    
    $response = $controller->save($nombreEquipo, $procedimiento, $ips);

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

?>