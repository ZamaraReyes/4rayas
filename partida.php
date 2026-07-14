<?php


include "include/validacion.php";
include "include/biblioteca.php";

session_start();
$numjugador = rand(1,2);

if(!$_GET["jugador"]){
	$_SESSION["jugador"] = $numjugador;
} else if ($_GET["jugador"] == 1){
	$_SESSION["jugador"] = 2;
} else if($_GET["jugador"] == 2){
	$_SESSION["jugador"] = 1;
}

$i = 1;
while ($i <= 64):
    array_push($prueba,"");
    $i++;
endwhile;

$partidas = array();
$prueba = array();
for ($i=0; $i<8; $i++) {
	for ($j=0; $j<8; $j++) {
		array_push($partidas,["fila" => $i, "columna" => $j, "jugador" => ""]);
	}
}

for ($j=0; $j<count($partidas); $j++) {
	if(($partidas[$j]["fila"]==$_GET["fila"]) && ($partidas[$j]["columna"]==$_GET["columna"]) && (!$_GET["reiniciar"])){
		$partidas[$j]["jugador"] = $_GET["jugador"];
        setcookie("jugador[$j]",$_GET["jugador"]);
    } else if ((!$_GET["fila"]) && (!$_GET["columna"]) && ($_GET["reiniciar"] == 0)) {
	    $partidas[$j]["jugador"] = "";
	    setcookie("jugador[$j]", ""); 
	}
}

if(isset($_COOKIE["jugador"])){
    $numceldas = $_COOKIE["jugador"];
} else {
	$numceldas = "";
}

$jugadas = array_count_values($numceldas);
print_r($jugadas);



foreach ($partidas as $key => $valor){
    foreach ($numceldas as $keyi => $valori){
		if($key==$keyi){
	     	$partidas[$key]["jugador"] = $numceldas[$keyi];
	    }
    }
    foreach ($prueba as $keye => $valore){
		if($key==$keye){
	     	$numceldas[$keye] = $partidas[$key]["jugador"];
	    }
    }
}

echo 'partidas:';
print_r($partidas);
echo 'numceldas:';
print_r($numceldas);
echo 'prueba:';
print_r($prueba);

$jugadas1 = $jugadas[1];
$fichasrestantes1 = 32 - $jugadas1;

$jugadas2 = $jugadas[2];
$fichasrestantes2 = 32 - $jugadas2;

?>
<!DOCTYPE html>
<html lang="es">
	<head>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<link rel="stylesheet" href="css/style.css">
		<link rel="stylesheet" href="css/bootstrap.min.css">
	</head>
	<body>
		<main class="container">
			<div class="row justify-content-center">
				<div class="col-12 col-lg-10 col-xl-8 text-center">
					
						<div class="<?php if(($jugadas[1] >= 4) || ($jugadas[2] >= 4)){
							echo 'd-flex'; }else if(($jugadas[1] == 0) || ($jugadas[2] == 0)){ echo 'd-none'; } ?> justify-content-center align-items-center modal">
							<div>
								<p>Fin del juego</p>
								<!--<a href="/4-rayas/partida.php?reiniciar=0" class="d-inline-block m-2 btn-accion">Reiniciar partida</a>-->
								<input type="submit" class="d-inline-block m-2 btn-accion" name="btn_enviar" value="Jugar">
							</div>
						</div>
					
					<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post" class="row justify-content-center">
						<p>Juega
						<?php if($_SESSION["jugador"] == 1){
							echo $jugador1->getColor();
							} else if($_SESSION["jugador"] == 2){
								echo $jugador1->getColor();
							} ?>
						</p>
					<!--<?php for ($i=0; $i<count($posicion); $i++) {
						if($posicion[$i] == 1){ ?>
							<a href="#" style="border: 1px solid red; width: 100px; height: 100px; display: flex; align-items: center; justify-content: center;"><span style="background-color: red; width: 50px; height: 50px; border-radius: 100%;"></span></a>
						<?php } else if($posicion[$i] == 2){ ?>
							<a href="#" style="border: 1px solid red; width: 100px; height: 100px; display: flex; align-items: center; justify-content: center;"><span style="background-color: blue; width: 50px; height: 50px; border-radius: 100%;"></span></a>
					<?php } else { ?>
						<button name="boton" type="submit" value="<?php echo $i; ?>"></button>
						<a href="/4-rayas/partida.php?fila=<?php echo $i; ?>&columna=<?php echo $j; ?>" class="btn-celda" name="r"></a>
					<?php } } ?>-->

					<?php 

					for ($i=0; $i<count($partidas); $i++) {
						if($partidas[$i]["jugador"] == 1){?>
						<a href="#" class="btn-celda"><span class="rojo"></span></a>
					<?php } else if($partidas[$i]["jugador"] == 2){?>
						<a href="#" class="btn-celda"><span class="azul"></span></a>
					<?php } else { ?>
						<a href="/4-rayas/partida.php?fila=<?php echo $partidas[$i]['fila']; ?>&columna=<?php echo $partidas[$i]['columna']; ?>&jugador=<?php echo $_SESSION['jugador']; ?>" class="btn-celda"></a>
					<?php } } ?>
					</form>
					<div class="row">
						<div class="col-12 col-lg-6">
							<div class="ficha-jugador mt-5">
								<div class="nombre-jugador">
									<p>Jugador 1</p>
								</div>
								<div class="datos-jugador">
									<p><b>Nombre:</b> <?php echo $jugador1->getNombre(); ?></p>
									<p><b>Apellidos:</b> <?php echo $jugador1->getApellidos(); ?></p>
									<p><b>Dirección:</b> <?php echo $jugador1->getDireccion(); ?></p>
									<p><b>Provincia:</b> <?php echo $jugador1->getProvincia(); ?></p>
									<p><b>Municipio:</b> <?php echo $jugador1->getMunicipio(); ?></p>
									<p><b>Edad:</b> <?php echo $jugador1->getEdad(); ?></p>
									<p><b>Color:</b> <?php echo $jugador1->getColor(); ?></p>
									<p><b>Fichas restantes: <?php echo $fichasrestantes1; ?></b></p>
								</div>
							</div>
						</div>
						<div class="col-12 col-lg-6">
							<div class="ficha-jugador mt-5">
								<div class="nombre-jugador">
									<p>Jugador 2</p>
								</div>
								<div class="datos-jugador">
									<p><b>Nombre:</b> <?php echo $jugador2->getNombre(); ?></p>
									<p><b>Apellidos:</b> <?php echo $jugador2->getApellidos(); ?></p>
									<p><b>Dirección:</b> <?php echo $jugador2->getDireccion(); ?></p>
									<p><b>Provincia:</b> <?php echo $jugador2->getProvincia(); ?></p>
									<p><b>Municipio:</b> <?php echo $jugador2->getMunicipio(); ?></p>
									<p><b>Edad:</b> <?php echo $jugador2->getEdad(); ?></p>
									<p><b>Color:</b> <?php echo $jugador2->getColor(); ?></p>
									<p><b>Fichas restantes: <?php echo $fichasrestantes2; ?></b></p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</main>
	</body>
</html>