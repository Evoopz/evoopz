<?php
// $Id: sqlutility.php,v 1.1 2003/09/09 18:02:01 okazu Exp $
// sqlutility.php - defines utility class for modern database operations
/**
 * @package     kernel
 * @subpackage  database
 * 
 * @author	    Kazumi Ono	<onokazu@xoops.org>
 * @copyright	copyright (c) 2000-2003 XOOPS.org
 */

/**
 * Provide some utility methods for databases with modern PDO support
 * 
 * @author Kazumi Ono <onokazu@xoops.org>
 * @copyright copyright (c) 2000-2003 XOOPS.org
 * 
 * @package kernel
 * @subpackage database
 */
class SqlUtility
{
	/**
	 * Function from phpMyAdmin (http://phpwizard.net/projects/phpMyAdmin/)
	 *
	 * Removes comment and splits large sql files into individual queries
	 *
	 * Last revision: September 23, 2001 - gandon
	 *
	 * @param   array    splitted sql commands
	 * @param   string   sql commands
	 * @return  boolean  always true
	 * @access  public
	 */
	function splitMySqlFile(&$ret, $sql)
	{
		$sql = trim($sql);
		$sql_len = strlen($sql);
		$char = '';
		$string_start = '';
		$in_string = false;

		for ($i = 0; $i < $sql_len; ++$i) {
			$char = $sql[$i];

			// We are in a string, check for not escaped end of
			// strings except for backquotes that can't be escaped
			if ($in_string) {
				for (;;) {
					$i = strpos($sql, $string_start, $i);
					if (!$i) {
						break;
					}
					$next_char = $sql[$i + 1];
					if ($string_start == '`' && $next_char == '`') {
						$string_start = '';
						$in_string = false;
						++$i;
						continue 2;
					}
					if ($string_start == '"' && $next_char == '"' && $sql[$i - 1] != '\\') {
						$string_start = '';
						$in_string = false;
						++$i;
						continue 2;
					}
					if ($string_start == "'" && $next_char == "'" && $sql[$i - 1] != '\\') {
						$string_start = '';
						$in_string = false;
						++$i;
						continue 2;
					}
				}
			} elseif (($char == '-' && isset($sql[$i + 1]) && $sql[$i + 1] == "-") || ($char == '#' && ($i == 0 || $sql[$i - 1] == "\n"))) {
				$comment_start = $i;
				// remove leading spaces
				$comment = '';
				while ($char == ' ' || $char == "\t" || $char == "\n") {
					$char = $sql[++$i];
				}
				// get comment type
				if ($char == '-') {
					$comment_type = '--';
					++$i;
				} else {
					$comment_type = '#';
				}

				// get comment value
				while ($char != "\n" && $char != "\r") {
					$comment .= $char;
					$char = $sql[++$i];
				}
				$comments[] = array('start' => $comment_start, 'end' => $i, 'type' => $comment_type, 'comment' => $comment);
			} elseif ($char == ';' && !$in_string) {
				$ret[] = array('query' => substr($sql, 0, $i));
				$sql = ltrim(substr($sql, min($i + 1, $sql_len)));
				$sql_len = strlen($sql);
				$i = 0;
			} elseif ($char == '"' || $char == "'" || $char == '`') {
				$in_string = true;
				$string_start = $char;
			}
		}

		return true;
	}

	/**
	 * Prefix a query with table prefix
	 * 
	 * @param string $query
	 * @param string $prefix
	 * @return array|false
	 */
	public static function prefixQuery($query, $prefix)
	{
		if (empty($query) || empty($prefix)) {
			return false;
		}

		// Pattern to match table names in SQL queries
		$pattern = '/\b(CREATE TABLE|DROP TABLE|INSERT INTO|UPDATE|DELETE FROM|FROM|JOIN|INNER JOIN|LEFT JOIN|RIGHT JOIN)\s+([`"]?)(\w+)([`"]?)/i';
		
		$callback = function($matches) use ($prefix) {
			$operator = strtoupper(trim($matches[1]));
			$quote = $matches[2] ?? '';
			$table = $matches[3];
			
			// Do not prefix if it is already prefixed or is a temporary table
			if (strpos($table, $prefix . '_') === 0 || strpos($table, 'tmp_') === 0 || strpos($table, 'temp_') === 0) {
				return $matches[0];
			}
			
			return $operator . ' ' . $quote . $prefix . '_' . $table . $quote;
		};

		$prefixedQuery = preg_replace_callback($pattern, $callback, $query);
		
		if ($prefixedQuery === null) {
			return false;
		}

		return array($prefixedQuery, '', '', $table);
	}

