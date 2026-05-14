<html>
<head>
<title>Pruebas</title>
</head>
<body>
<?php
// Clase base Persona
class Persona {
  // Atributos protegidos (solo accesibles desde la clase o clases hijas)
  protected $nombre;
  protected $edad;

  // Método para cargar los datos personales
  public function cargarDatosPersonales($nom, $ed) {
    $this->nombre = $nom;
    $this->edad = $ed;
  }

  // Método para imprimir los datos personales
  public function imprimirDatosPersonales() {
    echo 'Nombre: ' . $this->nombre . '<br>';
    echo 'Edad: ' . $this->edad . '<br>';
  }
}

// Clase Empleado que hereda de Persona
class Empleado extends Persona {
  // Atributo protegido adicional
  protected $sueldo;

  // Método para asignar el sueldo
  public function cargarSueldo($su) {
    $this->sueldo = $su;
  }

  // Método para imprimir el sueldo
  public function imprimirSueldo() {
    echo 'Sueldo: ' . $this->sueldo . '<br>';
  }
}

/* --- Uso correcto de las clases --- */
$empleado1 = new Empleado();                 // Se crea el objeto
$empleado1->cargarDatosPersonales('Ana', 34); // Se cargan nombre y edad
$empleado1->cargarSueldo(2500);              // Se carga el sueldo

// Impresión de datos
echo '<h2>Datos del Empleado</h2>';
$empleado1->imprimirDatosPersonales();
$empleado1->imprimirSueldo();


//En resumen: El error principal era esta línea: $empleado1->edad = 34;
//No se puede acceder directamente a un atributo protected. Por eso se corrigió usando el método público: $empleado1->cargarDatosPersonales('Ana', 34);

?>
</body>
</html>
