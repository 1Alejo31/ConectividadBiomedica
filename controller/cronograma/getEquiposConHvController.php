<?php
require '../../models/cronograma/getEquiposConHvModel.php';

class GetEquiposConHvController extends GetEquiposConHvModel
{
    private $getEquiposConHvModel;

    public function __construct()
    {
        $this->getEquiposConHvModel = new GetEquiposConHvModel();
    }

    public function listar($name, $ipsGet)
    {
        $listEquiposConHv = $this->getEquiposConHvModel->getEquiposConHv($name, $ipsGet);
        if (isset($listEquiposConHv)) {
            $response = [
                'status' => '0',
                'list' => $listEquiposConHv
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
    $controller = new GetEquiposConHvController();
    $data = json_decode(file_get_contents('php://input'), true);
    $name = htmlspecialchars($data['name'], ENT_QUOTES, 'UTF-8');
    $ipsGet = htmlspecialchars($data['ipsGet'], ENT_QUOTES, 'UTF-8');
    
    $response = $controller->listar($name, $ipsGet);

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}