	/**
	 * Validate table name
	 * 
	 * @param string $table
	 * @return bool
	 */
	public static function isValidTableName($table)
	{
		return preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $table) && 
			   !preg_match('/^[0-9]/', $table) &&
			   strlen($table) <= 64;
	}

	/**
	 * Validate column name
	 * 
	 * @param string $column
	 * @return bool
	 */
	public static function isValidColumnName($column)
	{
		return preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $column) && 
			   strlen($column) <= 64;
	}

	/**
	 * Escape identifier (table/column name)
	 * 
	 * @param string $identifier
	 * @param PDO $pdo
	 * @return string
	 */
	public static function escapeIdentifier($identifier, $pdo = null)
	{
		if ($pdo) {
			return $pdo->quote($identifier);
		}
		
		// Fallback escaping
		return '`' . str_replace('`', '``', $identifier) . '`';
	}

	/**
	 * Build WHERE clause from array
	 * 
	 * @param array $conditions
	 * @param PDO $pdo
	 * @return string
	 */
	public static function buildWhereClause($conditions, $pdo = null)
	{
		if (empty($conditions)) {
			return '';
		}

		$whereParts = array();
		foreach ($conditions as $column => $value) {
			if (is_null($value)) {
				$whereParts[] = self::escapeIdentifier($column, $pdo) . ' IS NULL';
			} elseif (is_array($value)) {
				$escapedValues = array();
				foreach ($value as $val) {
					$escapedValues[] = $pdo ? $pdo->quote($val) : "'" . addslashes($val) . "'";
				}
				$whereParts[] = self::escapeIdentifier($column, $pdo) . ' IN (' . implode(',', $escapedValues) . ')';
			} else {
				$escapedValue = $pdo ? $pdo->quote($value) : "'" . addslashes($value) . "'";
				$whereParts[] = self::escapeIdentifier($column, $pdo) . ' = ' . $escapedValue;
			}
		}

		return ' WHERE ' . implode(' AND ', $whereParts);
	}

	/**
	 * Check if PDO extension is available
	 * 
	 * @param string $driver
	 * @return bool
	 */
	public static function isPDODriverAvailable($driver)
	{
		return in_array($driver, PDO::getAvailableDrivers());
	}

	/**
	 * Get PDO connection string
	 * 
	 * @param string $driver
	 * @param array $config
	 * @return string
	 */
	public static function getDSN($driver, $config)
	{
		switch (strtolower($driver)) {
			case 'mysql':
			case 'mysqli':
				$dsn = 'mysql:host=' . ($config['host'] ?? 'localhost');
				if (isset($config['port'])) {
					$dsn .= ';port=' . $config['port'];
				}
				if (isset($config['dbname'])) {
					$dsn .= ';dbname=' . $config['dbname'];
				}
				if (isset($config['charset'])) {
					$dsn .= ';charset=' . $config['charset'];
				}
				return $dsn;

			case 'postgresql':
			case 'pgsql':
				$dsn = 'pgsql:host=' . ($config['host'] ?? 'localhost');
				if (isset($config['port'])) {
					$dsn .= ';port=' . $config['port'];
				}
				if (isset($config['dbname'])) {
					$dsn .= ';dbname=' . $config['dbname'];
				}
				return $dsn;

			case 'sqlite':
			case 'sqlite3':
				return 'sqlite:' . ($config['path'] ?? '');

			default:
				return false;
		}
	}
}

?>
