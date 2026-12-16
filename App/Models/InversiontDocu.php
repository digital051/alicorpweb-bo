<?php

namespace App\Models;

use PDO;

class InversiontDocu extends \Core\Model
{

    public static function getAll()
    {
        $db = static::getDB();
        $stmt = $db->query("SELECT * FROM ld_ali_documentos where status in ('1','2') order by id desc");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getDatosDocument($cate, $idioma)
    {
        $db = static::getDB();
        // Ejecutivo: respetar el mismo orden que el administrador, incluso
        // cuando los registros antiguos todavía tienen orden NULL o 0.
        // El resto de categorías conserva su consulta y orden anteriores.
        $ordenSql = $cate === 'ejecutivo'
            ? 'CASE WHEN orden IS NULL OR orden = 0 THEN 1 ELSE 0 END ASC, orden ASC, id DESC'
            : 'orden ASC, id ASC';

        $stmt = $db->prepare("
        SELECT *
        FROM ld_ali_documentos
        WHERE lugar_documento = :cate
          AND status = '1'
          AND idioma = :idioma
        ORDER BY {$ordenSql}
    ");
        $stmt->bindValue(':cate', $cate, PDO::PARAM_STR);
        $stmt->bindValue(':idioma', $idioma, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function getAllDocument($cate)
    {
        $db = static::getDB();
        $stmt = $db->query("SELECT * FROM ld_ali_documentos where lugar_documento='{$cate}' and status in ('1','2') order by id asc;");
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
        $sql = "INSERT INTO ld_ali_documentos ($fields) VALUES($values)";
        $stmt = $db->prepare($sql);
        $stmt->execute($data);
        return $db->lastInsertId();
    }

    public static function update($id, $data)
    {
        $db = static::getDB();

        $stmt = $db->prepare("UPDATE ld_ali_documentos SET 
        titulo = :titulo,
        anio = :anio,
        subtitulo = :subtitulo,
        contenido = :contenido,
        url_pdf = :url_pdf,
        idioma = :idioma,
        lugar_documento = :lugar_documento,
        status = :status
    WHERE id = :id");

        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':titulo', $data['titulo'], PDO::PARAM_STR);
        $stmt->bindParam(':anio', $data['anio'], PDO::PARAM_INT);
        $stmt->bindParam(':subtitulo', $data['subtitulo'], PDO::PARAM_STR);
        $stmt->bindParam(':contenido', $data['contenido'], PDO::PARAM_STR);
        $stmt->bindParam(':url_pdf', $data['url_pdf'], PDO::PARAM_STR);
        $stmt->bindParam(':idioma', $data['idioma'], PDO::PARAM_STR);
        $stmt->bindParam(':lugar_documento', $data['lugar_documento'], PDO::PARAM_STR);
        $stmt->bindParam(':status', $data['status'], PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->rowCount();
    }


    public static function delete($id)
    {
        $db = static::getDB();

        $stmt = $db->query("UPDATE ld_ali_documentos SET status='3' Where id ='" . $id . "'");

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $db = static::getDB();

        $sql = "SELECT * FROM ld_ali_documentos where id=:id LIMIT 1";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(":id", $id, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getByRuta($col_alternativa, $col_actual, $uri)
    {
        $db = static::getDB();

        // Validar que los nombres de columna no contienen caracteres peligrosos
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $col_alternativa) || !preg_match('/^[a-zA-Z0-9_]+$/', $col_actual)) {
            throw new InvalidArgumentException("Nombre de columna no válido.");
        }

        // Construir la consulta con nombres de columna validados
        $sql = "SELECT $col_alternativa FROM rutas_idioma WHERE $col_actual = :uri LIMIT 1";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(":uri", $uri, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAllDocumentOrdenado($categoria, $idiomaFiltro = 'todos', $orden = 'titulo_asc')
    {
        $db = static::getDB();

        $sql = "SELECT id, idioma, lugar_documento, titulo, status
            FROM ld_ali_documentos
            WHERE lugar_documento = :categoria";

        if ($idiomaFiltro !== 'todos') {
            $sql .= " AND idioma = :idioma";
        }

        switch ($orden) {
            case 'titulo_desc':
                $sql .= " ORDER BY titulo DESC";
                break;

            case 'idioma_asc':
                $sql .= " ORDER BY 
                        CASE idioma
                            WHEN 'espaniol' THEN 1
                            WHEN 'ingles' THEN 2
                            ELSE 3
                        END ASC,
                        titulo ASC";
                break;

            case 'status_asc':
                $sql .= " ORDER BY status ASC, titulo ASC";
                break;

            case 'titulo_asc':
            default:
                $sql .= " ORDER BY titulo ASC";
                break;
        }

        $stmt = $db->prepare($sql);
        $stmt->bindValue(':categoria', $categoria, PDO::PARAM_STR);

        if ($idiomaFiltro !== 'todos') {
            $stmt->bindValue(':idioma', $idiomaFiltro, PDO::PARAM_STR);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getDocumentosAgrupadosPorCategoria($categoria)
    {
        $db = static::getDB();

        $sql = "SELECT id, idioma, lugar_documento, titulo, subtitulo, status, orden, grupo_traduccion
            FROM ld_ali_documentos
            WHERE lugar_documento = :categoria
            ORDER BY CASE WHEN orden IS NULL OR orden = 0 THEN 1 ELSE 0 END, orden ASC, id DESC";

        $stmt = $db->prepare($sql);
        $stmt->bindValue(':categoria', $categoria, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function actualizarOrdenDocumento($id, $orden)
    {
        $db = static::getDB();
        $stmt = $db->prepare("UPDATE ld_ali_documentos SET orden = :orden WHERE id = :id");
        $stmt->bindValue(':orden', (int)$orden, PDO::PARAM_INT);
        $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    /** Persistir el orden completo de un idioma sin afectar las demás categorías. */
    public function guardarOrdenPorIdioma($categoria, $idioma, array $ids)
    {
        $db = static::getDB();
        $db->beginTransaction();
        try {
            $stmt = $db->prepare("SELECT id FROM ld_ali_documentos WHERE lugar_documento = :categoria AND idioma = :idioma AND status IN ('1', '2') FOR UPDATE");
            $stmt->execute([':categoria' => $categoria, ':idioma' => $idioma]);
            $existentes = array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
            $esperados = $existentes;
            $recibidos = $ids;
            sort($esperados, SORT_NUMERIC);
            sort($recibidos, SORT_NUMERIC);
            if ($esperados !== $recibidos) {
                throw new \InvalidArgumentException('La lista cambió. Recarga la página antes de guardar.');
            }
            $update = $db->prepare("UPDATE ld_ali_documentos SET orden = :orden WHERE id = :id AND lugar_documento = :categoria AND idioma = :idioma AND status IN ('1', '2')");
            foreach ($ids as $index => $id) {
                $update->execute([':orden' => $index + 1, ':id' => $id, ':categoria' => $categoria, ':idioma' => $idioma]);
            }
            $db->commit();
        } catch (\Throwable $e) {
            if ($db->inTransaction()) $db->rollBack();
            throw $e;
        }
    }

    public static function obtenerSiguienteGrupoTraduccion()
    {
        $db = static::getDB();

        $sql = "SELECT COALESCE(MAX(grupo_traduccion), 0) + 1 AS siguiente
            FROM ld_ali_documentos";

        $stmt = $db->query($sql);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);

        return (int)($row['siguiente'] ?? 1);
    }

    public static function obtenerSiguienteOrdenPorLugar($lugar)
    {
        $db = static::getDB();

        $sql = "SELECT COALESCE(MAX(orden), 0) + 1 AS siguiente
            FROM ld_ali_documentos
            WHERE lugar_documento = :lugar";

        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':lugar' => $lugar
        ]);

        $row = $stmt->fetch(\PDO::FETCH_ASSOC);

        return (int)($row['siguiente'] ?? 1);
    }

    public static function obtenerOrdenPorGrupoTraduccion($grupo_traduccion, $lugar)
    {
        $db = static::getDB();

        $sql = "SELECT orden
            FROM ld_ali_documentos
            WHERE grupo_traduccion = :grupo_traduccion
              AND lugar_documento = :lugar
            LIMIT 1";

        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':grupo_traduccion' => $grupo_traduccion,
            ':lugar' => $lugar
        ]);

        $row = $stmt->fetch(\PDO::FETCH_ASSOC);

        return (int)($row['orden'] ?? 0);
    }

    public static function buscarDirectorioRelacionadoPorTitulo($titulo, $idioma)
    {
        $db = static::getDB();

        $sql = "SELECT id, titulo, idioma, orden, grupo_traduccion
            FROM ld_ali_documentos
            WHERE lugar_documento = 'directorio'
              AND titulo = :titulo
            ORDER BY 
              CASE WHEN idioma <> :idioma THEN 0 ELSE 1 END,
              id ASC
            LIMIT 1";

        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':titulo' => $titulo,
            ':idioma' => $idioma
        ]);

        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }



}