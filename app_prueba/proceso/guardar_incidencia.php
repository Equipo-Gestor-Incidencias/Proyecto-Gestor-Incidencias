<?php
session_start();

// 1) comprobar que el usuario esté logueado y que venga por POST
if (!in_array($_SESSION["rol"] ?? null, ["profesor", "tecnico"], true) || $_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../vista/index.php");
    exit;
}

// 2) recoger y validar los datos que llegan por POST desde el formulario
$asunto      = trim($_POST["asunto"] ?? "");
$descripcion = trim($_POST["descripcion"] ?? "");
$prioridad   = trim($_POST["prioridad"] ?? "");

$rol        = $_SESSION["rol"];
$id_usuario = $_SESSION["id_usuario"] ?? null;

$id_profesor = ($rol === "profesor") ? ($_SESSION["id_profesor"] ?? $id_usuario) : null;
$id_tecnico  = ($rol === "tecnico")  ? ($_SESSION["id_tecnico"] ?? $id_usuario)  : null;

if ($asunto === "" || $descripcion === "" || $prioridad === "") {
    if ($rol === "tecnico") {
        header("Location: ../vista/dashboard_tecnico.php?error=campos_vacios");
    } else {
        header("Location: ../vista/dashboard_profesor.php?error=campos_vacios");
    }
    exit;
}


$prioridades_validas = ["baja", "media", "alta" ,"critica"];
if (!in_array($prioridad, $prioridades_validas, true)){
    header("Location: ../vista/nueva_incidencia.php?error=prioridad_invalida");
    exit;
}


// 3) conectar a la base de datos con PDO y ejecutar un INSERT usando consultas preparadas
require_once "conexion_bd.php";

$sql = "INSERT INTO incidencias (id_profesor, id_tecnico, asunto, descripcion, prioridad)
        VALUES (:id_profesor, :id_tecnico, :asunto, :descripcion, :prioridad)";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ":id_profesor" => $id_profesor,
    ":id_tecnico"  => $id_tecnico,
    ":asunto"      => $asunto,
    ":descripcion" => $descripcion,
    ":prioridad"   => $prioridad
]);

// 4) redirigir según el rol
if ($rol === "tecnico") {
    header("Location: ../vista/dashboard_tecnico.php?incidencia=guardada");
} else {
    header("Location: ../vista/dashboard_profesor.php?incidencia=guardada");
}
exit;