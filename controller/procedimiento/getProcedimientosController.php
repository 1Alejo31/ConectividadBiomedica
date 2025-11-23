<?php
require '../../models/procedimiento/getProcedimientosModel.php';

class GetProcedimientosController extends GetProcedimientosModel{

    private $getProcedimientosModel;

    public function __construct()
    {
        $this->getProcedimientosModel = new GetProcedimientosModel();
    }

    public function listar($ips){

        $statusGet = $this->getProcedimientosModel->getProcedimientos($ips);
        if(isset($statusGet)){
            $response = [
                'status' => $statusGet["status"],
                'message' => $statusGet["message"],
                'list' => $statusGet["list"]
            ];

            return $response;
            
        }else{
            $response = [
                'status' => '1',
                'message' => 'Error en la ejecución del proceso',
                'list' => [
                    'procedimientos' => []
                ]
            ];
            return $response;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new GetProcedimientosController();
    $data = json_decode(file_get_contents('php://input'), true);
    
    $ips = htmlspecialchars($data['ipsGet'], ENT_QUOTES, 'UTF-8');
    
    $response = $controller->listar($ips);

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

?>