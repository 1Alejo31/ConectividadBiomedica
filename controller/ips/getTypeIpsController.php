<?php
require '../../models/ips/getTypeIpsModel.php';

class GetTypeIpsController extends GetTypeIpsModel{

    private $getTypeIpsModel;

    public function __construct()
    {
        $this->getTypeIpsModel = new GetTypeIpsModel();
    }

    public function listar(){
        $listIps = $this->getTypeIpsModel->getIps();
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

#if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new GetTypeIpsController();
    $response = $controller->listar();

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
#}

?>