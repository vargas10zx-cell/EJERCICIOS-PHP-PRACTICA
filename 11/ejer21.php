<html>
<head><title>Pruebas</title></head>
<body>
<?php
// Clase base 'Operacion' que servirá como plantilla para distintos tipos de operaciones matemáticas.
class Operacion {
  // Atributos protegidos: solo pueden ser accedidos desde esta clase o clases hijas.
  protected $valor1;
  protected $valor2;
  protected $resultado;

  // Método público para asignar un valor al primer número.
  public function cargar1($v) { 
    $this->valor1 = $v; 
  }

  // Método público para asignar un valor al segundo número.
  public function cargar2($v) { 
    $this->valor2 = $v; 
  }

  // Método público para mostrar el resultado.
  public function imprimirResultado() { 
    echo $this->resultado . '<br>'; 
  }
}

// Clase 'Suma' que hereda de 'Operacion'.
// Aquí definimos cómo se realiza la operación de suma.
class Suma extends Operacion {
  public function operar() { 
    $this->resultado = $this->valor1 + $this->valor2; 
  }
}

// Se crea un objeto de tipo Suma.
$suma = new Suma();

// Se cargan los valores usando los métodos públicos (NO acceso directo a las variables protegidas).
$suma->cargar1(10);   // Asigna 10 a $valor1
$suma->cargar2(10);   // Asigna 10 a $valor2

// Se ejecuta la operación (realiza la suma).
$suma->operar();

// Se muestra el resultado final.
echo 'El resultado de la suma de 10+10 es: ';
$suma->imprimirResultado();

// 1. Cambio en la forma de asignar el valor a $valor1 Antes tenías:   $suma->valor1 = 10;
// Se cambio a $suma->cargar1(10);
// $valor1 está declarado como protected, lo que significa que solo puede usarse dentro de la clase o sus subclases, no directamente desde fuera.
// Por eso daba error.
// La solución correcta es usar el método público cargar1(), que sí tiene acceso a $valor1.

?>
</body>
</html>
