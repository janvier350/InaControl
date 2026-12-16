<?php
require_once("funciones.php");
require_once("conexionBD.php");
require_once("auditoria.php");
$conexion = conectarse();
?>
<?php
if ($conexion->connect_error) {
 die("La conexion fallo: " . $conexion->connect_error);
}

$username = $_POST['user'];
$password = $_POST['password'];

$stmt = $conexion->prepare(
    "SELECT a.IDADM_USUARIO, a.NOMBRES, a.APELLIDOS,a.USUARIO, a.CONTRASENA, b.IDADM_ROL, b.CARGO
    FROM ADM_USUARIO a INNER JOIN ADM_ROL b ON a.IDADM_ROL = b.IDADM_ROL
    WHERE USUARIO = ? AND a.ESTADO = 'A'"
);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();


if ($result->num_rows > 0) {
 }
 $row = mysqli_fetch_array($result);
    $PASS =$row['CONTRASENA'];
 if (password_verify($password, $row['CONTRASENA'])) {
    session_start();
    $_SESSION['loggedin'] = true;
    $_SESSION['username'] = $username;
    $_SESSION['iduser'] = $row['IDADM_USUARIO'];
    $_SESSION['rol'] = $row['CARGO'];
    $_SESSION['start'] = time();
    $_SESSION['expire'] = $_SESSION['start'] + (60 * 60);

    registrarAuditoria($conexion, 'Sesion', 'INGRESÓ', 'Inició sesión');

    echo "<Script language='JavaScript'>";
    $destino = $row['CARGO'] === 'CONTRALOR' ? '../CONT_Estadisticas.php' : '../SCH_Calendar_SOP.php';
    echo 'self.location = "' . $destino . '"';
     echo"</script>";

 } else {
   echo "Usuario o Password estan incorrectos.";

   echo "<br><a href='../index.php'>Volver a Intentarlo</a>";
 }
 mysqli_close($conexion);
 ?>
