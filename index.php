<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

$id_user = $_SESSION['usuario_id'];
$nombre_user = $_SESSION['nombre'];

// Obtener libros
$res_libros = mysqli_query($conexion, "SELECT * FROM libros");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Librería - Dashboard</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; display: flex; margin: 0; background-color: #f4f7fe; }
        
        /* Sidebar Estilo Imagen */
        .sidebar { 
            width: 260px; 
            background: linear-gradient(180deg, #6b5ce7 0%, #4b39b5 100%); 
            color: white; 
            height: 100vh; 
            padding: 30px 20px;
        }
        .sidebar h2 { margin-bottom: 40px; text-align: center; }
        .sidebar p { font-size: 0.9em; opacity: 0.8; }
        .menu-item { display: block; color: white; text-decoration: none; margin: 20px 0; opacity: 0.9; }
        .menu-item:hover { opacity: 1; font-weight: bold; }

        /* Contenido Principal */
        .main-content { flex-grow: 1; padding: 40px; }
        h1 { color: #333; margin-bottom: 30px; }

        .card { 
            background: white; 
            padding: 25px; 
            border-radius: 20px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.05); 
            margin-bottom: 30px;
        }

        select, .btn-solicitar { 
            padding: 12px; 
            border-radius: 8px; 
            border: 1px solid #ddd;
        }

        .btn-solicitar { 
            background-color: #6b5ce7; 
            color: white; 
            border: none; 
            cursor: pointer;
            margin-left: 10px;
        }

        /* Tabla Estilo Imagen */
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background-color: #6b5ce7; color: white; padding: 15px; text-align: left; }
        th:first-child { border-radius: 10px 0 0 0; }
        th:last-child { border-radius: 0 10px 0 0; }
        td { padding: 15px; border-bottom: 1px solid #eee; }
        
        .btn-edit { color: #6b5ce7; text-decoration: none; font-size: 0.8em; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>Librería</h2>
        <p>Usuario: <strong><?php echo $nombre_user; ?></strong></p>
        <nav>
            <a href="#" class="menu-item">Inicio</a>
            <a href="logout.php" class="menu-item">Cerrar Sesión</a>
        </nav>
    </div>

    <div class="main-content">
        <h1>Solicitar Préstamo</h1>

        <div class="card">
            <h3>Libros Disponibles</h3>
            <form action="procesar_prestamo.php" method="POST">
                <select name="id_libro">
                    <option disabled selected>Selecciona un libro</option>
                    <?php while($row = mysqli_fetch_assoc($res_libros)) { ?>
                        <option value="<?php echo $row['id']; ?>"><?php echo $row['titulo']; ?></option>
                    <?php } ?>
                </select>
                <button type="submit" class="btn-solicitar">Solicitar Préstamo</button>
            </form>
        </div>

        <div class="card">
            <h3>Mis Préstamos / Gestión de Libros</h3>
            <table>
                <thead>
                    <tr>
                        <th>Libro</th>
                        <th>Autor</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Re-ejecutar consulta para mostrar la tabla de gestión
                    $res_tabla = mysqli_query($conexion, "SELECT * FROM libros");
                    while($row = mysqli_fetch_assoc($res_tabla)) { ?>
                    <tr>
                        <td><?php echo $row['titulo']; ?></td>
                        <td><?php echo $row['autor']; ?></td>
                        <td><?php echo $row['estado']; ?></td>
                        <td>
                            <a href="editar_libro.php?id=<?php echo $row['id']; ?>" class="btn-edit">Modificar Info</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>