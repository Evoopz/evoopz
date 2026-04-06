<?php
// $Id: database.php,v 1.14 2003/09/23 18:51:50 okazu Exp $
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
 * @package     kernel
 * @subpackage  database
 * 
 * @author	    Kazumi Ono	<onokazu@xoops.org>
 * @copyright	copyright (c) 2000-2003 XOOPS.org
 */

/**
 * make sure this is only included once!
 */
if ( !defined("XOOPS_C_DATABASE_INCLUDED") ) {
	define("XOOPS_C_DATABASE_INCLUDED",1);

}

/**
 * Abstract base class for Database access classes using PDO
 * 
 * @abstract
 * 
 * @author Kazumi Ono <onokazu@xoops.org>
 * @copyright copyright (c) 2000-2003 XOOPS.org
 * 
 * @package kernel
 * @subpackage database
 */
abstract class XoopsDatabase
{
	/**
		 * Prefix for tables in the database
		 * @var string
		 */
	var $prefix = '';
	
	/**
		 * Reference to a {@link XoopsLogger} object
         * @see XoopsLogger
		 * @var object XoopsLogger
		 */
	var $logger;
	
	/**
		 * PDO instance
		 * @var PDO
		 */
	protected $pdo;

	/**
		 * Database connection state
		 * @var bool
		 */
	protected $connected = false;

	/**
		 * Constructor
		 */
	function __construct()
	{
		// Modern constructor - will be overridden by child classes
	}

	/**
		 * Legacy constructor for backward compatibility
		 */
	function XoopsDatabase()
	{
		self::__construct();
	}

	/**
		 * assign a {@link XoopsLogger} object to database
		 * 
         * @see XoopsLogger
         * @param object $logger reference to a {@link XoopsLogger} object
		 */
	function setLogger(&$logger)
	{
		$this->logger =& $logger;
	}

	/**
		 * set the prefix for tables in the database
		 * 
         * @param string $value table prefix
		 */
	function setPrefix($value)
	{
		$this->prefix = $value;
	}
		
	/**
		 * attach the prefix.'_' to a given tablename
         * 
         * if tablename is empty, only prefix will be returned
         * 
         * @param string $tablename tablename
         * @return string prefixed tablename, just prefix if tablename is empty
		 */
	function prefix($tablename='')
	{
		if ( $tablename != '' ) {
			return $this->prefix .'_'. $tablename;
		} else {
			return $this->prefix;
		}
	}

	/**
		 * Get the PDO instance
		 * 
		 * @return PDO|null
		 */
	public function getPDO()
	{
		return $this->pdo;
	}

	/**
		 * Check if connected to database
		 * 
		 * @return bool
		 */
	public function isConnected()
	{
		return $this->connected;
	}

	/**
		 * Abstract method to connect to database
		 * 
		 * @param bool $selectdb whether to select database
		 * @return bool successful?
		 */
	abstract function connect($selectdb = true);

	/**
		 * Abstract method to execute a query
		 * 
		 * @param string $sql SQL query
		 * @return PDOStatement|false
		 */
	abstract function query($sql);

	/**
		 * Abstract method to execute a query and return affected rows
		 * 
		 * @param string $sql SQL query
		 * @return int|false
		 */
	abstract function queryF($sql);

	/**
		 * Abstract method to fetch array from result
		 * 
		 * @param PDOStatement $result
		 * @return array|false
		 */
	abstract function fetchArray($result);

	/**
		 * Abstract method to fetch row from result
		 * 
		 * @param PDOStatement $result
		 * @return array|false
		 */
	abstract function fetchRow($result);

	/**
		 * Abstract method to get insert ID
		 * 
		 * @return int|false
		 */
	abstract function getInsertId();

	/**
		 * Abstract method to get number of rows
		 * 
		 * @param PDOStatement $result
		 * @return int
		 */
	abstract function getRowsNum($result);

	/**
		 * Abstract method to escape string
		 * 
		 * @param string $string
		 * @return string
		 */
	abstract function quoteString($string);

	/**
		 * Abstract method to get error message
		 * 
		 * @return string
		 */
	abstract function error();

	/**
		 * Abstract method to get error code
		 * 
		 * @return int
		 */
	abstract function errno();

	/**
		 * Abstract method to free result
		 * 
		 * @param PDOStatement $result
		 * @return bool
		 */
	abstract function freeRecordSet($result);

	/**
		 * Abstract method to close connection
		 * 
		 * @return bool
		 */
	abstract function close();
}

/**
 * Only for backward compatibility
 * 
 * @deprecated
 */
class Database
{
	function &getInstance()
	{
		return XoopsDatabaseFactory::getDatabaseConnection();
	}
}

?>
