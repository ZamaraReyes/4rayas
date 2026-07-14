<?php

class clsJugador {
	public $nombre;
	public $apellidos;
	public $direccion;
	public $provincia;
	public $municipio;
	public $edad;
	public $color;

	public function getNombre() {
		return $this->nombre;
	}

	public function setNombre($nombre) {
        $this->nombre = $nombre;
    }

    public function getApellidos() {
		return $this->apellidos;
	}

	public function setApellidos($apellidos) {
        $this->apellidos = $apellidos;
    }

    public function getDireccion() {
		return $this->direccion;
	}

	public function setDireccion($direccion) {
        $this->direccion = $direccion;
    }

    public function getProvincia() {
		return $this->provincia;
	}

	public function setProvincia($provincia) {
        $this->provincia = $provincia;
    }

    public function getMunicipio() {
		return $this->municipio;
	}

	public function setMunicipio($municipio) {
        $this->municipio = $municipio;
    }

    public function getEdad() {
		return $this->edad;
	}

	public function setEdad($edad) {
        $this->edad = $edad;
    }

    public function getColor() {
		return $this->color;
	}

	public function setColor($color) {
        $this->color = $color;
    }
}

$jugador1 = new clsJugador;
$jugador1->setNombre($_POST['nombre_jugador1']);
$jugador1->setApellidos($_POST['apellidos_jugador1']);
$jugador1->setDireccion($_POST['direccion_jugador1']);
$jugador1->setMunicipio($_POST['municipio_jugador1']);
$jugador1->setEdad($_POST['edad_jugador1']);
$jugador1->setColor($_POST['color_jugador1']);

$jugador2 = new clsJugador;
$jugador2->setNombre($_POST['nombre_jugador2']);
$jugador2->setApellidos($_POST['apellidos_jugador2']);
$jugador2->setDireccion($_POST['direccion_jugador2']);
$jugador2->setDireccion($_POST['municipio_jugador2']);
$jugador2->setEdad($_POST['edad_jugador2']);
$jugador2->setColor($_POST['color_jugador2']);

$datosjugador = array(["nombre" => $_POST['nombre_jugador1'], "apellidos" => $_POST['apellidos_jugador1'], "direccion" => $_POST['direccion_jugador1'], "municipio" => $_POST['municipio_jugador1'], "edad" => $_POST['edad_jugador1'], "color" => $_POST['color_jugador1']]);
setcookie('datosjugador[0]', json_encode($datosjugador));

$datosjugador = array(["nombre" => $_POST['nombre_jugador2'], "apellidos" => $_POST['apellidos_jugador2'], "direccion" => $_POST['direccion_jugador2'], "municipio" => $_POST['municipio_jugador2'], "edad" => $_POST['edad_jugador2'], "color" => $_POST['color_jugador2']]);
setcookie('datosjugador[1]', json_encode($datosjugador));

$jsonencode = $_COOKIE["datosjugador"];
$arrayjson = json_decode($jsonencode, true);
print_r($arrayjson);

print_r($_COOKIE["datosjugador[0]"]);
?>