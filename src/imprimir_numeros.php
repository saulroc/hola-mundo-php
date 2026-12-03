<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Trabajos - Imprimir números</title>
        <link href="../css/bootstrap.min.css" rel="stylesheet" >
    </head>
    <body class="bg-light">
        <div class="container mt-5">
        
            <?php require 'menu.php';?>

            <form method="POST" actions="">
                <p>Vamos a imprimir por pantalla los números de uno en uno en orden ascendente hasta llegar a un límite y luego en orden descendente.</p>
                <div class="form-group">    
                    <label for="limite">Número límite:</label>
                    <input class="form-control" type="number" value="<?php echo $_POST['limite'] ?? '' ?>" id="limite" name="limite" placeholder="Límite...">
                </div>
                
                <button class="btn btn-primary" type="submit">Imprimir números</button>
            </form>

            <?php
                try
                {
                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                        $limite = $_POST['limite'];
                        $limiteSuperior = $limite;
                        $limiteInferior = 0;

                        if ($limite < 0) {
                            $limiteInferior = $limite;
                            $limiteSuperior = 0;
                        }                            

                        echo "<p>Ascendente: ";
                        for ($i = $limiteInferior; $i <= $limiteSuperior;$i++) {
                            echo " $i ";
                        }
                        echo "</p>";

                        echo "<p>Descendente: ";
                        for ($i = $limiteSuperior; $i >= $limiteInferior;$i--) {
                            echo " $i ";
                        }
                        echo "</p>";
                    }
                } catch (Exception $e) {
                    echo $e->getMessage();
                }
                
            ?>
                              
        </div>
        
        <!-- Bootstrap JS Bundle CDN -->
        <script src="../js/bootstrap.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZálesaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    </body>
</html>