<?php
require '../../models/ips/saveIpsModel.php';

class SaveIpsController extends SaveIpsModel{

    private $saveIpsModel;

    public function __construct()
    {
        $this->saveIpsModel = new SaveIpsModel();
    }

    public function save($nameIps, $nitIps, $directionIps, $phoneIps, $mailIps, $typeIps){

        $statusSave = $this->saveIpsModel->saveIps($nameIps, $nitIps, $directionIps, $phoneIps, $mailIps, $typeIps);
        if(isset($statusSave)){
            $response = [
                'status' => '0',
                'list' => $statusSave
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
    $controller = new SaveIpsController();
    $data = json_decode(file_get_contents('php://input'), true);
    
    $nameIps = htmlspecialchars($data['nameIps'], ENT_QUOTES, 'UTF-8');
    $nitIps = htmlspecialchars($data['nitIps'], ENT_QUOTES, 'UTF-8');
    $directionIps = htmlspecialchars($data['directionIps'], ENT_QUOTES, 'UTF-8');
    $phoneIps = htmlspecialchars($data['phoneIps'], ENT_QUOTES, 'UTF-8');
    $mailIps = htmlspecialchars($data['mailIps'], ENT_QUOTES, 'UTF-8');
    $typeIps = htmlspecialchars($data['typeIps'], ENT_QUOTES, 'UTF-8');
    
    $response = $controller->save($nameIps, $nitIps, $directionIps, $phoneIps, $mailIps, $typeIps);

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

?>