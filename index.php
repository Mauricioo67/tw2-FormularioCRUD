<?php
// -- nombre  : Johny Mauricio Mita Gutierrez -- Interfaz responsiva y premium 2026-03-17
require 'users/users.php';

$users = getUsers();

include 'partials/header.php';
?>


<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Lista de Usuarios</h3>
            <a class="btn btn-success" href="create.php">
                <i class="fas fa-plus mr-1"></i> Crear nuevo usuario
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table" id="usersTable">
        <thead>
        <tr>
            <th>Imagen</th>
            <th>Nombre</th>
            <th>Usuario</th>
            <th>Correo electrónico</th>
            <th>Teléfono</th>
            <th>Sitio web</th>
            <th>Acciones</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($users as $user): ?>
            <tr>
                <td>
                    <?php if (isset($user['extension'])): ?>
                        <img style="width: 60px" src="<?php echo "users/images/${user['id']}.${user['extension']}" ?>" alt="">
                    <?php endif; ?>
                </td>
                <td><?php echo $user['name'] ?></td>
                <td><?php echo $user['username'] ?></td>
                <td><?php echo $user['email'] ?></td>
                <td><?php echo $user['phone'] ?></td>
                <td>
                    <a target="_blank" href="http://<?php echo $user['website'] ?>">
                        <?php echo $user['website'] ?>
                    </a>
                </td>
                <td>
                    <a href="view.php?id=<?php echo $user['id'] ?>" class="btn btn-sm btn-outline-info" title="Ver"><i class="fas fa-eye"></i></a>
                    <a href="update.php?id=<?php echo $user['id'] ?>"
                       class="btn btn-sm btn-outline-secondary" title="Actualizar"><i class="fas fa-edit"></i></a>
                    <form method="POST" action="delete.php" style="display: inline-block">
                        <input type="hidden" name="id" value="<?php echo $user['id'] ?>">
                        <button class="btn btn-sm btn-outline-danger" title="Eliminar"><i class="fas fa-trash-alt"></i></button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $('#usersTable').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
            }
        });
    });
</script>

<?php include 'partials/footer.php' ?>