<?php
require '../../models/ips/getIpsModel.php';

class GetIpsController extends GetIpsModel{

    private $getIpsModel;

    public function __construct()
    {
        $this->getIpsModel = new GetIpsModel();
    }

    public function listar(){
        $listIps = $this->getIpsModel->getIps();
        if(isset($listIps)){
            $response = [
                'status' => '0',
                'list' => $listIps
            ];

            return $response;
            
        }else{
            $response = [
                'status' => '1',
                'message' => 'Datos no recibidos correctamente'
            ];
            return $response;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new GetIpsController();
    $response = $controller->listar();

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

?>