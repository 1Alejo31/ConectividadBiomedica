<?php
require '../../models/equipo/getByNameEquipoModel.php';

class GetByNameEquipoController extends GetByNameEquipoModel
{
    private $getByNameEquipoModel;

    public function __construct()
    {
        $this->getByNameEquipoModel = new GetByNameEquipoModel();
    }

    public function listar($nombreEquipo)
    {
        $listEquipos = $this->getByNameEquipoModel->getByNameEquipo($nombreEquipo);
        if (isset($listEquipos)) {
            $response = [
                'status' => '0',
                'list' => $listEquipos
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
    $controller = new GetByNameEquipoController();
    $data = json_decode(file_get_contents('php://input'), true);
    
    $nombreEquipo = $data['nombreEquipo'] ?? '';
    
    $response = $controller->listar($nombreEquipo);

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

?>