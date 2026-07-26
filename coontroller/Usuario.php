<?php

header('Content-type: application/json');

header('Access-Control_Allow_Origin: * ');

require_once("../config/conexion.php");

require_once("../models/Usuario.php");

$Usuario=new Usuario();

$body = json_decode(file_get_contents("php://input"), true);

switch($_GET["op"]){
    case "GetAll":
    $datos= $Usuario->get_Usuario();
    echo json_encode($datos);
    break;

    case "Getid":
        $datos= $Usuario->get_Usuario_id_usuario((int)$body["id"]);
        echo json_encode($datos);
 break;

case "Insert":
   
    $nombre=$body ["nombre"];
    $email=$body ["email"];
    $contrasena=$body ["contrasena"];
    $direccion=$body ["direccion"];
    $telefono=$body ["telefono"];
    $fecha_registro=$body ["fecha_registro"];
    $estado=$body ["estado"];

    $Usuario->insertUsuario($nombre,$email,$contrasena,$direccion,$telefono,$fecha_registro,$estado);
      echo json_encode(["message" =>"Usuario agregado"]);
      break;


      case "Delete":

    $id_usuario = $body["id_usuario"];

    $resultado = $Usuario->deleteUsuario($id_usuario);

    if($resultado){
        echo json_encode([
            "message" => "Usuario eliminado correctamente"
        ]);
    }else{
        echo json_encode([
            "message" => "Error al eliminar el usuario"
        ]);
    }

    break;



case "Getid":

    $id_usuario = $body["id_usuario"];

    $datos = $Usuario->getUsuario_id_usuario($id_usuario);

    echo json_encode($datos);

    break;


case "Update":

    $id_usuario = $body["id_usuario"];
    $nombre = $body["nombre"];
    $email = $body["email"];
    $contrasena = $body["contrasena"];
    $direccion = $body["direccion"];
    $telefono = $body["telefono"];
    $fecha_registro = $body["fecha_registro"];
    $estado = $body["estado"];

    $resultado = $Usuario->updateUsuario(
        $id_usuario,
        $nombre,
        $email,
        $contrasena,
        $direccion,
        $telefono,
        $fecha_registro,
        $estado
    );
        if ($resultado) {
        echo json_encode([
            "message" => "Usuario actualizado correctamente"
        ]);
    } else {
        echo json_encode([
            "message" => "Error al actualizar el usuario"
        ]);
    }

    break;




}

?>