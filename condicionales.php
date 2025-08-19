<?php
$nota1= $_POST["txtNota1"];
$nota2= $_POST["txtNota2"];
$nota3= $_POST["txtNota3"];

//Expresion mas la asignacion

$promedio=($nota1+$nota2+$nota3)/3;

echo "El promedio es ".round(   $promedio,1)."<br>";

//Condicional Simple
if($promedio>=3){
    echo "aprobo <br>";
} 
else{
    echo "Reprobo ";
}
/*
Si  promedio <2 imprimir deficiente
si promedio >=2 y <3 imprimir insuficiente
si promedio >=3 y <3.5 imprimir aceptable
si promedio >=3.5 y < 4.5 imprimir sobresaliente
si promedio >=4.5 imprimir Excelente
*/
echo "<br>";
if($promedio< 2){
    echo "Deficiente";}
elseif ($promedio>= 2 && $promedio< 3){
        echo "Insuficiente";}
elseif ($promedio>= 3 && $promedio< 3.5){
        echo "Aceptable";}
elseif ($promedio>= 3.5 && $promedio< 4.5){
        echo "Sobresaliente";}
else{
        echo "Excelente";
    }

echo "<br>";
$dia=$_POST["txtDia"];

switch ($dia) {
    case 1:
        echo "Lunes";
        break;
    case 2:
        echo "Martes";
        break;
    case 3:
        echo "Miercoles";
        break;
    case 4:
        echo "Jueves";
        break;
    case 5:
        echo "Viernes";
        break;
    case 6:
        echo "Sabado";
        break;
    case 7:
        echo "Domingo";
        break;
    default:
    echo "Ingreso un dia no valido";
}
echo "<br>";
/*
Dado un mes indicar la cantidad de dias
2 tiene 28 dias
1,3,5,7,8,10,12 tiene 31 dias
4,6,9,11 tiene 30 dias
*/
$mes= $_POST["txtMes"];
switch ($mes) {
    case 1:

    case 3:
    case 5:
    case 7:
    case 8:
    case 10:
    case 12:
        echo "El mes tiene 31 dias";
        break;
    case 2:
        echo "El mes tiene 28 dias";
        break;
    case 4:
    case 6:
    case 9:
    case 11:
        echo "El mes tiene 30 dias";
        break;
    default:
    echo "Ingreso un mes no valido";
}
?>
