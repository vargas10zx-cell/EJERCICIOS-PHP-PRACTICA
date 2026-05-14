<?php
class Banner {
  private $ancho;
  private $alto;
  private $mensaje;
  private $imagen;
  private $colorTexto;
  private $colorFondo;

  public function __construct($an, $al, $men)
  {
    $this->ancho = $an;
    $this->alto = $al;
    $this->mensaje = $men;

    // Crear imagen
    $this->imagen = imageCreate($this->ancho, $this->alto);

    // Colores
    $this->colorTexto = imageColorAllocate($this->imagen, 255, 255, 0); // Amarillo
    $this->colorFondo = imageColorAllocate($this->imagen, 255, 0, 0);   // Rojo

    // Rellenar el fondo
    imageFill($this->imagen, 0, 0, $this->colorFondo);
  }

  public function graficar()
  {
    // Escribir el texto en la imagen
    imageString($this->imagen, 5, 20, 15, $this->mensaje, $this->colorTexto);

    // Mostrar la imagen en el navegador
    header("Content-type: image/png");
    imagePNG($this->imagen);
  }

  public function __destruct()
  {
    imageDestroy($this->imagen);
  }
}

$baner1 = new Banner(428, 45, 'Sistema de Ventas por Mayor y Menor');
$baner1->graficar();
?>
