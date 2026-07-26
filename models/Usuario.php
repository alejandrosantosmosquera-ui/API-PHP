<?php

require_once("../config/conexion.php");

class Usuario extends conectar {

public function get_Usuario(){
$conectar=parent::conexion();
parent::set_name();
$sql="SELECT*FROM Usuarios";
$consulta=$conectar->prepare($sql);
$consulta->execute();
return $consulta->fetchAll(PDO::FETCH_ASSOC);
}

public function get_Usuario_id_usuario($id){
$conectar=parent::conexion();
parent::set_name();
$sql="SELECT*FROM Usuarios WHERE id_usuario=? ";
$consulta=$conectar->prepare($sql);
$consulta->bindValue(1,$id, PDO::PARAM_INT);
$consulta->execute();
return $consulta->fetchAll(PDO::FETCH_ASSOC);
}

public function insertUsuario($nombre,$email,$contrasena,$direccion,$telefono,$fecha_registro,$estado){
$conectar=parent::conexion();
parent::set_name();
$sql="INSERT INTO Usuarios(nombre,email,`contraseña`,direccion,telefono,fecha_registro,estado)VALUES(?,?,?,?,?,?,?)";
$consulta=$conectar->prepare($sql);

$consulta->bindValue(1,$nombre, PDO::PARAM_STR);
$consulta->bindValue(2,$email, PDO::PARAM_STR);
$consulta->bindValue(3,$contrasena, PDO::PARAM_STR);
$consulta->bindValue(4,$direccion, PDO::PARAM_STR);
$consulta->bindValue(5,$telefono, PDO::PARAM_STR);
$consulta->bindValue(6,$fecha_registro, PDO::PARAM_STR);
$consulta->bindValue(7,$estado, PDO::PARAM_STR);
return $consulta->execute();
}



public function DeleteUsuario($id_usuario){
$conectar=parent::conexion();
parent::set_name();
$sql = "DELETE FROM Usuarios WHERE id_usuario = ?";
$consulta=$conectar->prepare($sql);
$consulta->bindValue(1, $id_usuario, PDO::PARAM_INT);
return $consulta->execute();

}


public function getUsuario_id_usuario($id_usuario){

    $conectar = parent::conexion();
    parent::set_name();

    $sql = "SELECT * FROM Usuarios WHERE id_usuario = ?";

    $consulta = $conectar->prepare($sql);
    $consulta->bindValue(1, $id_usuario, PDO::PARAM_INT);
    $consulta->execute();

    return $consulta->fetchAll(PDO::FETCH_ASSOC);
}


public function updateUsuario($id_usuario, $nombre, $email, $contrasena, $direccion, $telefono, $fecha_registro, $estado){

    $conectar = parent::conexion();
    parent::set_name();

    $sql = "UPDATE Usuarios
            SET nombre = ?,
                email = ?,
                `contraseña` = ?,
                direccion = ?,
                telefono = ?,
                fecha_registro = ?,
                estado = ?
            WHERE id_usuario = ?";

    $consulta = $conectar->prepare($sql);

    $consulta->bindValue(1, $nombre, PDO::PARAM_STR);
    $consulta->bindValue(2, $email, PDO::PARAM_STR);
    $consulta->bindValue(3, $contrasena, PDO::PARAM_STR);
    $consulta->bindValue(4, $direccion, PDO::PARAM_STR);
    $consulta->bindValue(5, $telefono, PDO::PARAM_STR);
    $consulta->bindValue(6, $fecha_registro, PDO::PARAM_STR);
    $consulta->bindValue(7, $estado, PDO::PARAM_STR);
    $consulta->bindValue(8, $id_usuario, PDO::PARAM_INT);

    return $consulta->execute();
}



}



?>