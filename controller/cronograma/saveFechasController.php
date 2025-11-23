<?php
require '../../models/cronograma/saveFechasModel.php';

class SaveFechasController extends SaveFechasModel{

    private $saveFechasModel;

    public function __construct()
    {
        $this->saveFechasModel = new SaveFechasModel();
    }

    public function save($anio, $enero, $febrero, $marzo, $abril, $mayo, $junio, $julio, $agosto, $septiembre, $octubre, $noviembre, $diciembre, $ips){

        $statusSave = $this->saveFechasModel->saveFechas($anio, $enero, $febrero, $marzo, $abril, $mayo, $junio, $julio, $agosto, $septiembre, $octubre, $noviembre, $diciembre, $ips);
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
    $controller = new SaveFechasController();
    $data = json_decode(file_get_contents('php://input'), true);
    
    $anio = htmlspecialchars($data['anio'], ENT_QUOTES, 'UTF-8');
    $enero = htmlspecialchars($data['enero'], ENT_QUOTES, 'UTF-8');
    $febrero = htmlspecialchars($data['febrero'], ENT_QUOTES, 'UTF-8');
    $marzo = htmlspecialchars($data['marzo'], ENT_QUOTES, 'UTF-8');
    $abril = htmlspecialchars($data['abril'], ENT_QUOTES, 'UTF-8');
    $mayo = htmlspecialchars($data['mayo'], ENT_QUOTES, 'UTF-8');
    $junio = htmlspecialchars($data['junio'], ENT_QUOTES, 'UTF-8');
    $julio = htmlspecialchars($data['julio'], ENT_QUOTES, 'UTF-8');
    $agosto = htmlspecialchars($data['agosto'], ENT_QUOTES, 'UTF-8');
    $septiembre = htmlspecialchars($data['septiembre'], ENT_QUOTES, 'UTF-8');
    $octubre = htmlspecialchars($data['octubre'], ENT_QUOTES, 'UTF-8');
    $noviembre = htmlspecialchars($data['noviembre'], ENT_QUOTES, 'UTF-8');
    $diciembre = htmlspecialchars($data['diciembre'], ENT_QUOTES, 'UTF-8');
    $ips = htmlspecialchars($data['ips'], ENT_QUOTES, 'UTF-8');
    
    $response = $controller->save($anio, $enero, $febrero, $marzo, $abril, $mayo, $junio, $julio, $agosto, $septiembre, $octubre, $noviembre, $diciembre, $ips);

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

?>