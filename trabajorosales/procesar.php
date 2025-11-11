<?php
$host = "localhost";
$user = "root";     
$pass = "";          
$db   = "bd_rosales"; 

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    
    if ($action === "register") {
        $name     = trim($_POST["name"]);
        $email    = trim($_POST["email"]);
        $password = $_POST["password"];


        $hash = password_hash($password, PASSWORD_DEFAULT);

    
        $check = $conn->prepare("SELECT id FROM users WHERE email=?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            echo "Ese correo ya está registrado.";
        } else {
            $stmt = $conn->prepare("INSERT INTO users (name, email, password_hash) VALUES (?,?,?)");
            $stmt->bind_param("sss", $name, $email, $hash);
            if ($stmt->execute()) {
                echo "Registro exitoso. Ahora puedes iniciar sesión.";
            } else {
                echo "Error: " . $conn->error;
            }
            $stmt->close();
        }
        $check->close();
    }


    if ($action === "login") {
        $email    = trim($_POST["email"]);
        $password = $_POST["password"];

        $stmt = $conn->prepare("SELECT id, name, password_hash FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user   = $result->fetch_assoc();

        if ($user && password_verify($password, $user["password_hash"])) {
            $_SESSION["user_id"]   = $user["id"];
            $_SESSION["user_name"] = $user["name"];
            echo "Bienvenido, " . htmlspecialchars($user["name"]) . "!";
        } else {
            echo "Correo o contraseña incorrectos.";
        }
        $stmt->close();
    }
}

$conn->close();