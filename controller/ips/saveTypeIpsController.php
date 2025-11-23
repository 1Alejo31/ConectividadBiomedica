<?php
require '../../models/ips/saveTypeIpsModel.php';

class SaveTypeIpsController extends SaveTypeIpsModel{

    private $saveTypeIpsModel;

    public function __construct()
    {
        $this->saveTypeIpsModel = new SaveTypeIpsModel();
    }

    public function save($typeIps){

        $statusSave = $this->saveTypeIpsModel->saveTypeIps($typeIps);
        if(isset($statusSave)){
            $response = [
                'status' => '0',
                'list' => $statusSave
            ];

            return $response;
            
        }else{
            $response = [
                'status' => '1',
                'message' => 'Error en la ejecución del prceoso'
            ];
            return $response;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new SaveTypeIpsController();
    $data = json_decode(file_get_contents('php://input'), true);
    $typeIps = htmlspecialchars($data['nameTypeIps'], ENT_QUOTES, 'UTF-8');
    
    $response = $controller->save($typeIps);

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

?>