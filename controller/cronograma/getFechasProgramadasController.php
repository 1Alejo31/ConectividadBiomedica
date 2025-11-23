<?php
require '../../models/cronograma/getFechasProgramadasModel.php';

class GetFechasProgramadasController extends GetFechasProgramadasModel
{
    private $getFechasProgramadasModel;

    public function __construct()
    {
        $this->getFechasProgramadasModel = new GetFechasProgramadasModel();
    }

    public function listar($ips)
    {
        $statusGet = $this->getFechasProgramadasModel->getFechasProgramadas($ips);

        if (isset($statusGet)) {
            $response = [
                'status' => $statusGet["status"],
                'message' => $statusGet["message"],
                'data' => $statusGet["data"]
            ];
            return $response;
        } else {
            $response = [
                'status' => '1',
                'message' => 'Error en la ejecución del proceso',
                'data' => []
            ];
            return $response;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new GetFechasProgramadasController();
    $data = json_decode(file_get_contents('php://input'), true);

    $ips = htmlspecialchars($data['ipsGet'], ENT_QUOTES, 'UTF-8');

    $response = $controller->listar($ips);

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
?>