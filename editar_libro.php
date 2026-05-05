<?php
include 'conexion.php';
$id = $_GET['id'];
$res = mysqli_query($conexion, "SELECT * FROM libros WHERE id = $id");
$libro = mysqli_fetch_assoc($res);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];
    mysqli_query($conexion, "UPDATE libros SET titulo='$titulo', autor='$autor' WHERE id=$id");
    header("Location: index.php");
}
?>

<div class="card">
    <h2>Editar Libro</h2>
    <form method="POST">
        <input type="text" name="titulo" value="<?php echo $libro['titulo']; ?>">
        <input type="text" name="autor" value="<?php echo $libro['autor']; ?>">
        <button type="submit">Guardar Cambios</button>
    </form>
</div>