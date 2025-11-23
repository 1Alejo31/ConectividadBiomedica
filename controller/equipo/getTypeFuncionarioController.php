<?php
require '../../models/equipo/getTypeFuncionarioModel.php';

class GetTypeFuncionarioController extends GetTypeFuncionarioModel
{
    private $getTypeFuncionarioModel;

    public function __construct()
    {
        $this->getTypeFuncionarioModel = new GetTypeFuncionarioModel();
    }

    public function listar($idIps)
    {
        $listTipos = $this->getTypeFuncionarioModel->getTypeFuncionario($idIps);
        if (isset($listTipos)) {
            $response = [
                'status' => '0',
                'list' => $listTipos
            ];

            return $response;
        } else {
            $response = [
                'status' => '1',
                'message' => 'Datos no recibidos correctamente'
            ];
            return $response;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new GetTypeFuncionarioController();
    $data = json_decode(file_get_contents('php://input'), true);
    
    $idIps = $data['idIps'] ?? '';
    
    $response = $controller->listar($idIps);

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

?>