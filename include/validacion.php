<?php

$nombreErr = "";
$apellidosErr = "";
$direccionErr = "";
$provinciaErr = "";
$municipioErr = "";
$edadErr = "";
$colorErr = "";

$nombreErr2 = "";
$apellidosErr2 = "";
$direccionErr2 = "";
$provinciaErr2 = "";
$municipioErr2 = "";
$edadErr2 = "";
$colorErr2 = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if(empty($_POST["nombre_jugador1"])) {
        $nombreErr = "El nombre del primer jugador es requerido";
    } else {
        $nombre_jugador1 = validar_input($_POST["nombre_jugador1"]);
    }

    if(empty($_POST["apellidos_jugador1"])) {
        $apellidosErr = "Los apellidos del primer jugador es requerido";
    } else {
        $apellidos_jugador1 = validar_input($_POST["apellidos_jugador1"]);
    }

    if(empty($_POST["direccion_jugador1"])) {
        $direccionErr = "La dirección del primer jugador es requerido";
    } else {
        $direccion_jugador1 = validar_input($_POST["direccion_jugador1"]);
    }

    if(empty($_POST["provincia_jugador1"])) {
        $provinciaErr = "La provincia del primer jugador es requerido";
    } else {
        $provincia_jugador1 = validar_input($_POST["provincia_jugador1"]);
    }

    if((empty($_POST["municipio_jugador1"])) || (empty($_POST["municipio_jugador1"]))) {
        $municipioErr = "El municipio del primer jugador es requerido";
    } else {
        $municipio_jugador1 = validar_input($_POST["municipio_jugador1"]);
    }

    if(empty($_POST["edad_jugador1"])) {
        $edadErr = "La edad del primer jugador es requerido";
    } else {
        $edad_jugador1 = validar_input($_POST["edad_jugador1"]);
    }

    if(empty($_POST["color_jugador1"])) {
        $colorErr = "El color del primer jugador es requerido";
    } else {
        $color_jugador1 = validar_input($_POST["color_jugador1"]);
    }

    if(empty($_POST["nombre_jugador2"])) {
        $nombreErr2 = "El nombre del segundo jugador es requerido";
    } else {
        $nombre_jugador2 = validar_input($_POST["nombre_jugador2"]);
    }

    if(empty($_POST["apellidos_jugador2"])) {
        $apellidosErr2 = "Los apellidos del segundo jugador es requerido";
    } else {
        $apellidos_jugador2 = validar_input($_POST["apellidos_jugador2"]);
    }

    if(empty($_POST["direccion_jugador2"])) {
        $direccionErr2 = "La dirección del segundo jugador es requerido";
    } else {
        $direccion_jugador2 = validar_input($_POST["direccion_jugador2"]);
    }

    if(empty($_POST["provincia_jugador2"])) {
        $provinciaErr2 = "La provincia del segundo jugador es requerido";
    } else {
        $provincia_jugador2 = validar_input($_POST["provincia_jugador2"]);
    }

    if(empty($_POST["municipio_jugador2"])) {
        $municipioErr2 = "El municipio del segundo jugador es requerido";
    } else {
        $municipio_jugador2 = validar_input($_POST["municipio_jugador2"]);
    }

    if(empty($_POST["edad_jugador2"])) {
        $edadErr2 = "La edad del segundo jugador es requerido";
    } else {
        $edad_jugador2 = validar_input($_POST["edad_jugador2"]);
    }

    if(empty($_POST["color_jugador2"])) {
        $colorErr2 = "El color del segundo jugador es requerido";
    } else {
        $color_jugador2 = validar_input($_POST["color_jugador2"]);
    }

    if($_POST["color_jugador1"] == $_POST["color_jugador2"]) {
        $colorErr = "No se puede elegir el mismo color para los dos jugadores";
        $colorErr2 = "No se puede elegir el mismo color para los dos jugadores";
    } else {
        $color_jugador1 = validar_input($_POST["color_jugador1"]);
        $color_jugador2 = validar_input($_POST["color_jugador2"]);
    }
}

if((!empty($_POST['nombre_jugador1'])) && (!empty($_POST['apellidos_jugador1'])) && (!empty($_POST['direccion_jugador1'])) && (!empty($_POST['provincia_jugador1'])) && (!empty($_POST['municipio_jugador1'])) && (!empty($_POST['edad_jugador1'])) && (!empty($_POST['color_jugador1'])) && (!empty($_POST['nombre_jugador2'])) && (!empty($_POST['apellidos_jugador2'])) && (!empty($_POST['direccion_jugador2'])) && (!empty($_POST['provincia_jugador2'])) && (!empty($_POST['municipio_jugador2'])) && (!empty($_POST['edad_jugador2'])) && (!empty($_POST['color_jugador2']))) {
    header('Location: /4-rayas/partida.php');
}

function validar_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

	$aErrores = array();
    $aMensajes = array();
    $patron_texto = "/^[a-zA-ZáéíóúÁÉÍÓÚäëïöüÄËÏÖÜàèìòùÀÈÌÒÙ\s]+$/";

    if(!empty($_GET)){

        /*if(isset($_GET['nombre_jugador1']) || isset($_GET['apellidos_jugador1']) || isset($_POST['direccion_jugador1']) || isset($_POST['provincia_jugador1']) || isset($_POST['municipio_jugador1']) || isset($_POST['edad_jugador1']) || isset($_POST['color_jugador1'])){

            if(empty($_POST['nombre_jugador1'])){
                $aErrores[] = "- Debe especificar el nombre del primer jugador.";
            }

            if(empty($_POST['apellidos_jugador1'])){
                $aErrores[] = "- Debe especificar los apellidos del primer jugador.";
            }

            if(empty($_POST['direccion_jugador1'])){
                $aErrores[] = "- Debe especificar la dirección del primer jugador.";
            }

            if(empty($_POST['provincia_jugador1'])){
                $aErrores[] = "- Debe especificar la provincia del primer jugador.";
            }

            if(empty($_POST['municipio_jugador1'])){
                $aErrores[] = "- Debe especificar el municipio del primer jugador.";
            }

            if(empty($_POST['edad_jugador1'])){
                $aErrores[] = "- Debe especificar la edad del primer jugador.";
            }

            if(empty($_POST['color_jugador1'])){
                $aErrores[] = "- Debe especificar el color para el primer jugador.";
            }

            if((!preg_match($patron_texto, $_POST['nombre_jugador1'])) || (!preg_match($patron_texto, $_POST['apellidos_jugador1']))){ 
                $aErrores[] = "- El nombre sólo puede contener letras y espacios.";
            }
        } else {
            echo "<p>No se han especificado todos los datos requeridos.</p>";
        }

        if(count($aErrores) > 0) {
            for($contador=0; $contador < count($aErrores); $contador++) {
                echo $aErrores[$contador]."<br/>";
            }
        } else {
            for($contador=0; $contador < count($aMensajes); $contador++) {
                echo $aMensajes[$contador]."<br/>";
            }
        }*/
    } else {
        //header('Location: /4-rayas/index.php');
    }



?>