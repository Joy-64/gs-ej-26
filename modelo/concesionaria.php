<?php

class Concesionaria
{
    public $Nombre;
    public $Cliente;
    public $Autos=[];

    public function MostrarConcesionaria(){
        echo 'Nombre: '.$this->Nombre .  '<br>';
        
            echo 'Clientes: ' . '<br>';
            echo $this->Cliente->Nombre. '<br>';
            echo $this->Cliente->Apellido. '<br>';
            echo '<br>';
            
        foreach($this->Auto as $auto) {
            echo '<br>';
            echo 'Auto: '. '<br>';
            echo '<br>';
            echo 'Marca: '. $auto->Marca. '<br>';
            echo  'Modelo: '. $auto->Modelo. '<br>';
            echo '<br>';
            foreach($auto->Motor as $motor) {
            echo 'Motor: '. '<br>';
             echo '<br>';
            echo 'Tipo: '.$motor->Tipo. '<br>';
            echo 'Potencia: '.$motor->Potencia. '<br>';
            }
            }
        
            
        }
}