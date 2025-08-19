<?php
//Tablas de multiplicar
$numero=9;
for ($i= 1; $i <= 10; $i++) {  
    echo $numero." * ".$i." = ".$numero*$i."<br>";
} 


echo "<br>Tabla con while <br>";
$multiplicador=1;
while( $multiplicador <= 10) {
    echo $numero." * ".$multiplicador." = ".$numero*$multiplicador."<br>";

    $multiplicador++;
}

//Arreglos
echo "<br> Frutas <br>";
$frutas=["Fresa","Manzana","Pera","Uva"];
echo $frutas[3]."<br>";
echo "Array completo <br>";
print_r($frutas);

echo "<br>Array con ciclo<br>";

foreach($frutas as $fruta){
    echo $fruta."<br>";
}

//Areglos asociativos
$persona=["Nombre"=>"Nelson","Edad"=>40,"Correo"=>"nelson@gmail.com"];
echo $persona['Correo'].'<br>';
print_r($persona);
echo '<br>';

foreach($persona as $clave=>$valor){
    echo $clave.":".$valor.'<br>';
}


//Areglos multidimensional
$personas=[
    ["Nombre"=>"Nelson","Edad"=>40,"Correo"=>"nelson@gmail.com"],
    ["Nombre"=>"Pedro","Edad"=>60,"Correo"=>"pedro@gmail.com"]
];
foreach($personas as $clavePersona=>$datos){
    foreach($datos as $clave=>$valor){
        echo $clave.":".$valor."<br>";
    }
}

?>