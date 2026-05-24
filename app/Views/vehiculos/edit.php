<!DOCTYPE html>
<html>
<head><title>Editar Vehículo</title></head>
<body>
    <h2>Editar Vehículo</h2>
    <form action="<?= base_url('vehiculos/update/'.$vehiculo['id']) ?>" method="post">
        <label>Marca:</label><br>
        <input type="text" name="marca" value="<?= $vehiculo['marca'] ?>" required><br><br>

        <label>Modelo:</label><br>
        <input type="text" name="modelo" value="<?= $vehiculo['modelo'] ?>" required><br><br>

        <label>Placa:</label><br>
        <input type="text" name="placa" value="<?= $vehiculo['placa'] ?>" required><br><br>

        <label>Año de Fabricación:</label><br>
        <input type="number" name="anio_fabricacion" value="<?= $vehiculo['anio_fabricacion'] ?>" required><br><br>

        <button type="submit">Actualizar Vehículo</button>
    </form>
    <br>
    <a href="<?= base_url('vehiculos') ?>">Volver</a>
</body>
</html>