<?php
session_start();

// 1) comprobar que el usuario esté logueado y que venga por POST
if (!in_array($_SESSION["rol"] ?? null, ["profesor", "tecnico"], true) || $_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../vista/index.php");
    exit;
}

// 2) Recoger y validar los datos que llegan por POST desde el formulario
$asunto      = trim($_POST["asunto"] ?? "");
$ubicacion   = trim($_POST["ubicacion"] ?? "");
$descripcion = trim($_POST["descripcion"] ?? "");
$prioridad   = trim($_POST["prioridad"] ?? "");
$ubicacion = trim(is_string($_POST["ubicacion"] ?? null) ? $_POST["ubicacion"] : "");

$rol        = $_SESSION["rol"];
$id_usuario = $_SESSION["id_usuario"] ?? null;

$id_profesor = ($rol === "profesor") ? ($_SESSION["id_profesor"] ?? $id_usuario) : null;
$id_tecnico  = ($rol === "tecnico")  ? ($_SESSION["id_tecnico"] ?? $id_usuario)  : null;

if ($asunto === "" || $ubicacion === "" || $descripcion === "" || $prioridad === "") {
    $_SESSION["borrador_incidencia"] = [
        "asunto"      => $asunto,
        "ubicacion"   => $ubicacion,
        "descripcion" => $descripcion,
        "prioridad"   => $prioridad
    ];
    header("Location: ../vista/nueva_incidencia.php?error=campos_vacios");
    exit;
}


if ($ubicacion === "" || mb_strlen($ubicacion, "UTF-8") > 150) {
    $_SESSION["borrador_incidencia"] = [
        "asunto" => $asunto,
        "descripcion" => $descripcion,
        "prioridad" => $prioridad
    ];
    header("Location: ../vista/nueva_incidencia.php?error=ubicacion_invalida");
    exit;
}

$prioridades_validas = ["baja", "media", "alta" ,"critica"];
if (!in_array($prioridad, $prioridades_validas, true)){
    header("Location: ../vista/nueva_incidencia.php?error=prioridad_invalida");
    exit;
}


// 3) conectar a la base de datos con PDO y ejecutar un INSERT usando consultas preparadas
require_once "conexion_bd.php";

$sql = "INSERT INTO incidencias (id_profesor, id_tecnico, asunto, descripcion, ubicacion, prioridad)
        VALUES (:id_profesor, :id_tecnico, :asunto, :descripcion, :ubicacion, :prioridad)";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ":id_profesor" => $id_profesor,
    ":id_tecnico"  => $id_tecnico,
    ":asunto"      => $asunto,
    ":descripcion" => $descripcion,
    ":ubicacion"   => $ubicacion,
    ":prioridad"   => $prioridad
]);

unset($_SESSION["borrador_incidencia"]);

// 4) Redirigir según el rol
if ($rol === "tecnico") {
    header("Location: ../vista/dashboard_tecnico.php?incidencia=guardada");
} else {
    header("Location: ../vista/dashboard_profesor.php?incidencia=guardada");
}
exit;