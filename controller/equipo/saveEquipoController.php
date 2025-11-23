<?php
require '../../models/equipo/saveEquipoModel.php';

class SaveEquipoController extends SaveEquipoModel{

    private $saveEquipoModel;

    public function __construct()
    {
        $this->saveEquipoModel = new SaveEquipoModel();
    }

    public function save($codeEquipo, $marca, $modelo, $serie, $peso, $presion, $velocidad, $vatios, $frecuencia, $clasificacion, $registroInvima, $claseIce, $conexionOtroEquipo, $accesorios, $voltaje, $corriente, $temperatura, $radiacion, $ips){

        $statusSave = $this->saveEquipoModel->saveEquipo($codeEquipo, $marca, $modelo, $serie, $peso, $presion, $velocidad, $vatios, $frecuencia, $clasificacion, $registroInvima, $claseIce, $conexionOtroEquipo, $accesorios, $voltaje, $corriente, $temperatura, $radiacion, $ips);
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
    $controller = new SaveEquipoController();
    $data = json_decode(file_get_contents('php://input'), true);
    
    $codeEquipo = htmlspecialchars($data['codeEquipo'], ENT_QUOTES, 'UTF-8');
    $marca = htmlspecialchars($data['marca'], ENT_QUOTES, 'UTF-8');
    $modelo = htmlspecialchars($data['modelo'], ENT_QUOTES, 'UTF-8');
    $serie = htmlspecialchars($data['serie'], ENT_QUOTES, 'UTF-8');
    $peso = htmlspecialchars($data['peso'], ENT_QUOTES, 'UTF-8');
    $presion = htmlspecialchars($data['presion'], ENT_QUOTES, 'UTF-8');
    $velocidad = htmlspecialchars($data['velocidad'], ENT_QUOTES, 'UTF-8');
    $vatios = htmlspecialchars($data['vatios'], ENT_QUOTES, 'UTF-8');
    $frecuencia = htmlspecialchars($data['frecuencia'], ENT_QUOTES, 'UTF-8');
    $clasificacion = htmlspecialchars($data['clasificacion'], ENT_QUOTES, 'UTF-8');
    $registroInvima = htmlspecialchars($data['registroInvima'], ENT_QUOTES, 'UTF-8');
    $claseIce = htmlspecialchars($data['claseIce'], ENT_QUOTES, 'UTF-8');
    $conexionOtroEquipo = htmlspecialchars($data['conexionOtroEquipo'], ENT_QUOTES, 'UTF-8');
    $accesorios = htmlspecialchars($data['accesorios'], ENT_QUOTES, 'UTF-8');
    $voltaje = htmlspecialchars($data['voltaje'], ENT_QUOTES, 'UTF-8');
    $corriente = htmlspecialchars($data['corriente'], ENT_QUOTES, 'UTF-8');
    $temperatura = htmlspecialchars($data['temperatura'], ENT_QUOTES, 'UTF-8');
    $radiacion = htmlspecialchars($data['radiacion'], ENT_QUOTES, 'UTF-8');
    $ips = htmlspecialchars($data['ips'], ENT_QUOTES, 'UTF-8');
    
    $response = $controller->save($codeEquipo, $marca, $modelo, $serie, $peso, $presion, $velocidad, $vatios, $frecuencia, $clasificacion, $registroInvima, $claseIce, $conexionOtroEquipo, $accesorios, $voltaje, $corriente, $temperatura, $radiacion, $ips);

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

?>