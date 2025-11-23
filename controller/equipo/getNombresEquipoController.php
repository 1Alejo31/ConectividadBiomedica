<?php
require '../../models/equipo/getNombresEquipoModel.php';

class GetNombresEquipoController extends GetNombresEquipoModel
{

    private $getNombresEquipoModel;

    public function __construct()
    {
        $this->getNombresEquipoModel = new GetNombresEquipoModel();
    }

    public function listar($name, $ipsGet)
    {

        $listNombresEquipo = $this->getNombresEquipoModel->getNombresEquipo($name, $ipsGet);
        if (isset($listNombresEquipo)) {
            $response = [
                'status' => '0',
                'list' => $listNombresEquipo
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
    $controller = new GetNombresEquipoController();
    $data = json_decode(file_get_contents('php://input'), true);
    $name = htmlspecialchars($data['name'], ENT_QUOTES, 'UTF-8');
    $ipsGet = htmlspecialchars($data['ipsGet'], ENT_QUOTES, 'UTF-8');
    
    $response = $controller->listar($name, $ipsGet);

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
