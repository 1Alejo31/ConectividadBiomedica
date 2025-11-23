<?php
require '../../models/equipo/saveLocationModel.php';

class SaveLocationController extends SaveLocationModel{

    private $saveLocationModel;

    public function __construct()
    {
        $this->saveLocationModel = new SaveLocationModel();
    }

    public function save($location, $ips){

        $statusSave = $this->saveLocationModel->saveLocation($location, $ips);
        if(isset($statusSave)){
            $response = [
                'status' => $statusSave['status'],
                'message' => $statusSave['message']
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
    $controller = new SaveLocationController();
    $data = json_decode(file_get_contents('php://input'), true);
    
    $location = htmlspecialchars($data['location'], ENT_QUOTES, 'UTF-8');
    $ips = htmlspecialchars($data['idIps'], ENT_QUOTES, 'UTF-8');
    
    $response = $controller->save($location, $ips);

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

?>