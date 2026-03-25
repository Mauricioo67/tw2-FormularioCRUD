<?php
// -- nombre  : Johny Mauricio Mita Gutierrez -- Interfaz responsiva y premium 2026-03-17
include 'partials/header.php';
require __DIR__ . '/users/users.php';

if (!isset($_GET['id'])) {
    include "partials/not_found.php";
    exit;
}
$userId = $_GET['id'];

$user = getUserById($userId);
if (!$user) {
    include "partials/not_found.php";
    exit;
}

?>
<div class="container">
    <div class="card">
        <div class="card-header">
            <h3 class="mb-0">Ver usuario: <b><?php echo $user['name'] ?></b></h3>
        </div>
        <div class="card-body">
            <div class="mb-4">
                <a class="btn btn-secondary" href="update.php?id=<?php echo $user['id'] ?>"><i class="fas fa-edit mr-1"></i> Actualizar</a>
                <form style="display: inline-block" method="POST" action="delete.php">
                    <input type="hidden" name="id" value="<?php echo $user['id'] ?>">
                    <button class="btn btn-danger"><i class="fas fa-trash-alt mr-1"></i> Eliminar</button>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table">
            <tbody>
            <tr>
                <th>Nombre:</th>
                <td><?php echo $user['name'] ?></td>
            </tr>
            <tr>
                <th>Usuario:</th>
                <td><?php echo $user['username'] ?></td>
            </tr>
            <tr>
                <th>Correo electrónico:</th>
                <td><?php echo $user['email'] ?></td>
            </tr>
            <tr>
                <th>Teléfono:</th>
                <td><?php echo $user['phone'] ?></td>
            </tr>
            <tr>
                <th>Sitio web:</th>
                <td>
                    <a target="_blank" href="http://<?php echo $user['website'] ?>">
                        <?php echo $user['website'] ?>
                    </a>
                </td>
            </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'partials/footer.php' ?>