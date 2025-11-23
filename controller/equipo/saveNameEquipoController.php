<?php
require '../../models/equipo/saveNameEquipoModel.php';

class SaveNameEquipoController extends SaveNameEquipoModel
{

    private $saveNameEquipoModel;

    public function __construct()
    {
        $this->saveNameEquipoModel = new SaveNameEquipoModel();
    }

    public function save($nameEquipo, $ips)
    {

        $statusSave = $this->saveNameEquipoModel->saveNameEquipo($nameEquipo, $ips);
        if (isset($statusSave)) {
            $response = [
                'status' => $statusSave['status'],
                'message' => $statusSave['message']
            ];

            return $response;
        } else {
            $response = [
                'status' => '1',
                'message' => 'Error en la ejecución del proceso'
            ];
            return $response;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new SaveNameEquipoController();
    $data = json_decode(file_get_contents('php://input'), true);

    $nameEquipo = htmlspecialchars($data['nameEquipo'], ENT_QUOTES, 'UTF-8');
    $ips = htmlspecialchars($data['ips'], ENT_QUOTES, 'UTF-8');


    
    #Wreturn $response;
    
    $response = $controller->save($nameEquipo, $ips);
    #$response = [
    #    'status' => EnCrypt($nameEquipo),
    #    'message' => $ips,
    #    'Name' => EnCrypt("EQUIPO-NAME")
    #];

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
