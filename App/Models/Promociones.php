<?php

namespace App\Models;

use PDO;

/**
 * Example user model
 *
 * PHP version 7.0
 */
class Promociones extends \Core\Model
{

    public function getBySlug($slug)
    {
        $db = static::getDB();

        $sql = "SELECT * FROM ld_ali_promociones where status='1' and slug=:slug LIMIT 1";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(":slug", $slug, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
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
        $sql = "INSERT INTO ld_ali_promociones ($fields) VALUES($values)";
        $stmt = $db->prepare($sql);
        $stmt->execute($data);
        return $db->lastInsertId();
    }

    public static function getAll()
    {
        $db = static::getDB();
        $stmt = $db->query("SELECT * FROM ld_ali_promociones where status in ('1','2') order by fch_publicacion desc");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $db = static::getDB();

        $sql = "SELECT * FROM ld_ali_promociones where id=:id LIMIT 1";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(":id", $id, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function update($id, $data)
    {
        $db = static::getDB();

        $sql = "UPDATE ld_ali_promociones 
            SET titulo = :titulo, 
                desc_corta = :desc_corta, 
                slug = :slug, 
                fch_publicacion = :fch_publicacion, 
                titulo_contenido = :titulo_contenido, 
                contenido = :contenido, 
                fecha_programada = :fecha_programada, 
                status = :status 
            WHERE id = :id";

        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':titulo' => $data['titulo'],
            ':desc_corta' => $data['desc_corta'],
            ':slug' => $data['slug'],
            ':fch_publicacion' => $data['fch_publicacion'],
            ':titulo_contenido' => $data['titulo_contenido'],
            ':contenido' => $data['contenido'],
            ':fecha_programada' => $data['fecha_programada'],
            ':status' => $data['status'],
            ':id' => $id,
        ]);

        return true;
    }

    public static function delete($id)
    {
        $db = static::getDB();

        $stmt = $db->query("UPDATE ld_ali_promociones SET status='4' Where id ='" . $id . "'");

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public static function getLastPromoTres()
    {
        $db = static::getDB();
        $stmt = $db->query("SELECT * FROM ld_ali_promociones where status in ('1') order by fch_publicacion desc limit 3");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getAllNewsCount()
    {
        $db = static::getDB();
        $stmt = $db->query("SELECT count(*) FROM ld_ali_promociones where status in ('1')");
        return $stmt->fetch(PDO::FETCH_COLUMN);
    }
    public static function getAllpromo($limit)
    {
        $db = static::getDB();
        $stmt = $db->query("SELECT * FROM ld_ali_promociones where status in ('1') order by fch_publicacion desc {$limit}");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getAllpromoalls($limit)
    {
        $db = static::getDB();
        $stmt = $db->query("SELECT * FROM ld_ali_promociones where status in ('1','2','3') order by fch_publicacion desc {$limit}");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getallsearch($busqueda)
    {
        $db = static::getDB();
        $stmt = $db->query("SELECT * FROM ld_ali_promociones where titulo like '%{$busqueda}%'and status in ('1','2')");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getPromocionesProgramadas()
    {
        $db = static::getDB();

        $stmt = $db->query("
        SELECT id 
        FROM ld_ali_promociones
        WHERE status = 3
          AND fecha_programada IS NOT NULL
          AND fecha_programada <= NOW()
    ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function activarPromocion($id)
    {
        $db = static::getDB();

        $stmt = $db->prepare("
        UPDATE ld_ali_promociones
        SET status = 1,
            updated_at = NOW()
        WHERE id = :id
    ");

        $stmt->execute([
            ':id' => $id
        ]);
    }



    /** Total de promociones visibles en el administrador (sin filtro por país). */
    public static function getAdminCount(): int
    {
        $db = static::getDB();
        return (int) $db->query("SELECT COUNT(*) FROM ld_ali_promociones WHERE status IN ('1','2','3')")->fetchColumn();
    }

    /** Búsqueda parametrizada en el conjunto completo de promociones. */
    public static function searchAdmin(string $term): array
    {
        $db = static::getDB();
        $stmt = $db->prepare("SELECT * FROM ld_ali_promociones WHERE status IN ('1','2','3') AND titulo LIKE :term ORDER BY fch_publicacion DESC");
        $stmt->execute([':term' => '%' . $term . '%']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
