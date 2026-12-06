<?php
session_start();

//si la sesion no exite o el rol no es tecnico o no esta mandado por POST
if(!isset($_SESSION['rol']) || $_SESSION['rol'] !== "tecnico" || $_SERVER["REQUEST_METHOD"] !== "POST"){
    header("Location: ../vista/index.php");
    exit;
}

//validar datos de entrada en la base de datos
$id= filter_input(INPUT_POST, "id",  FILTER_VALIDATE_INT);
$estado = trim($_POST["estado"] ?? "");
$estados_permitidos = ["abierta", "en_proceso", "resuelta"];

//si el id o el el estado no es permitido ir al dashboard tecnico
if (!$id || !in_array($estado, $estados_permitidos, true)){
    header("Location: ../vista/dashboard_tecnico.php?error=estado_invalido");
    exit;
}

//conexion a base de datos
require_once "conexion_bd.php";
$id_tecnico = $_SESSION["id_usuario"] ?? null;

//consulta preparada
$sql = "UPDATE incidencias
        SET estado = :estado, id_tecnico = :id_tecnico
        WHERE id = :id";

$stmt = $pdo->prepare($sql);
$stmt->execute ([
    ":estado" => $estado,
    ":id_tecnico" => $id_tecnico,
    ":id" => $id
]);

header("Location: ../vista/dashboard_tecnico.php?estado=actualizado");
exit;