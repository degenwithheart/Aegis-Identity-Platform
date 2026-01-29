<?php
namespace App\Core\Database;

use PDO;

class QueryBuilder {
    protected $pdo;
    protected $table;
    protected $where = [];
    protected $bindings = [];
    protected $order = '';
    protected $limit = '';

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function table($table) {
        $this->table = $table;
        return $this;
    }

    public function where($column, $operator, $value) {
        $this->where[] = "$column $operator ?";
        $this->bindings[] = $value;
        return $this;
    }

    public function orderBy($column, $direction = 'ASC') {
        $this->order = " ORDER BY $column $direction";
        return $this;
    }

    public function limit($limit) {
        $this->limit = " LIMIT $limit";
        return $this;
    }

    public function get() {
        $sql = "SELECT * FROM {$this->table}";
        if (!empty($this->where)) $sql .= " WHERE " . implode(" AND ", $this->where);
        $sql .= $this->order . $this->limit;
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($this->bindings);
        return $stmt->fetchAll();
    }

    public function insert(array $data) {
        $keys = implode(", ", array_keys($data));
        $placeholders = implode(", ", array_fill(0, count($data), "?"));
        $sql = "INSERT INTO {$this->table} ($keys) VALUES ($placeholders)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array_values($data));
        return $this->pdo->lastInsertId();
    }

    public function update(array $data) {
        $fields = "";
        foreach ($data as $key => $value) {
            $fields .= "$key = ?, ";
        }
        $fields = rtrim($fields, ", ");
        $sql = "UPDATE {$this->table} SET $fields";
        if (!empty($this->where)) $sql .= " WHERE " . implode(" AND ", $this->where);
        $stmt = $this->pdo->prepare($sql);
        $params = array_merge(array_values($data), $this->bindings);
        return $stmt->execute($params);
    }
}
