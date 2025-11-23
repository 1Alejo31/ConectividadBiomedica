<?php

require __DIR__ . '/../../controller/store/Class.php';

class ConectionDb
{
    private $pdo;

    public function conectionDb()
    {
        try {
            $config = parse_ini_file('../../controller/store/store.ini');
        } catch (\Throwable $th) {
            echo 'Error: no string data found';
            exit();
        }

        try {
            $dsn = 'mysql:host=' . DeCrypt($config['store']) . ';dbname=' . DeCrypt($config['location']);
            $username = DeCrypt($config['arg1']);
            $password = DeCrypt($config['arg2']);
            $options = [
                PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8 COLLATE utf8_spanish_ci'
            ];

            $this->pdo = new PDO($dsn, $username, $password, $options);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->exec("set names utf8");
            #echo 'Conexión exitosa a la base de datos';
            return $this->pdo;
        } catch (PDOException $e) {
            echo 'Falló la conexion: ' . $e->getMessage();
        }
    }

    public function cerrarConexion()
    {
        $this->pdo = null;
    }
}

$conection = new conectionDb();
$conection->conectionDb();
ECHO '<BR>';
ECHO 'EQ_DETALLE1 -> ' . DeCrypt("41514C305A47446C414756304247446D415152304D4748304151483D");
echo '<br>';
echo 'EQ_DETALLE6 -> ' . DeCrypt("41474C3041474579415144304147443041544C315A743D3D");
echo '<br>';
#echo 'EQ_DETALLE7 -> ' . DeCrypt("4154563341474D78416D48324C6D70304177483341515A6C5A6D4E6D5A775A305A7A523D");
#echo '<br>';
#echo 'EQ_DETALLE8 -> ' . DeCrypt("416D486D41775A6B5A6D746D416D5A315A6D526D5A6D5A6D5A6D48314D774C30417756314D774C6D417A4C324D474C3141775A3341514C35416D4C3242474C304177523D");
#echo '<br>';
#echo 'EQ_DETALLE9 -> ' . DeCrypt("415144324147706D41775A324D774D79417A4C325A6D4C35417744325A443D3D");
#echo '<br>';
#echo 'EQ_DETALLE10 -> ' . DeCrypt("41475A3042443D3D");
#echo '<br>';
#echo 'V_COSTO_ADQUISICION -> ' . DeCrypt("5A6D486D5A775A6A5A6D4E6D5A515A6A5A6D4E6D5A4E3D3D");
#echo '<br>';
#echo 'V_VENDEDOR -> ' . DeCrypt("41545A314147443541475A6C5A51486B4147483042474830415178305A474579");
#echo '<br>';
#echo 'V_GARANTIA -> ' . DeCrypt("415448324D77566A415148335A6D706A417748325A6D4C3541774C3242474C6D4177523241514C6B");
#echo '<br>';
#echo 'VENCIMIENTO_GARANTIA -> ' . DeCrypt("5A6D566D5A515A6C5A6D486C4D515A6A5A6D706C4D515A6B5A6D743D");
#echo '<br>';
#echo 'MANUALES -> ' . DeCrypt("415448324D77566A416D563241474C33417778335A6D7030416D56325A443D3D");
#echo '<br>';
#echo 'OTROS -> ' . DeCrypt("41475A324147566A415144324147706D41775A324D774D79417A4C325A6D4C31");
#echo '<br>';
#echo 'REPUESTOS_STOC -> ' . DeCrypt("4154483242474D794177703341474D79417A4C3D");
#echo '<br>';
#echo 'NAME_IPS -> ' . DeCrypt("415178335A51706D5A774E305A6D4D7A417A5A324D774D784177563242474C6B");
#echo '<br>';
#
#echo "NIT -> " . DeCrypt("5A6D526D5A775A6D5A6D446D41475A325A6D706D42515A35");
#echo '<br>';
#echo "DIRECTION -> " . DeCrypt("41515A325A474D77417A5A324147566A5A6D446D5A774C6C5A774E315A6D7031416D566C5A51566D5A6D5A325A6D566A415148335A6D70304177486D5A443D3D");
#echo '<br>';
#echo "PHONE -> " . DeCrypt("5A6D5A6D5A515A6C5A6D446D5A515A6B5A6D786D41515A6A5A6D4C3D");
#echo '<br>';
#echo "MAIL -> " . DeCrypt("417748324C474C31417A44335A514D77417A4C305A514C33417A44325A474C35417A5A6C4D474C6D417A4C324D4E3D3D");
#echo '<br>';
#echo "TIPO_IPS -> " . DeCrypt("41544C3241514D7A417A483341514D7A417A5A324D774C33417778325A443D3D");
#echo '<br>';



#echo 'Nombre  -> ' . EnCrypt("1009875621");
#echo '<br>';
#echo 'Nombre  -> ' . EnCrypt("GONZALEZ");
#echo '<br>';
#echo 'Nombre  -> ' . EnCrypt("DUARTE");
#echo '<br>';
#echo '<BR>';
#echo 'CC  -> ' . EnCrypt("1033801656");
#echo '<BR>';
#echo 'Correo  -> ' . EnCrypt("ALEJO.G31@HOTMAIL.COM");
#echo '<BR>';
#echo 'Fijo  -> ' . EnCrypt("2109760");
#echo '<BR>';
#echo 'Cel  -> ' . EnCrypt("3058908946");
#echo '<BR>';
#echo 'Direccion -> ' . EnCrypt("CL 42 B SUR # 3D ESTE 61");
#echo '<BR>';
#echo 'Admin -> ' . EnCrypt("LECTURA/ESCRITURA");
