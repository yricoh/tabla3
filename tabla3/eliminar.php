<?php
$conexion= mysqli_connect('localhost','root','','bdtabla')or die("problema de conexión");
$registro = mysqli_query($conexion,"SELECT nombre AS contador FROM registro WHERE correo = '$_REQUEST[correo]'")or die("problema en el select". mysqli_error($conexion));

if($reg = mysqli_fetch_array($registro)){
    mysqli_query($conexion,"DELETE FROM registro WHERE correo='$_REQUEST[correo]'")or die("problema en el select". mysqli_error($conexion));
    echo "Se eliminó el registro";

}else{
    echo "El email no existe";
}
mysqli_close($conexion);
?>



<?php
/*
$conexion=mysqli_connect("localhost","root","","tabla3") or die("problema de conexion");

$registro = mysqli_query($conexion,"SELECT nombre FROM registros WHERE correo ='$_REQUEST[correo]'")or die ("problam en el select " .  mysqli_error($conexion));

if($reg = mysqli_fetch_array($registro)){

 mysqli_query($conexion,"DELETE FROM registros WHERE correo='$_REQUEST[correo]'") or die ("problam en el select " .  mysqli_error($conexion));

    echo "se elimino el registro";

}else{

    echo "el email no existe";

}

mysqli_close($conexion);

?>



*/