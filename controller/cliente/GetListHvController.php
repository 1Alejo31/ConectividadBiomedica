<?php
require '../../models/cliente/getListHvModel.php';

class GetListHvController extends GetListHvModel{

    private $getEquiposModel;

    public function __construct()
    {
        $this->getEquiposModel = new GetListHvModel();
    }

    public function listar(){
        $listEquipos = $this->getEquiposModel->getEquipos();
        if(isset($listEquipos)){
            // Retornar directamente la respuesta del modelo
            return $listEquipos;
            
        }else{
            $response = [
                'status' => '1',
                'message' => 'Datos no recibidos correctamente',
                'equipos' => []
            ];
            return $response;
        }
    }

    public function obtenerDetalle(){
        if(isset($_POST['equipoId'])){
            $equipoId = $_POST['equipoId'];
            $detalle = $this->getEquiposModel->getDetalleEquipo($equipoId);
            
            if(isset($detalle)){
                // Retornar directamente la respuesta del modelo
                return $detalle;
            }else{
                $response = [
                    'status' => '1',
                    'message' => 'No se encontró información del equipo',
                    'detalle' => null
                ];
                return $response;
            }
        }else{
            $response = [
                'status' => '1',
                'message' => 'ID de equipo no proporcionado',
                'detalle' => null
            ];
            return $response;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new GetListHvController();
    
    if(isset($_POST['action']) && $_POST['action'] === 'detalle'){
        $response = $controller->obtenerDetalle();
    } else {
        $response = $controller->listar();
    }

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

?>