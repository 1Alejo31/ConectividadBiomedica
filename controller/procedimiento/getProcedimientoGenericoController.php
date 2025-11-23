<?php
require '../../models/cronograma/getProcedimientoGenericoModel.php';

class GetProcedimientoGenericoController extends GetProcedimientoGenericoModel{

    private $getProcedimientoGenericoModel;

    public function __construct()
    {
        $this->getProcedimientoGenericoModel = new GetProcedimientoGenericoModel();
    }

    public function listar(){

        $statusGet = $this->getProcedimientoGenericoModel->getProcedimientoGenerico();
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
    $controller = new GetProcedimientoGenericoController();
    
    $response = $controller->listar();

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

?>