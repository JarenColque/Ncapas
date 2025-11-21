<?php
    require_once '../datos/DB.php';
    require_once '../entidades/Categoria.php';
    require_once '../interfaces/ICategoria.php';
    class LCategoria implements ICategoria{
        public function cargar(){
            $db=new DB(); //declaramos nuestra instancia DB para consumir el método conectar
            $cn=$db->conectar(); //obtenemos la conexión que retorna nuestro método
            $sql="select * from categoria"; //consulta a ejecutar
            $ps=$cn->prepare($sql); //preparamos la query
            $ps->execute(); //ejecutamos la query
            $filas=$ps->fetchAll(); //obtenemos todas las filas de la ejecución
            $categorias= array(); //declaramos una lista de tamaño dinámico
            
            foreach($filas as $c){ //iteramos nuestras filas
                $cat=new Categoria(); //declaramos un objeto de tipo familia para setearle nuestra fila
                $cat->setIdcategoria($c[0]);
                $cat->setNombre($c[1]);
                $cat->setIdfamilia($c[2]);
                array_push($categorias, $cat); //agregamos nuestro objeto con la fila seteada a nuestra lista de familias
            }
            return $categorias; //devolvemos el listado de familias poblado
        }   

        public function guardar(Categoria $categoria){
            $db=new DB();
            $cn=$db->conectar();
            $sql="insert into categoria (nombre, idfamilia) values (:nom, :idf)";
            $ps=$cn->prepare($sql);
            $ps->bindParam(':nom', $categoria->getNombre());
            $ps->bindParam(':idf', $categoria->getIdfamilia());
            $ps->execute();
        }

        public function obtenerPorId($id){
        $db = new DB();
        $cn = $db->conectar();
        $sql = "select * from categoria where idcategoria = :id";
        $ps = $cn->prepare($sql);
        $ps->bindParam(':id', $id);
        $ps->execute();
        $c = $ps->fetch();

        if($c){
            $cat = new Categoria();
            $cat->setIdcategoria($c[0]);
            $cat->setNombre($c[1]);
            $cat->setIdfamilia($c[2]);
            return $cat;
        }

        return null;
        }

        public function modificar(Categoria $categoria){
            $db = new DB();
            $cn = $db->conectar();
            $sql = "update categoria set nombre = :nom, idfamilia = :idf where idcategoria = :id";
            $ps = $cn->prepare($sql);
            $ps->bindParam(':nom', $categoria->getNombre());
            $ps->bindParam(':idf', $categoria->getIdfamilia());
            $ps->bindParam(':id', $categoria->getIdcategoria());
            $ps->execute();
        }

        public function borrar($id){
        $db = new DB();
        $cn = $db->conectar();
        $sql = "delete from categoria where idcategoria = :id";
        $ps = $cn->prepare($sql);
        $ps->bindParam(':id', $id);
        $ps->execute();
        }

    }