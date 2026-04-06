<?php
// $Id: mysqldatabase.php,v 1.2 2003/09/09 18:02:01 okazu Exp $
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
// Author: Kazumi Ono (AKA onokazu)                                          //
// URL: http://www.myweb.ne.jp/, https://www.evoopz.org/, http://jp.xoops.org/  //
// Project: The Evoopz Project                                                //
// ------------------------------------------------------------------------- //

/**
 * @package     kernel
 * @subpackage  database
 * 
 * @author	    Kazumi Ono	<onokazu@xoops.org>
 * @copyright	copyright (c) 2000-2003 XOOPS.org
 */

/**
 * Modern PDO-based MySQL database connection
 * 
 * @author      Kazumi Ono  <onokazu@xoops.org>
 * @copyright   copyright (c) 2000-2003 XOOPS.org
 * 
 * @package     kernel
 * @subpackage  database
 */
class XoopsMySQLDatabase extends XoopsDatabase
{
	/**
	 * Database connection options
	 * @var array
	 */
	private $options = array(
		PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
		PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
		PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"
	);

	/**
	 * Last PDO statement
	 * @var PDOStatement
	 */
	private $lastStatement;

	/**
	 * Connect to the database using PDO
	 * 
     * @param bool $selectdb select the database now?
     * @return bool successful?
	 */
	function connect($selectdb = true)
	{
		try {
			$dsn = 'mysql:host=' . XOOPS_DB_HOST;
			
			if ($selectdb) {
				$dsn .= ';dbname=' . XOOPS_DB_NAME;
			}

			// Set charset if available
			if (defined('XOOPS_DB_CHARSET')) {
				$dsn .= ';charset=' . XOOPS_DB_CHARSET;
			}

			$this->pdo = new PDO($dsn, XOOPS_DB_USER, XOOPS_DB_PASS, $this->options);
			$this->connected = true;

			// Log successful connection
			if ($this->logger) {
				$this->logger->addQuery('DATABASE_CONNECTED', 'Successfully connected to MySQL database via PDO');
			}

			return true;

		} catch (PDOException $e) {
			$this->connected = false;
			
			// Log connection error
			if ($this->logger) {
				$this->logger->addQuery('DATABASE_ERROR', $e->getMessage(), $e->getCode());
			}
			
			return false;
		}
	}

	/**
	 * Execute a SQL query
	 * 
	 * @param string $sql SQL query
	 * @return PDOStatement|false
	 */
	function query($sql)
	{
		if (!$this->connected) {
			if ($this->logger) {
				$this->logger->addQuery($sql, 'Database not connected', 0);
			}
			return false;
		}

		try {
			$this->lastStatement = $this->pdo->query($sql);
			
			if ($this->logger) {
				$this->logger->addQuery($sql);
			}
			
			return $this->lastStatement;

		} catch (PDOException $e) {
			if ($this->logger) {
				$this->logger->addQuery($sql, $e->getMessage(), $e->getCode());
			}
			return false;
		}
	}

	/**
	 * Execute a SQL query and return affected rows
	 * 
	 * @param string $sql SQL query
	 * @return int|false
	 */
	function queryF($sql)
	{
		if (!$this->connected) {
			if ($this->logger) {
				$this->logger->addQuery($sql, 'Database not connected', 0);
			}
			return false;
		}

		try {
			$affected = $this->pdo->exec($sql);
			
			if ($this->logger) {
				$this->logger->addQuery($sql);
			}
			
			return $affected;

		} catch (PDOException $e) {
			if ($this->logger) {
				$this->logger->addQuery($sql, $e->getMessage(), $e->getCode());
			}
			return false;
		}
	}

	/**
	 * Fetch array from result
	 * 
	 * @param PDOStatement $result
	 * @return array|false
	 */
	function fetchArray($result)
	{
		if (!$result) {
			return false;
		}

		try {
			return $result->fetchAll(PDO::FETCH_ASSOC);
		} catch (PDOException $e) {
			if ($this->logger) {
				$this->logger->addQuery('FETCH_ERROR', $e->getMessage(), $e->getCode());
			}
			return false;
		}
	}

	/**
	 * Fetch single row from result
	 * 
	 * @param PDOStatement $result
	 * @return array|false
	 */
	function fetchRow($result)
	{
		if (!$result) {
			return false;
		}

		try {
			return $result->fetch(PDO::FETCH_ASSOC);
		} catch (PDOException $e) {
			if ($this->logger) {
				$this->logger->addQuery('FETCH_ERROR', $e->getMessage(), $e->getCode());
			}
			return false;
		}
	}

	/**
	 * Get the last insert ID
	 * 
	 * @return int|false
	 */
	function getInsertId()
	{
		if (!$this->connected) {
			return false;
		}

		try {
			return $this->pdo->lastInsertId();
		} catch (PDOException $e) {
			if ($this->logger) {
				$this->logger->addQuery('GET_INSERT_ID_ERROR', $e->getMessage(), $e->getCode());
			}
			return false;
		}
	}

