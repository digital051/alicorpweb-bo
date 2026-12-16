<?php

namespace App\Models;

use PDO;

/**
 * Example user model
 *
 * PHP version 7.0
 */
class Usuarios extends \Core\Model
{

    /**
     * Get all the users as an associative array
     *
     * @return array
     */
    public static function getValidacion($email,$pass)
    {
        $db = static::getDB();
        $stmt = $db->query("SELECT * FROM ld_ali_usuarios where email = '".$email."' and pass = '".$pass."' ");
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public static function registrar($params)
    {
        $paramKeys = array_keys($params);
        $fields = '`'.implode('`, `', $paramKeys).'`';
        $values = ':' . implode(', :', $paramKeys);
        $data = [];
        foreach ($params as $field => $value) {
            $data[':'. $field] = $value;
        }

        $db = static::getDB();
        $sql = "INSERT INTO ld_ali_usuarios ($fields) VALUES($values)";
        $stmt = $db->prepare($sql);
        $stmt->execute($data);
        return $db->lastInsertId();
    }
    public static function getlistado()
    {
        $db = static::getDB();
        $stmt = $db->query("SELECT id,nombre,email,rol,status FROM ld_ali_usuarios where rol !=10 and status in ('1','2')");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    }
    public static function editarlistado($data_usuario)
    {
        $db = static::getDB();

        if (isset($data_usuario['pass'])){
            $stmt = $db->query("UPDATE ld_ali_usuarios SET nombre='".$data_usuario['nombre']."' ,email='".$data_usuario['email'] . "',pass='".$data_usuario['pass'] . "',rol='".$data_usuario['rol'] . "',status='".$data_usuario['status'] . "' Where id ='".$data_usuario['id'] . "'" );

        }else{
            $stmt = $db->query("UPDATE ld_ali_usuarios SET nombre='".$data_usuario['nombre']."' ,email='".$data_usuario['email'] . "',rol='".$data_usuario['rol'] . "',status='".$data_usuario['status'] . "' Where id ='".$data_usuario['id'] . "'" );

        }

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function listadousuarioeditar($idedit)
    {
        $db = static::getDB();
        $stmt = $db->query("SELECT * FROM ld_ali_usuarios where id = '$idedit';");
        return $stmt->fetch(PDO::FETCH_ASSOC);

    }
    public static function delete($id)
    {
        $db = static::getDB();

        $stmt = $db->query("UPDATE ld_ali_usuarios SET status='3' Where id ='" . $id . "'");

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

}

