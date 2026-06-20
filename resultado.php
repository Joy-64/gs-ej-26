<?php

require_once 'modelo/auto.php';
require_once 'modelo/cliente.php';
require_once 'modelo/concesionaria.php';
require_once 'modelo/motor.php';

$cl = new Cliente();
$cl->Nombre = $_POST['nombre'];
$cl->Apellido =  $_POST['apellido'];

$m=new Motor();
$m->Tipo = 'MAI';
$m->Potencia = '1000 ';

$m1=new Motor();
$m1->Tipo = 'TIM ';
$m1->Potencia = '1000 ';

$a=new Auto();
$a->Marca = 'Coco';
$a->Modelo = 'XP ';
$a->Motor[] = $m;

$a1=new Auto();
$a1->Marca = 'Mar';
$a1->Modelo = 'MP ';
$a1->Motor[] = $m1;

$c=new Concesionaria();
$c->Nombre= 'MAR AZUL';
$c->Cliente = $cl;
$c->Auto[] =  $a;
$c->Auto[] =  $a1;


$c->MostrarConcesionaria();