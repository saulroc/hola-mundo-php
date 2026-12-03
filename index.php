<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Trabajos - Página principal</title>
        <link href="./css/bootstrap.min.css" rel="stylesheet" >
    </head>
    <body class="bg-light">
        <div class="container mt-5">
            <?php require './src/menu.php';
            ?>

            <?php            
                if (isset($_SESSION['user'])) {
                    echo "<h1>Hola " . htmlspecialchars($_SESSION['user'], ENT_QUOTES, 'UTF-8') . "</h1>";
                } else {
                    echo "<h1>Hola mundo</h1>";     
                }
                
                       
                ?>
            
        </div>
        
        <!-- Bootstrap JS Bundle CDN -->
        <script src="./js/bootstrap.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZálesaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    </body>
</html>