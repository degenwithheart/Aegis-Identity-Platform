<?php
namespace App\Models;

use App\Core\Database\Connection;
use App\Core\Database\QueryBuilder;

/**
 * Base Model
 * Provides common database operations
 */
abstract class Model {
    protected $table;
    protected $primaryKey = 'id';
    protected $qb;
    
    public function __construct() {
        $pdo = Connection::getInstance();
        $this->qb = new QueryBuilder($pdo);
    }
    
    /**
     * Find record by ID
     */
    public function find($id) {
        $results = $this->qb->table($this->table)
            ->where($this->primaryKey, '=', $id)
            ->limit(1)
            ->get();
        
        return $results[0] ?? null;
    }
    
    /**
     * Get all records
     */
    public function all() {
        return $this->qb->table($this->table)->get();
    }
    
    /**
     * Create new record
     */
    public function create(array $data) {
        return $this->qb->table($this->table)->insert($data);
    }
    
    /**
     * Update record
     */
    public function update($id, array $data) {
        return $this->qb->table($this->table)
            ->where($this->primaryKey, '=', $id)
            ->update($data);
    }
    
    /**
     * Delete record
     */
    public function delete($id) {
        return $this->qb->table($this->table)
            ->where($this->primaryKey, '=', $id)
            ->update(['status' => 'deleted']);
    }
}
