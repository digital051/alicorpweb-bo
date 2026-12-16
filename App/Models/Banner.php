<?php

namespace App\Models;

use PDO;

/**
 * Example user model
 *
 * PHP version 7.0
 */
class Banner extends \Core\Model
{

    public static function getAll()
    {
        $db = static::getDB();
        $stmt = $db->query("SELECT * FROM ld_ali_banner WHERE status IN ('1','2') AND pais = 2 ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function registrar($params)
    {
        $paramKeys = array_keys($params);
        $fields = '`' . implode('`, `', $paramKeys) . '`';
        $values = ':' . implode(', :', $paramKeys);
        $data = [];
        foreach ($params as $field => $value) {
            $data[':' . $field] = $value;
        }

        $db = static::getDB();
        $sql = "INSERT INTO ld_ali_banner ($fields) VALUES($values)";
        $stmt = $db->prepare($sql);
        $stmt->execute($data);
        return $db->lastInsertId();
    }
    public static function update($id, $data)
    {
        $db = static::getDB();
        $sql = "UPDATE ld_ali_banner SET titulo = :titulo, desc_corta = :desc_corta,
                encabezado = :encabezado, descripcion = :descripcion, url = :url,
                imagen_web = :imagen_web, imagen_mobile = :imagen_mobile,
                pais = 2, idioma = :idioma, status = :status
                WHERE id = :id AND pais = 2";
        $stmt = $db->prepare($sql);
        return $stmt->execute([
            ':titulo' => $data['titulo'],
            ':desc_corta' => $data['desc_corta'],
            ':encabezado' => $data['encabezado'],
            ':descripcion' => $data['descripcion'],
            ':url' => $data['url'],
            ':imagen_web' => $data['imagen_web'],
            ':imagen_mobile' => $data['imagen_mobile'],
            ':idioma' => $data['idioma'],
            ':status' => $data['status'],
            ':id' => $id,
        ]);
    }

    public function getById($id)
    {
        $db = static::getDB();

        $sql = "SELECT * FROM ld_ali_banner WHERE id = :id AND pais = 2 LIMIT 1";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(":id", $id, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function delete($id)
    {
        $db = static::getDB();
        $stmt = $db->prepare("UPDATE ld_ali_banner SET status = '3' WHERE id = :id AND pais = 2");
        return $stmt->execute([':id' => $id]);
    }

    public static function getAllultimobanner()
    {
        $db = static::getDB();
        $stmt = $db->query("SELECT * FROM ld_ali_banner WHERE status = '1' AND pais = '1' and idioma='espanol'  ORDER BY created_at DESC;");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function getAllultimobannerecu()
    {
        $db = static::getDB();
        $stmt = $db->query("SELECT * FROM ld_ali_banner WHERE status = '1' AND pais = '3' and idioma='espanol' ORDER BY created_at DESC;");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function getAllultimobannerbol()
    {
        $db = static::getDB();
        $stmt = $db->query("SELECT * FROM ld_ali_banner WHERE status = '1' AND pais = '2' and idioma='espanol' ORDER BY created_at DESC;");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getAllbanners()
    {
        $db = static::getDB();
        $stmt = $db->query("SELECT * FROM ld_ali_banner where status in ('1') order by created_at desc");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getAllultimobannerEn()
    {
        $db = static::getDB();
        $stmt = $db->query("SELECT * FROM ld_ali_banner WHERE status = '1' AND pais = '1' AND idioma='ingles' ORDER BY created_at DESC;");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getAllUltimoBannerEcuEn()
    {
        $db = static::getDB();
        $stmt = $db->query("SELECT * FROM ld_ali_banner WHERE status = '1' AND pais = '3' AND idioma='ingles' ORDER BY created_at DESC;");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function getAllUltimoBannerBolEn()
    {
        $db = static::getDB();
        $stmt = $db->query("SELECT * FROM ld_ali_banner WHERE status = '1' AND pais = '2' AND idioma='ingles' ORDER BY created_at DESC;");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}
