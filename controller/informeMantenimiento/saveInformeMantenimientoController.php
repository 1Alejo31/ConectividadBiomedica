<?php
require_once __DIR__ . '/../../models/informeMantenimiento/saveInformeMantenimientoModel.php';

class SaveInformeMantenimientoController extends SaveInformeMantenimientoModel
{
    public function guardar()
    {
        try {
            // Validar método de solicitud
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                $response = [
                    'status' => '1',
                    'message' => 'Método no permitido'
                ];
                header('Content-Type: application/json');
                echo json_encode($response);
                return;
            }

            // Validar y obtener datos del POST
            $equipo = $_POST['equipo'] ?? '';
            $biomedico = $_POST['biomedico'] ?? '';
            $tiempoEjecucion = $_POST['tiempoEjecucion'] ?? '';
            $ubicacion = $_POST['ubicacion'] ?? '';
            $tipoMantenimiento = $_POST['tipoMantenimiento'] ?? '';
            $fecha = $_POST['fecha'] ?? '';
            $procedimiento = $_POST['procedimiento'] ?? '';
            $idIps = $_POST['idIps'] ?? '';

            // Validar campos requeridos
            if (empty($equipo) || empty($biomedico) || empty($tiempoEjecucion) || 
                empty($ubicacion) || empty($tipoMantenimiento) || empty($fecha) || 
                empty($procedimiento) || empty($idIps)) {
                $response = [
                    'status' => '1',
                    'message' => 'Todos los campos son requeridos'
                ];
            } else {
                // Llamar al modelo para guardar
                $response = $this->saveInformeMantenimiento(
                    $equipo,
                    $biomedico, 
                    $tiempoEjecucion,
                    $ubicacion,
                    $tipoMantenimiento,
                    $fecha,
                    $procedimiento,
                    $idIps
                );
            }
            
            // Enviar respuesta
            header('Content-Type: application/json');
            echo json_encode($response);

        } catch (Exception $e) {
            $response = [
                'status' => '1',
                'message' => 'Error en el controlador: ' . $e->getMessage()
            ];
            
            header('Content-Type: application/json');
            echo json_encode($response);
        }
    }
}

// Instanciar y ejecutar
$controller = new SaveInformeMantenimientoController();
$controller->guardar();
?>