<?php
require '../../models/equipo/saveFabricanteModel.php';

class SaveFabricanteController extends SaveFabricanteModel{

    private $saveFabricanteModel;

    public function __construct()
    {
        $this->saveFabricanteModel = new SaveFabricanteModel();
    }

    public function save($nombre, $direccion, $telefono, $web, $email, $ips){

        $statusSave = $this->saveFabricanteModel->saveFabricante($nombre, $direccion, $telefono, $web, $email, $ips);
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
    $controller = new SaveFabricanteController();
    $data = json_decode(file_get_contents('php://input'), true);
    
    $nombre = htmlspecialchars($data['nombre'], ENT_QUOTES, 'UTF-8');
    $direccion = htmlspecialchars($data['direccion'], ENT_QUOTES, 'UTF-8');
    $telefono = htmlspecialchars($data['telefono'], ENT_QUOTES, 'UTF-8');
    $web = htmlspecialchars($data['web'], ENT_QUOTES, 'UTF-8');
    $email = htmlspecialchars($data['email'], ENT_QUOTES, 'UTF-8');
    $ips = htmlspecialchars($data['ips'], ENT_QUOTES, 'UTF-8');
    
    $result = $controller->save($nombre, $direccion, $telefono, $web, $email, $ips);
    
    header('Content-Type: application/json');
    echo json_encode($result);
}
?>