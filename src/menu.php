<?php 
//Detectando la página en la que estamos
$pagina_actual = basename($_SERVER['PHP_SELF']);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$paginas = [
    '/index.php' => 'Inicio',
    '/src/calculadora.php' => 'Calculadora',
    '/src/edad.php' => 'Edad',
    '/src/imprimir_numeros.php' => 'Números'
];

echo "<h1>La página actual está en $pagina_actual </h1>";

?>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Primera Tarea</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav">
            <?php foreach ($paginas as $ruta => $titulo): ?>
                <li class="nav-item">
                    <a class="nav-link btn btn-lg btn-<?php echo (str_contains($ruta, $pagina_actual)) ? 'primary' : 'secondary'?>" href="<?php echo $ruta ?>"><?php echo $titulo ?></a>
                </li>
            <?php endforeach; ?>                        
        </ul>
        </div>
    </div>
</nav>