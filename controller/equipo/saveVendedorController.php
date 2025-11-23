<?php
require '../../models/equipo/saveVendedorModel.php';

class SaveVendedorController extends SaveVendedorModel {
    
    private $saveVendedorModel;
    
    public function __construct() {
        $this->saveVendedorModel = new SaveVendedorModel();
    }
    
    public function guardar() {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input) {
            return [
                'status' => '1',
                'message' => 'No se recibieron datos'
            ];
        }
        
        $nombre = isset($input['nombre']) ? trim($input['nombre']) : '';
        $direccion = isset($input['direccion']) ? trim($input['direccion']) : '';
        $telefono = isset($input['telefono']) ? trim($input['telefono']) : '';
        $web = isset($input['web']) ? trim($input['web']) : '';
        $email = isset($input['email']) ? trim($input['email']) : '';
        $ips = isset($input['idIps']) ? trim($input['idIps']) : '';
                
        if (empty($nombre)) {
            return [
                'status' => '1',
                'message' => $ips
            ];
        }
        
        $vendedorData = [
            'nombre' => $nombre,
            'direccion' => $direccion,
            'telefono' => $telefono,
            'web' => $web,
            'email' => $email,
            'ips' => $ips,
        ];
        
        $response = $this->saveVendedorModel->saveVendedor($vendedorData);
        return $response;
    }
}

$controller = new SaveVendedorController();
$response = $controller->guardar();

header('Content-Type: application/json');
echo json_encode($response);
exit;
?>