<?php

include "conexion.php";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borrado de usuarios</title>
</head>
<body>
    

<?php 


if(!empty($_POST["borrado"])){
    $emailsBorrar = $_POST["borrado"];

    for($x=0;$x < count($emailsBorrar);$x++){
        $email = $emailsBorrar[$x];
    $sql = "UPDATE usuarios SET Bloqueado = true WHERE email = '$email'";
    $consulta = mysqli_query($conexion,$sql);
    echo "<h1>Usuario con email: " . $email . " borrado</h1>";

    }


}
echo "<a href='Ajustes.php'>Volver al listado de usuarios</a>";


?>



</body>
</html>