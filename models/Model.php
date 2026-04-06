<?php
//  ------------------------------------------------------------------------ //
//                Evoopz - Evolved Content Management System                      //
//                    Copyright (c) 2026 Evoopz.org                           //
//                       <https://www.evoopz.org/>                             //
//  ------------------------------------------------------------------------ //
//  This program is free software; you can redistribute it and/or modify     //
//  it under the terms of the GNU General Public License as published by     //
//  the Free Software Foundation; either version 2 of the License, or        //
//  (at your option) any later version.                                      //
//                                                                           //
//  You may not change or alter any portion of this comment or credits       //
//  of supporting developers from this source code or any supporting         //
//  source code which is considered copyrighted (c) material of the          //
//  original comment or credit authors.                                      //
//                                                                           //
//  This program is distributed in the hope that it will be useful,          //
//  but WITHOUT ANY WARRANTY; without even the implied warranty of           //
//  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the            //
//  GNU General Public License for more details.                             //
//                                                                           //
//  You should have received a copy of the GNU General Public License        //
//  along with this program; if not, write to the Free Software              //
//  Foundation, Inc., 59 Temple Place, Suite 330, Boston, MA  02111-1307 USA //
//  ------------------------------------------------------------------------ //

/**
 * Base Model Class for XOOPS MVC Architecture
 * 
 * Provides foundation for data access and business logic
 * while maintaining XOOPS compatibility
 * 
 * @package     kernel
 * @subpackage  model
 * @author	    XOOPS Community
 */

abstract class XoopsModel
{
    /**
     * Database instance
     * @var XoopsDatabase
     */
    protected $db;
    
    /**
     * Table name
     * @var string
     */
    protected $table;
    
    /**
     * Primary key field
     * @var string
     */
    protected $primaryKey = 'id';
    
    /**
     * Constructor
     * 
     * @param XoopsDatabase $db Database instance
     * @param string $table Table name
     */
    public function __construct($db, $table)
    {
        $this->db = $db;
        $this->table = $db->prefix($table);
    }
    
    /**
     * Get table name with prefix
     * 
     * @return string
     */
    public function getTable()
    {
        return $this->table;
    }
    
    /**
     * Get primary key field
     * 
     * @return string
     */
    public function getPrimaryKey()
    {
        return $this->primaryKey;
    }
    
    /**
     * Find record by ID
     * 
     * @param int $id Record ID
     * @return array|false
     */
    public function find($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?";
        $result = $this->db->query($sql);
        
        if (!$result) {
            return false;
        }
        
        $statement = $this->db->prepare($result, array($id));
        return $this->db->fetchRow($statement);
    }
    
    /**
     * Find all records
     * 
     * @param array $conditions WHERE conditions
     * @param string $order ORDER BY clause
     * @param int $limit LIMIT
     * @param int $offset OFFSET
     * @return array
     */
    public function findAll($conditions = array(), $order = '', $limit = null, $offset = 0)
    {
        $sql = "SELECT * FROM {$this->table}";
        
        // Add WHERE conditions
        if (!empty($conditions)) {
            $whereClause = $this->buildWhereClause($conditions);
            $sql .= " WHERE {$whereClause}";
        }
        
        // Add ORDER BY
        if (!empty($order)) {
            $sql .= " ORDER BY {$order}";
        }
        
        // Add LIMIT and OFFSET
        if ($limit !== null) {
            $sql .= " LIMIT {$limit}";
            if ($offset > 0) {
                $sql .= " OFFSET {$offset}";
            }
        }
        
        $result = $this->db->query($sql);
        
        if (!$result) {
            return array();
        }
        
        return $this->db->fetchArray($result);
    }
    
    /**
     * Create new record
     * 
     * @param array $data Record data
     * @return int|false Inserted ID
     */
    public function create($data)
    {
        // Sanitize data
        $sanitized = $this->sanitizeData($data);
        
        // Build INSERT query
        $fields = array_keys($sanitized);
        $placeholders = array_fill(0, count($fields), '?');
        $values = array_values($sanitized);
        
        $sql = "INSERT INTO {$this->table} (" . implode(', ', $fields) . ") VALUES (" . implode(', ', $placeholders) . ")";
        
        $statement = $this->db->prepare($sql);
        $result = $this->db->execute($statement, $values);
        
        if (!$result) {
            return false;
        }
        
        return $this->db->getInsertId();
    }
    
    /**
     * Update record
     * 
     * @param int $id Record ID
     * @param array $data Record data
     * @return bool Success
     */
    public function update($id, $data)
    {
        // Sanitize data
        $sanitized = $this->sanitizeData($data);
        
        // Build UPDATE query
        $setClause = $this->buildSetClause($sanitized);
        $sql = "UPDATE {$this->table} SET {$setClause} WHERE {$this->primaryKey} = ?";
        
        $values = array_values($sanitized);
        $values[] = $id;
        
        $statement = $this->db->prepare($sql);
        $result = $this->db->execute($statement, $values);
        
        return $result !== false;
    }
    
    /**
     * Delete record
     * 
     * @param int $id Record ID
     * @return bool Success
     */
    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?";
        $statement = $this->db->prepare($sql);
        $result = $this->db->execute($statement, array($id));
        
        return $result !== false;
    }
    
    /**
     * Count records
     * 
     * @param array $conditions WHERE conditions
     * @return int Record count
     */
    public function count($conditions = array())
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table}";
        
        // Add WHERE conditions
        if (!empty($conditions)) {
            $whereClause = $this->buildWhereClause($conditions);
            $sql .= " WHERE {$whereClause}";
        }
        
        $result = $this->db->query($sql);
        
        if (!$result) {
            return 0;
        }
        
        $row = $this->db->fetchRow($result);
        return (int)$row['count'];
    }
    
    /**
     * Build WHERE clause
     * 
     * @param array $conditions
     * @return string
     */
    protected function buildWhereClause($conditions)
    {
        if (empty($conditions)) {
            return '';
        }
        
        $clauses = array();
        foreach ($conditions as $field => $value) {
            if (is_null($value)) {
                $clauses[] = "{$field} IS NULL";
            } elseif (is_array($value)) {
                $placeholders = array_fill(0, count($value), '?');
                $clauses[] = "{$field} IN (" . implode(', ', $placeholders) . ")";
            } else {
                $clauses[] = "{$field} = ?";
            }
        }
        
        return implode(' AND ', $clauses);
    }
    
    /**
     * Build SET clause
     * 
     * @param array $data
     * @return string
     */
    protected function buildSetClause($data)
    {
        $clauses = array();
        foreach ($data as $field => $value) {
            if (is_null($value)) {
                $clauses[] = "{$field} = NULL";
            } else {
                $clauses[] = "{$field} = ?";
            }
        }
        
        return implode(', ', $clauses);
    }
    
    /**
     * Sanitize data array
     * 
     * @param array $data
     * @return array
     */
    protected function sanitizeData($data)
    {
        $sanitized = array();
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $sanitized[$key] = array_map('htmlspecialchars', $value);
            } else {
                $sanitized[$key] = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
            }
        }
        return $sanitized;
    }
    
    /**
     * Begin transaction
     * 
     * @return bool
     */
    protected function beginTransaction()
    {
        return $this->db->beginTransaction();
    }
    
    /**
     * Commit transaction
     * 
     * @return bool
     */
    protected function commitTransaction()
    {
        return $this->db->commit();
    }
    
    /**
     * Rollback transaction
     * 
     * @return bool
     */
    protected function rollbackTransaction()
    {
        return $this->db->rollback();
    }
}

?>