	/**
	 * Get number of rows from result
	 * 
	 * @param PDOStatement $result
	 * @return int
	 */
	function getRowsNum($result)
	{
		if (!$result) {
			return 0;
		}

		try {
			return $result->rowCount();
		} catch (PDOException $e) {
			if ($this->logger) {
				$this->logger->addQuery('ROW_COUNT_ERROR', $e->getMessage(), $e->getCode());
			}
			return 0;
		}
	}

	/**
	 * Escape string for SQL safety
	 * 
	 * @param string $string
	 * @return string
	 */
	function quoteString($string)
	{
		if (!$this->connected) {
			return addslashes($string);
		}

		try {
			return $this->pdo->quote($string);
		} catch (PDOException $e) {
			return addslashes($string);
		}
	}

	/**
	 * Get last error message
	 * 
	 * @return string
	 */
	function error()
	{
		if (!$this->pdo) {
			return 'Database not initialized';
		}

		$errorInfo = $this->pdo->errorInfo();
		return $errorInfo[2] ?? 'Unknown error';
	}

	/**
	 * Get last error code
	 * 
	 * @return int
	 */
	function errno()
	{
		if (!$this->pdo) {
			return -1;
		}

		$errorInfo = $this->pdo->errorInfo();
		return $errorInfo[1] ?? -1;
	}

	/**
	 * Free result set
	 * 
	 * @param PDOStatement $result
	 * @return bool
	 */
	function freeRecordSet($result)
	{
		if ($result) {
			$result->closeCursor();
		}
		return true;
	}

	/**
	 * Close database connection
	 * 
	 * @return bool
	 */
	function close()
	{
		if ($this->pdo) {
			$this->pdo = null;
			$this->connected = false;
			
			if ($this->logger) {
				$this->logger->addQuery('DATABASE_DISCONNECTED', 'Database connection closed');
			}
		}
		return true;
	}

	/**
	 * Generate an ID for a new row (MySQL compatibility)
	 * 
     * This is for compatibility only. Will always return 0, because MySQL supports
     * autoincrement for primary keys.
     * 
     * @param string $sequence name of the sequence from which to get the next ID
     * @return int always 0, because mysql has support for autoincrement
	 */
	function genId($sequence)
	{
		return 0;
	}

	/**
	 * Begin a transaction
	 * 
	 * @return bool
	 */
	public function beginTransaction()
	{
		if (!$this->connected) {
			return false;
		}

		try {
			return $this->pdo->beginTransaction();
		} catch (PDOException $e) {
			if ($this->logger) {
				$this->logger->addQuery('TRANSACTION_BEGIN_ERROR', $e->getMessage(), $e->getCode());
			}
			return false;
		}
	}

	/**
	 * Commit a transaction
	 * 
	 * @return bool
	 */
	public function commit()
	{
		if (!$this->connected) {
			return false;
		}

		try {
			return $this->pdo->commit();
		} catch (PDOException $e) {
			if ($this->logger) {
				$this->logger->addQuery('TRANSACTION_COMMIT_ERROR', $e->getMessage(), $e->getCode());
			}
			return false;
		}
	}

	/**
	 * Rollback a transaction
	 * 
	 * @return bool
	 */
	public function rollback()
	{
		if (!$this->connected) {
			return false;
		}

		try {
			return $this->pdo->rollBack();
		} catch (PDOException $e) {
			if ($this->logger) {
				$this->logger->addQuery('TRANSACTION_ROLLBACK_ERROR', $e->getMessage(), $e->getCode());
			}
			return false;
		}
	}

	/**
	 * Prepare a statement for execution
	 * 
	 * @param string $sql
	 * @return PDOStatement|false
	 */
	public function prepare($sql)
	{
		if (!$this->connected) {
			return false;
		}

		try {
			return $this->pdo->prepare($sql);
		} catch (PDOException $e) {
			if ($this->logger) {
				$this->logger->addQuery($sql, $e->getMessage(), $e->getCode());
			}
			return false;
		}
	}

	/**
	 * Execute a prepared statement
	 * 
	 * @param PDOStatement $statement
	 * @param array $params
	 * @return PDOStatement|false
	 */
	public function execute($statement, $params = array())
	{
		if (!$statement) {
			return false;
		}

		try {
			$statement->execute($params);
			
			if ($this->logger) {
				$this->logger->addQuery('PREPARED_QUERY_EXECUTED', print_r($params, true));
			}
			
			return $statement;

		} catch (PDOException $e) {
			if ($this->logger) {
				$this->logger->addQuery('PREPARED_QUERY_ERROR', $e->getMessage(), $e->getCode());
			}
			return false;
		}
	}
}

?>
