<!DOCTYPE html>
<html>
<head><title>Gestión de Flota</title></head>
<body>
    <h2>Gestión de Flota - Vehículos</h2>
    <a href="<?= base_url('vehiculos/create') ?>">Añadir Nuevo Vehículo</a>
    <br><br>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Marca</th>
            <th>Modelo</th>
            <th>Placa</th>
            <th>Año Fabricación</th>
            <th>Acciones</th>
        </tr>
        <?php foreach ($vehiculos as $v): ?>
        <tr>
            <td><?= $v['id'] ?></td>
            <td><?= $v['marca'] ?></td>
            <td><?= $v['modelo'] ?></td>
            <td><?= $v['placa'] ?></td>
            <td><?= $v['anio_fabricacion'] ?></td>
            <td>
                <a href="<?= base_url('vehiculos/edit/'.$v['id']) ?>">Editar</a> | 
                <a href="<?= base_url('vehiculos/delete/'.$v['id']) ?>" onclick="return confirm('¿Seguro que deseas eliminarlo?')">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>