<?php

namespace App\Models;

use PDO;

/**
 * Example user model
 *
 * PHP version 7.0
 */
class User extends \Core\Model
{

    /**
     * Get all the users as an associative array
     *
     * @return array
     */
    public static function getAll()
    {
        $db = static::getDB();
        $stmt = $db->query('SELECT id, name FROM users');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function addregistercontacto($params)
    {
        $paramKeys = array_keys($params);
        $fields = '`'.implode('`, `', $paramKeys).'`';
        $values = ':' . implode(', :', $paramKeys);
        $data = [];
        foreach ($params as $field => $value) {
            $data[':'. $field] = $value;
        }

        $db = static::getDB();
        $sql = "INSERT INTO ld_ali_form_contact ($fields) VALUES($values)";
        $stmt = $db->prepare($sql);
        $stmt->execute($data);
        return $db->lastInsertId();
    }
}
