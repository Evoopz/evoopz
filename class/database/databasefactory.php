<?php
// $Id: databasefactory.php,v 1.1 2003/09/09 18:02:01 okazu Exp $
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
if (!defined("XOOPS_C_DATABASE_INCLUDED")) {
	define("XOOPS_C_DATABASE_INCLUDED", 1);
}

include_once XOOPS_ROOT_PATH . "/class/database/database.php";

/**
 * Database Factory for creating database connections
 * 
 * @author Kazumi Ono <onokazu@xoops.org>
 * @copyright copyright (c) 2000-2003 XOOPS.org
 * 
 * @package kernel
 * @subpackage database
 */
class XoopsDatabaseFactory
{
	/**
	 * Static instance cache
	 * @var XoopsDatabase
	 */
	private static $instance = null;

	/**
	 * Get database connection instance
	 * 
	 * @return XoopsDatabase
	 */
	public static function &getDatabaseConnection()
	{
		if (self::$instance === null) {
			// Determine database type from configuration
			$db_type = defined('XOOPS_DB_TYPE') ? XOOPS_DB_TYPE : 'mysql';
			
			switch (strtolower($db_type)) {
				case 'mysql':
				case 'mysqli':
					include_once XOOPS_ROOT_PATH . "/class/database/mysqldatabase.php";
					self::$instance = new XoopsMySQLDatabase();
					break;
					
				case 'postgresql':
				case 'pgsql':
					// Future: Add PostgreSQL support
					include_once XOOPS_ROOT_PATH . "/class/database/postgresqldatabase.php";
					if (class_exists('XoopsPostgreSQLDatabase')) {
						self::$instance = new XoopsPostgreSQLDatabase();
					} else {
						// Fallback to MySQL if PostgreSQL not available
						include_once XOOPS_ROOT_PATH . "/class/database/mysqldatabase.php";
						self::$instance = new XoopsMySQLDatabase();
					}
					break;
					
				case 'sqlite':
				case 'sqlite3':
					// Future: Add SQLite support
					include_once XOOPS_ROOT_PATH . "/class/database/sqlitedatabase.php";
					if (class_exists('XoopsSQLiteDatabase')) {
						self::$instance = new XoopsSQLiteDatabase();
					} else {
						// Fallback to MySQL if SQLite not available
						include_once XOOPS_ROOT_PATH . "/class/database/mysqldatabase.php";
						self::$instance = new XoopsMySQLDatabase();
					}
					break;
					
				default:
					// Default to MySQL for unknown types
					include_once XOOPS_ROOT_PATH . "/class/database/mysqldatabase.php";
					self::$instance = new XoopsMySQLDatabase();
					break;
			}
		}
		
		return self::$instance;
	}

	/**
	 * Reset the database connection (useful for testing)
	 */
	public static function resetConnection()
	{
		if (self::$instance) {
			self::$instance->close();
			self::$instance = null;
		}
	}

	/**
	 * Get supported database types
	 * 
	 * @return array
	 */
	public static function getSupportedTypes()
	{
		return array(
			'mysql' => 'MySQL/MariaDB',
			'mysqli' => 'MySQLi (Enhanced MySQL)',
			'postgresql' => 'PostgreSQL',
			'pgsql' => 'PostgreSQL (Short)',
			'sqlite' => 'SQLite',
			'sqlite3' => 'SQLite 3'
		);
	}

	/**
	 * Check if a database type is supported
	 * 
	 * @param string $type
	 * @return bool
	 */
	public static function isSupported($type)
	{
		$supported = self::getSupportedTypes();
		return array_key_exists(strtolower($type), $supported);
	}
}

?>
