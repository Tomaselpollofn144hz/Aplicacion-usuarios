<?php

//operacion READ del crud
require_once('conexion.php');
$queary = $conn->prepare("SELECT * FROM usuarios");
$queary->execute();
$usuarios = $queary->fetchALL();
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
         <h3 class="text-center">Listado de usuarios (READ)</h3>
         <br><br>
           
          <a name="" id="" class="btn btn-primary" href="crear.php" role="button" >Crear nuevo usuario</a>
          <br><br>
          <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Correo</th>
                        <th scope="col">Telefono</th>
                        <th scope="col">Direccion</th>
                        <th scope="col">Fecha de registro</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($usuarios as $usuario): ?>
                    <tr>
                        <td><?php echo $usuario['id']?></td>
                        <td><?php echo $usuario['nombres']?></td>
                        <td><?php echo $usuario['correo']?></td>
                        <td><?php echo $usuario['telefono']?></td>
                        <td><?php echo $usuario['direccion']?></td>
                        <td><?php echo $usuario['fecha_registro']?></td>
                        <td>
                          <a name="" id="" class="btn btn-success" href="editar.php?id=<?php echo $usuario['id']; ?> " role="button" >Editar</a>
                          <a name="" id="" class="btn btn-danger" href="eliminar.php?id=<?php echo $usuario['id']; ?> " role="button" >Eliminar</a>
                            
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
          </div>
          
        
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
