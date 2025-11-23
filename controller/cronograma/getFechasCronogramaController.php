<?php
require '../../models/cronograma/getFechasCronogramaModel.php';

class GetFechasCronogramaController extends GetFechasCronogramaModel{

    private $getFechasCronogramaModel;

    public function __construct()
    {
        $this->getFechasCronogramaModel = new GetFechasCronogramaModel();
    }

    public function listar($ips){

        $statusGet = $this->getFechasCronogramaModel->getFechasCronograma($ips);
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
                    'fechas' => []
                ]
            ];
            return $response;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new GetFechasCronogramaController();
    $data = json_decode(file_get_contents('php://input'), true);
    
    $ips = htmlspecialchars($data['ipsGet'], ENT_QUOTES, 'UTF-8');
    
    $response = $controller->listar($ips);

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

?>