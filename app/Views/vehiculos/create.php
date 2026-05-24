<!DOCTYPE html>
<html>
<head><title>Añadir Vehículo</title></head>
<body>
    <h2>Añadir Vehículo</h2>
    <form action="<?= base_url('vehiculos/store') ?>" method="post">
        <label>Marca:</label><br>
        <input type="text" name="marca" required><br><br>

        <label>Modelo:</label><br>
        <input type="text" name="modelo" required><br><br>

        <label>Placa:</label><br>
        <input type="text" name="placa" required><br><br>

        <label>Año de Fabricación:</label><br>
        <input type="number" name="anio_fabricacion" required><br><br>

        <button type="submit">Guardar Vehículo</button>
    </form>
    <br>
    <a href="<?= base_url('vehiculos') ?>">Volver</a>
</body>
</html>