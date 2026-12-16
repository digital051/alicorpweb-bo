<?php

namespace App\Models;

use PDO;

/**
 * Example user model
 *
 * PHP version 7.0
 */
class Noticias extends \Core\Model
{

    public function getBySlug($slug, $idPais, $idIdioma)
    {
        $db = static::getDB();

        $sql = "SELECT * FROM ld_ali_noticias where idPais =:idPais and idIdioma =:idIdioma and status='1' and slug=:slug LIMIT 1";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(":slug", $slug, PDO::PARAM_STR);
        $stmt->bindParam(":idPais", $idPais, PDO::PARAM_STR);
        $stmt->bindParam(":idIdioma", $idIdioma, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

//    public static function registrar($params)
//    {
//        $paramKeys = array_keys($params);
//        $fields = '`' . implode('`, `', $paramKeys) . '`';
//        $values = ':' . implode(', :', $paramKeys);
//        $data = [];
//        foreach ($params as $field => $value) {
//            $data[':' . $field] = $value;
//        }
//
//        $db = static::getDB();
//        $sql = "INSERT INTO ld_ali_noticias ($fields) VALUES($values)";
//        $stmt = $db->prepare($sql);
//        $stmt->execute($data);
//        return $db->lastInsertId();
//    }
    public static function registrar($params)
    {
        $allowedFields = [
            'idIdioma', 'idPais', 'idCat', 'titulo', 'desc_corta', 'slug',
            'contenido', 'image_desk', 'image_mobile', 'fch_publicacion',
            'fecha_programada', 'status'
        ];

        $cleanParams = [];
        foreach ($allowedFields as $field) {
            if (array_key_exists($field, $params)) {
                $cleanParams[$field] = self::normalizeValue($params[$field]);
            }
        }

        if (empty($cleanParams)) {
            throw new \InvalidArgumentException('No hay datos válidos para registrar la noticia.');
        }

        $paramKeys = array_keys($cleanParams);
        $fields = '`' . implode('`, `', $paramKeys) . '`';
        $values = ':' . implode(', :', $paramKeys);

        $data = [];
        foreach ($cleanParams as $field => $value) {
            $data[':' . $field] = $value;
        }

        $db = static::getDB();
        $sql = "INSERT INTO ld_ali_noticias ($fields) VALUES($values)";
        $stmt = $db->prepare($sql);
        $stmt->execute($data);

        return $db->lastInsertId();
    }

    /**
     * Limpia bytes inválidos sin eliminar caracteres Unicode válidos.
     * Los emojis se conservan; para ello la tabla debe estar en utf8mb4.
     */
    private static function normalizeValue($value)
    {
        if (!is_string($value)) {
            return $value;
        }

        $value = str_replace("\0", '', $value);

        if (!mb_check_encoding($value, 'UTF-8')) {
            $converted = function_exists('iconv')
                ? @iconv('UTF-8', 'UTF-8//IGNORE', $value)
                : false;

            $value = ($converted !== false)
                ? $converted
                : mb_convert_encoding($value, 'UTF-8', 'UTF-8');
        }

        // Retira caracteres de control invisibles, conservando tabulaciones y saltos de línea.
        return preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value);
    }
    /**
     * Registra la noticia y su relación de idioma dentro de una sola transacción.
     * Así se evita guardar una noticia incompleta cuando falla rutas_idioma.
     */
    public static function registrarConTraduccion($params, $rutaEs = null, $rutaEn = null)
    {
        $db = static::getDB();
        $db->beginTransaction();

        try {
            $id = self::registrar($params);

            if (!empty($rutaEs) && !empty($rutaEn)) {
                self::insertarDatoTraductor($rutaEs, $rutaEn);
            }

            $db->commit();
            return $id;
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }

    public static function getAll()
    {
        $db = static::getDB();
        $stmt = $db->query("SELECT * FROM ld_ali_noticias where status in ('1','2') order by fch_publicacion desc");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $db = static::getDB();

        $sql = "SELECT * FROM ld_ali_noticias where id=:id LIMIT 1";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(":id", $id, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

//    public static function update($id, $data)
//    {
//        $db = static::getDB();
//
//        $stmt = $db->query("UPDATE ld_ali_noticias SET idIdioma='" . $data['idIdioma'] . "' ,idPais='" . $data['idPais'] . "' ,idCat='" . $data['idCat'] . "' ,titulo='" . $data['titulo'] . "',desc_corta='" . $data['desc_corta'] . "',slug='" . $data['slug'] . "',contenido='" . $data['contenido'] . "'
//         ,image_desk='" . $data['image_desk'] . "',image_mobile='" . $data['image_mobile'] . "',fch_publicacion='" . $data['fch_publicacion'] . "',status='" . $data['status'] . "'
//         Where idPais = 2 AND id ='" . $id . "'");
//
//        return $stmt->fetch(PDO::FETCH_ASSOC);
//    }
    public static function update($id, $data)
    {
        foreach ($data as $field => $value) {
            $data[$field] = self::normalizeValue($value);
        }

        $db = static::getDB();

        $sql = "UPDATE ld_ali_noticias 
            SET idIdioma = :idIdioma,
                idPais = :idPais,
                idCat = :idCat,
                titulo = :titulo,
                desc_corta = :desc_corta,
                slug = :slug,
                contenido = :contenido,
                image_desk = :image_desk,
                image_mobile = :image_mobile,
                fch_publicacion = :fch_publicacion,
                fecha_programada = :fecha_programada,
                status = :status
            WHERE id = :id AND idPais = 2";

        $stmt = $db->prepare($sql);
        $stmt->bindParam(':idIdioma', $data['idIdioma']);
        $stmt->bindParam(':idPais', $data['idPais']);
        $stmt->bindParam(':idCat', $data['idCat']);
        $stmt->bindParam(':titulo', $data['titulo']);
        $stmt->bindParam(':desc_corta', $data['desc_corta']);
        $stmt->bindParam(':slug', $data['slug']);
        $stmt->bindParam(':contenido', $data['contenido']);
        $stmt->bindParam(':image_desk', $data['image_desk']);
        $stmt->bindParam(':image_mobile', $data['image_mobile']);
        $stmt->bindParam(':fch_publicacion', $data['fch_publicacion']);
        $stmt->bindParam(':fecha_programada', $data['fecha_programada']);
        $stmt->bindParam(':status', $data['status']);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->rowCount();
    }


    public static function delete($id)
    {
        $db = static::getDB();

        $stmt = $db->query("UPDATE ld_ali_noticias SET status='4' Where idPais = 2 AND id ='" . $id . "'");

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function getLastNewsTwo(int $idPais, int $idIdioma = 1)
    {
        $db = static::getDB();
        $sql = "SELECT * 
            FROM ld_ali_noticias 
            WHERE idPais = :pais AND idIdioma = :idioma AND status = '1'
            ORDER BY fch_publicacion DESC 
            LIMIT 2";
        $stmt = $db->prepare($sql);
        $stmt->bindValue(':pais', $idPais, PDO::PARAM_INT);
        $stmt->bindValue(':idioma', $idIdioma, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getAllNews(int $perPage, int $offset, int $idPais, int $idIdioma): array
    {
        $db = static::getDB();

        $sql = "SELECT *
            FROM ld_ali_noticias
            WHERE idPais = :pais AND idIdioma = :idioma AND status = '1'
            ORDER BY fch_publicacion DESC
            LIMIT :limit OFFSET :offset";      // MySQL 8+; en MySQL clásico también vale

        $stmt = $db->prepare($sql);
        $stmt->bindValue(':pais',   $idPais,   PDO::PARAM_INT);
        $stmt->bindValue(':idioma', $idIdioma, PDO::PARAM_INT);
        $stmt->bindValue(':limit',  $perPage,  PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset,   PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getAllNewsCountSearch(
        int $idPais,
        int $idIdioma,
        ?int $anio = null,
        ?int $mes = null,
        ?int $categoria = null
    ): int {
        $db = static::getDB();
        $where  = ["idPais = :pais", "idIdioma = :idioma", "status = '1'"];
        $params = [':pais' => $idPais, ':idioma' => $idIdioma];

        if ($anio !== null) { $where[] = "YEAR(fch_publicacion) = :anio"; $params[':anio'] = $anio; }
        if ($mes  !== null) { $where[] = "MONTH(fch_publicacion) = :mes"; $params[':mes']  = $mes;  }
        if ($categoria !== null) { $where[] = "idCat = :cat"; $params[':cat'] = $categoria; }

        $sql = "SELECT COUNT(*) FROM ld_ali_noticias WHERE ".implode(' AND ', $where);
        $stmt = $db->prepare($sql);
        foreach ($params as $k => $v) { $stmt->bindValue($k, $v, PDO::PARAM_INT); }
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    public static function getAllNewsSearch(
        int $perPage,
        int $offset,
        int $idPais,
        int $idIdioma,
        ?int $anio = null,
        ?int $mes = null,
        ?int $categoria = null
    ): array {
        $db = static::getDB();

        $where  = ["idPais = :pais", "idIdioma = :idioma", "status = '1'"];
        $params = [':pais' => $idPais, ':idioma' => $idIdioma];

        if ($anio !== null) { $where[] = "YEAR(fch_publicacion) = :anio"; $params[':anio'] = $anio; }
        if ($mes  !== null) { $where[] = "MONTH(fch_publicacion) = :mes"; $params[':mes']  = $mes;  }
        if ($categoria !== null) { $where[] = "idCat = :cat"; $params[':cat'] = $categoria; }

        $sql = "SELECT *
            FROM ld_ali_noticias
            WHERE ".implode(' AND ', $where)."
            ORDER BY fch_publicacion DESC
            LIMIT :limit OFFSET :offset";

        $stmt = $db->prepare($sql);

        foreach ($params as $k => $v) { $stmt->bindValue($k, $v, PDO::PARAM_INT); }
        $stmt->bindValue(':limit',  $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset,  PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getAllCountryNewsCount()
    {
        $db = static::getDB();
        $stmt = $db->query("SELECT count(*) FROM ld_ali_noticias where status in ('1')");
        return $stmt->fetch(PDO::FETCH_COLUMN);
    }

    public static function getAllNewsCount(int $idPais, int $idIdioma): int
    {
        $db = static::getDB();
        $stmt = $db->prepare("SELECT COUNT(*) FROM ld_ali_noticias WHERE idPais = :pais AND idIdioma = :idioma AND status = '1'");
        $stmt->bindValue(':pais', $idPais, PDO::PARAM_INT);
        $stmt->bindValue(':idioma', $idIdioma, PDO::PARAM_INT);
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    public static function getAllultimosnews()
    {
        $db = static::getDB();
        $stmt = $db->query("SELECT * FROM ld_ali_noticias WHERE status = '1' AND idPais = '1' and idIdioma='1' ORDER BY fch_publicacion DESC LIMIT 3");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function getAllultimosnewsecu()
    {
        $db = static::getDB();
        $stmt = $db->query("SELECT * FROM ld_ali_noticias WHERE status = '1' AND idPais = '3' and idIdioma='1' ORDER BY fch_publicacion DESC LIMIT 3");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function getAllultimosnewsbol()
    {
        $db = static::getDB();
        $stmt = $db->query("SELECT * FROM ld_ali_noticias WHERE status = '1' AND idPais = '2' and idIdioma='1' ORDER BY fch_publicacion DESC LIMIT 3");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getAllNewsall($limit)
    {
        $db = static::getDB();
        $stmt = $db->query("SELECT * FROM ld_ali_noticias where status in ('1','2','3') order by fch_publicacion desc {$limit}");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function getallsearch($busqueda)
    {
        $db = static::getDB();
        $stmt = $db->query("SELECT * FROM ld_ali_noticias where titulo like '%{$busqueda}%'and status in ('1','2')");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getAllultimosnewsEn()
    {
        $db = static::getDB();
        $stmt = $db->query("SELECT * FROM ld_ali_noticias WHERE status = '1' AND idPais = '1' AND idIdioma='2' ORDER BY fch_publicacion DESC LIMIT 3");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getAllultimosnewsEnEcu()
    {
        $db = static::getDB();
        $stmt = $db->query("SELECT * FROM ld_ali_noticias WHERE status = '1' AND idPais = '3' AND idIdioma='2' ORDER BY fch_publicacion DESC LIMIT 3");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getAllultimosnewsEnBol()
    {
        $db = static::getDB();
        $stmt = $db->query("SELECT * FROM ld_ali_noticias WHERE status = '1' AND idPais = '2' AND idIdioma='2' ORDER BY fch_publicacion DESC LIMIT 3");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }



    public function getBySlugEn($slug, $idPais, $idIdioma)
    {
        $db = static::getDB();

        $sql = "SELECT * FROM ld_ali_noticias where idPais =:idPais and idIdioma =:idIdioma and status='1' and slug=:slug and idIdioma='2' LIMIT 1";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(":slug", $slug, PDO::PARAM_STR);
        $stmt->bindParam(":idPais", $idPais, PDO::PARAM_STR);
        $stmt->bindParam(":idIdioma", $idIdioma, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insertDuplicate($data)
    {
        $paramKeys = array_keys($params);
        $fields = '`' . implode('`, `', $paramKeys) . '`';
        $values = ':' . implode(', :', $paramKeys);
        $data = [];
        foreach ($params as $field => $value) {
            $data[':' . $field] = $value;
        }

        $db = static::getDB();
        $sql = "INSERT INTO ld_ali_noticias ($fields) VALUES($values)";
        $stmt = $db->prepare($sql);
        $stmt->execute($data);
        return $db->lastInsertId();
    }


    public function verificarSlug($slug)
    {
        $db = static::getDB();
        $stmt = $db->prepare("SELECT COUNT(*) AS count FROM ld_ali_noticias WHERE idPais = 2 AND slug = :slug");
        $stmt->bindParam(':slug', $slug, PDO::PARAM_STR);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row['count'] > 0; // true si el slug está ocupado, false si está disponible
    }

    public function buscarCoincidencias($texto)
    {
        $db = static::getDB();
        $stmt = $db->prepare("SELECT titulo, slug FROM ld_ali_noticias WHERE idPais = 2 AND titulo LIKE :texto LIMIT 5");
        $param = '%' . $texto . '%';
        $stmt->bindParam(':texto', $param, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public static function insertarDatoTraductor($ruta_es, $ruta_en)
    {
        $db = static::getDB();
        $stmt = $db->prepare("INSERT INTO rutas_idioma (ruta_es, ruta_en) VALUES (:ruta_es, :ruta_en)");
        $stmt->execute([
            ':ruta_es' => self::normalizeValue($ruta_es),
            ':ruta_en' => self::normalizeValue($ruta_en)
        ]);

        return $db->lastInsertId();
    }

    public static function getNoticiasProgramadas()
    {
        $db = static::getDB();

        $stmt = $db->query("
        SELECT id 
        FROM ld_ali_noticias
        WHERE idPais = 2 AND status = 3
          AND fecha_programada IS NOT NULL
          AND fecha_programada <= NOW()
    ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function activarNoticia($id)
    {
        $db = static::getDB();

        $stmt = $db->prepare("
        UPDATE ld_ali_noticias
        SET status = 1,
            updated_at = NOW()
        WHERE id = :id AND idPais = 2
    ");

        $stmt->execute([
            ':id' => $id
        ]);
    }

    // Consultas exclusivas del administrador de Alicorp Bolivia (idPais = 2).
    public static function getBoliviaAdminCount(): int
    {
        $db = static::getDB();
        return (int)$db->query("SELECT COUNT(*) FROM ld_ali_noticias WHERE idPais = 2 AND status IN ('1','2','3')")->fetchColumn();
    }

    public static function getBoliviaAdminList(string $limit): array
    {
        $db = static::getDB();
        return $db->query("SELECT * FROM ld_ali_noticias WHERE idPais = 2 AND status IN ('1','2','3') ORDER BY fch_publicacion DESC {$limit}")->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function searchBoliviaAdmin(string $term): array
    {
        $db = static::getDB();
        $stmt = $db->prepare("SELECT * FROM ld_ali_noticias WHERE idPais = 2 AND status IN ('1','2','3') AND titulo LIKE :term ORDER BY fch_publicacion DESC");
        $stmt->execute([':term' => '%' . $term . '%']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getBoliviaAdminById($id)
    {
        $db = static::getDB();
        $stmt = $db->prepare('SELECT * FROM ld_ali_noticias WHERE id = :id AND idPais = 2 LIMIT 1');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
