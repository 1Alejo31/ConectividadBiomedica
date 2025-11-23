<?php
require '../../models/equipo/saveTypeFuncionarioModel.php';

class SaveTypeFuncionarioController extends SaveTypeFuncionarioModel
{
    private $saveTypeFuncionarioModel;

    public function __construct()
    {
        $this->saveTypeFuncionarioModel = new SaveTypeFuncionarioModel();
    }

    public function save($typeFuncionario, $idIps)
    {
        $statusSave = $this->saveTypeFuncionarioModel->saveTypeFuncionario($typeFuncionario, $idIps);
        if (isset($statusSave)) {
            $response = [
                'status' => $statusSave["status"],
                'message' => $statusSave["message"]
            ];
        } else {
            $response = [
                'status' => 500,
                'message' => 'Error interno del servidor'
            ];
        }
        return $response;
    }
}

// Manejo de la petición POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new SaveTypeFuncionarioController();
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Sanitizar datos
    $typeFuncionario = htmlspecialchars($data['typeFuncionario'] ?? '', ENT_QUOTES, 'UTF-8');
    $idIps = htmlspecialchars($data['idIps'] ?? '', ENT_QUOTES, 'UTF-8');
    
    $response = $controller->save($typeFuncionario, $idIps);
    
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
?>