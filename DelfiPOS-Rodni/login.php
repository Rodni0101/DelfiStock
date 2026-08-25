<?php

session_start();

require_once "Configuracion/conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $correo = trim($_POST["usuario"]);
    $contrasena = $_POST["contrasena"];

    $sql = "SELECT id_usuario, nombre, apellido, correo, contraseña, estado, id_rol, id_sucursal
            FROM usuarios
            WHERE correo = ?
            LIMIT 1";

    $stmt = $conexion->prepare($sql);

    $stmt->bind_param("s", $correo);

    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows == 1) {

        $usuario = $resultado->fetch_assoc();

        // Verificar que el usuario esté activo
        if ($usuario["estado"] !== "Activo") {
            die("Tu usuario está inactivo.");
        }

        // Verificar contraseña
        if (password_verify($contrasena, $usuario["contraseña"])) {

            // Guardar información en sesión
            $_SESSION["id_usuario"] = $usuario["id_usuario"];
            $_SESSION["nombre"] = $usuario["nombre"];
            $_SESSION["apellido"] = $usuario["apellido"];
            $_SESSION["correo"] = $usuario["correo"];
            $_SESSION["id_rol"] = $usuario["id_rol"];
            $_SESSION["id_sucursal"] = $usuario["id_sucursal"];

            // Redireccionar según el rol
            switch ($usuario["id_rol"]) {

                case 1:
                    header("Location: dashboard.php");
                    break;

                case 2:
                    header("Location: dashboard.php");
                    break;

                case 3:
                    header("Location: repartidor/dashboard.php");
                    break;

                default:
                    die("El usuario no tiene un rol válido.");
            }

            exit();

        } else {

            die("Correo o contraseña incorrectos.");
        }

    } else {

        die("Correo o contraseña incorrectos.");
    }

    $stmt->close();
}

$conexion->close();

?>