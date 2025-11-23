<?php

require '../../models/conection/conection.php';

class GetFuncionariosByIpsModel extends ConectionDb
{
    private $conection;

    public function __construct()
    {
        $this->conection = self::conectionDb();
    }

    public function getFuncionariosByIps($ips)
    {
        $conection = $this->conection;
        $response = [];
        session_start();
        
        if ($conection) {
            try {
                $stmt = $conection->prepare("CALL db_conectividad_biomedica.GET_FUNCIONARIOS_BY_IPS(:V_USER, :V_IPS, @V_CODIGO, @V_RESULTADO)");
                $stmt->bindParam(':V_USER', $_SESSION['K_US']);
                $stmt->bindParam(':V_IPS', $ips);
                $stmt->execute();

                $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
                $stmt->closeCursor();

                $out = $conection->query("SELECT @V_CODIGO AS codigo, @V_RESULTADO AS resultado")->fetch(PDO::FETCH_ASSOC);

                if ($out['codigo'] == 0) {
                    $funcionariosDesencriptados = [];

                    foreach ($resultado as $item) {
                        // Desencriptar cada campo individualmente
                        $nombre = DeCrypt($item["Pe_Nombre"]);
                        $segNombre = !empty($item["Pe_Seg_Nombre"]) ? DeCrypt($item["Pe_Seg_Nombre"]) : '';
                        $apellido = DeCrypt($item["Pe_Apellido"]);
                        $segApellido = !empty($item["Pe_Seg_Apellido"]) ? DeCrypt($item["Pe_Seg_Apellido"]) : '';
                        
                        // Concatenar nombre completo eliminando espacios extra
                        $nombreCompleto = trim($nombre . ' ' . $segNombre . ' ' . $apellido . ' ' . $segApellido);
                        // Eliminar espacios dobles
                        $nombreCompleto = preg_replace('/\s+/', ' ', $nombreCompleto);
                        
                        $funcionariosDesencriptados[] = [
                            "PE_CODIGO" => $item["PE_CODIGO"],
                            "NOMBRE_COMPLETO" => $nombreCompleto,
                        ];
                    }
                    
                    $response = [
                        "status" => $out['codigo'],
                        "message" => DeCrypt($out['resultado']),
                        "list" => [
                            "funcionarios" => $funcionariosDesencriptados
                        ]
                    ];
                } elseif ($out['codigo'] == 1) {
                    $response = [
                        "status" => $out['codigo'],
                        "message" => DeCrypt($out['resultado']),
                        "list" => [
                            "funcionarios" => []
                        ]
                    ];
                } else {
                    $response = [
                        "status" => "1",
                        "message" => "Error en la ejecución del proceso",
                        "list" => [
                            "funcionarios" => []
                        ]
                    ];
                }
            } catch (Exception $e) {
                $response = [
                    "status" => "1",
                    "message" => "Error: " . $e->getMessage(),
                    "list" => [
                        "funcionarios" => []
                    ]
                ];
            }
        } else {
            $response = [
                "status" => "1",
                "message" => "Error de conexión a la base de datos",
                "list" => [
                    "funcionarios" => []
                ]
            ];
        }

        return $response;
    }
}
?>