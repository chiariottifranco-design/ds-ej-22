<?php

class Curso {

  public $NombreCurso;
  public $Horas;
  public $Alumnos = [];

  public function MostrarCurso(){
      echo 'Nombre del Curso: ' . $this->NombreCurso . '<br>';
      echo 'Cantidad de Horas: ' . $this->Horas . '<br>';
      echo '------------------------------------------<br>';
        foreach ($this->Alumnos as $a){
          echo 'Nombre: ' . $a->Nombre . '<br>';
          echo 'Apellido: ' . $a->Apellido . '<br>';
          echo 'Documento: ' . $a->Documento . '<br>';
          echo '------------------------------------------<br>';
        }
    }  
}