<?php
require_once('conexion.php');

//operacion update del CRUD
$id = $_GET['id'];

if($_SERVER['REQUEST_METHOD'] === 'POST'){

        $nombres = ($_POST['nombres'] ?? '');
        $correo = ($_POST['correo'] ?? '');
        $telefono = ($_POST['telefono'] ?? '');
        $direccion = ($_POST['direccion'] ?? '');

        $query = $conn->prepare("UPDATE usuarios SET nombres=:nombres, correo=:correo, telefono=:telefono, direccion=:direccion WHERE id = :id");

        $query->bindParam(':nombres', $nombres);
        $query->bindParam(':correo', $correo);
        $query->bindParam(':telefono', $telefono);
        $query->bindParam(':direccion', $direccion);
        $query->bindParam(':id', $id);

        $query->execute();

        header('Location: index.php');

        exit;
}

?>


<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Aplicacion usuarios</title>
        
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            
        </header>
        <main class="container">
         <br><br>
         <h1 class="text-center">APLICACION USUARIOS</h1>
         <h3 class="text-center">Edicion de usuario(UPDATE)</h3>
         <br><br>
           
          <form action="" method="post">
                <div class="mb-3">
                <label for="nombres" class="form-label">Nombre</label>
                <input type="text" class="form-control" name="nombres" id="nombres" aria-describedby="helpId" placeholder="Digite su nombre completo" required/>
                </div>

                <div class="mb-3">
                <label for="correo" class="form-label">Correo</label>
                <input type="text" class="form-control" name="correo" id="correo" aria-describedby="helpId" placeholder="Digite su correo electronico" required/>
                </div>
          
                <div class="mb-3">
                <label for="telefono" class="form-label">Telefono</label>
                <input type="text" class="form-control" name="telefono" id="telefono" aria-describedby="helpId" placeholder="Digite su numero telefonico" required/>
                </div>
    
                <div class="mb-3">
                <label for="direccion" class="form-label">Direccion</label>
                <input type="text" class="form-control" name="direccion" id="direccion" aria-describedby="helpId" placeholder="Escriba su direccion" required/>
                </div>
     
           <br>
          <div class="text-center">
            <button type="submit" class="btn btn-warning">Actualizar</button>
            
            <a name="" id="" class="btn btn-danger" href="index.php" role="button">Cancelar</a >
            
          </div>
          
         </form>
        
        </main>
        <footer>
           
        </footer>
        
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>