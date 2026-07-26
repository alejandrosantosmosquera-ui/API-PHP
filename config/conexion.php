<?php
class conectar{

protected $dbh;


protected function conexion(){
    try{
$conectar=$this->dbh=new PDO("mysql:host=localhost;dbname=tiendavive","root","123456789" );
return $conectar;


    }catch(PDOException $e){

print "!error DB:" .$e->getMessage(). "<br/>";

die();

    }
}

public function set_name (){
    return $this->dbh->query("SET NAMES 'utf8'");
}

}


?>