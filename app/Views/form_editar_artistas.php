<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar Artista</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <div class="container">
        <div class="row">
            <div class="col-4 offset-4">
                <h1>Editar Artista</h1>
                <form action="<?=base_url('modificar_artistas')?>" method="post">
                    <label for="txt_codigo" class="form-label">Código</label>
                    <input type="text" name="txt_codigo" id="txt_codigo" class="form-control" 
                    value="<?=$datos['artista_id'];?>" readonly>
                    <label for="txt_nombre" class="form-label">Nombre</label>
                    <input type="text" name="txt_nombre" id="txt_nombre" class="form-control" 
                    value="<?=$datos['nombre'];?>">
                    <label for="txt_apellido" class="form-label">Apellido</label>
                    <input type="text" name="txt_apellido" id="txt_apellido" class="form-control" 
                    value="<?=$datos['apellido'];?>">
                    <label for="txt_nacimiento" class="form-label">Fecha de Nacimiento</label>
                    <input type="text" name="txt_nacimiento" id="txt_nacimiento" class="form-control" 
                    value="<?=$datos['fecha_nacimiento'];?>">
                     <label for="txt_muerte" class="form-label">Fecha de Muerte</label>
                    <input type="text" name="txt_muerte" id="txt_muerte" class="form-control" 
                    value="<?=$datos['fecha_muerte'];?>">
                     <label for="txt_pais" class="form-label">Id. de Pais</label>
                    <input type="text" name="txt_pais" id="txt_pais" class="form-control" 
                    value="<?=$datos['pais_id'];?>">
                                        
                    <button type="submit" class="form-control btn btn-primary mt-2">Guardar Cambios</button>
                </form>
            </div>
        </div>   
    </div>   
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>