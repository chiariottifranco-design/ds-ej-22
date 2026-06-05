<?php

require_once 'modelo/alumno.php';
require_once 'modelo/curso.php';

$a = new Alumno();
$a->Nombre = 'Juan';
$a->Apellido = 'Perez';
$a->Documento = '283746463';

$a1 = new Alumno();
$a1->Nombre = 'Jose';
$a1->Apellido = 'Garcia';
$a1->Documento = '827737371';

$a2 = new Alumno();
$a2->Nombre = 'Pedro';
$a2->Apellido = 'Gonzalez';
$a2->Documento = '173664839';

$c= new Curso();
$c->NombreCurso = 'Desarrollo de Sistemas';
$c->Horas = '4hs.';
$c->Alumnos[] = $a;
$c->Alumnos[] = $a1;
$c->Alumnos[] = $a2;

$c->MostrarCurso();
