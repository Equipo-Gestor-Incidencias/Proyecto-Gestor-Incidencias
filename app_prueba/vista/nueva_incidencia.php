<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>

<body>

    <div class="contenedor_nueva_incidencia">
        <form class="form_incidencia" method="POST" action="../proceso/guardar_incidencia.php">
            <label class="label_incidencia" for="asunto">Asunto</label>
            <input type="text" name="asunto" id="asunto" required placeholder="titulo del problema"> 

            <label class="label_incidencia" for="prioridad">Prioridad</label>
            <select name="prioridad" id="prioridad" required>
                <option value="">Selecciona una prioridad</option>
                <option value="baja">Baja</option>
                <option value="critica">Critica</option>
                <option value="alta">Alta</option>
            </select>
            

            <label class="label_incidencia" for="descripcion">Descripcion detallada</label>
            <textarea rows="10" cols="50" type="textarea" name="descripcion" id="descripcion" required placeholder="descripcion de la incidencia"></textarea>

            <button type="submit">enviar</button>


        </form>

    </div>

</body>

</html>