<?php
/* Helper functions added for the PHP 8.3 migration (security + PHP 5.6 compatible number handling).
 * Included from config.php so they are available in every script (web pages and scheduled tasks). */

// PHP 8.1+ makes mysqli throw exceptions by default; the application checks errors itself (like on PHP 5.6)
if (function_exists('mysqli_report')) {
	mysqli_report(MYSQLI_REPORT_OFF);
}

// gettext may not be enabled on the PHP 8.3 server: _() must exist
if (!function_exists('_')) {
	function _($text) {
		return $text;
	}
}

/**
 * SECURITY: build a safe destination path for an uploaded file.
 * - only the base name of the client file name is used (no path traversal)
 * - the extension must be in $allowedExtensions (lower case, without dot)
 * - characters that are not letters/digits/space/_-() are replaced, inner dots are removed
 *   (prevents names such as "shell.php.xls" being executed by the web server)
 * Returns the path (string) or false when the file type is not allowed.
 */
if (!function_exists('SafeUploadPath')) {
	function SafeUploadPath($uploadDir, $originalName, $allowedExtensions) {
		$name = basename(str_replace('\\', '/', (string)$originalName));
		$ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
		if ($ext === '' || !in_array($ext, $allowedExtensions, true)) {
			return false;
		}
		$base = pathinfo($name, PATHINFO_FILENAME);
		$base = preg_replace('/[^\p{L}\p{N} _\-()]+/u', '_', $base);
		if ($base === null || trim($base) === '') {
			$base = 'upload_' . date('YmdHis');
		}
		return rtrim($uploadDir, '/\\') . '/' . $base . '.' . $ext;
	}
}

/**
 * SECURITY: sanitize a value that is used as a single file/folder name.
 */
if (!function_exists('SafeFileName')) {
	function SafeFileName($name) {
		$name = basename(str_replace('\\', '/', (string)$name));
		$name = preg_replace('/[^A-Za-z0-9_\-]+/', '_', $name);
		return $name;
	}
}

/**
 * PHP 8 compatibility: PHP 5.6 silently treated '' / non numeric strings as 0 in arithmetic,
 * PHP 8 throws a TypeError ("Unsupported operand types") for '' and non numeric strings.
 * Num() returns the same number PHP 5.6 would have used.
 */
if (!function_exists('Num')) {
	function Num($value) {
		if (is_int($value) || is_float($value)) {
			return $value;
		}
		if ($value === null || is_bool($value)) {
			return (int)$value;
		}
		if (is_array($value) || is_object($value)) {
			return $value; // keep array union ($a + $b) working
		}
		$value = trim((string)$value);
		if (is_numeric($value)) {
			return $value + 0; // numeric string -> int|float
		}
		if (preg_match('/^[+-]?(\d+\.?\d*|\.\d+)([eE][+-]?\d+)?/', $value, $m)) {
			return $m[0] + 0; // leading numeric part, like PHP 5.6
		}
		return 0;
	}
}

/**
 * PHP 5.6 conversion rules for an integer/float parameter of an internal function:
 * null/bool/int/float and (leading) numeric strings are accepted, '' or other strings are rejected
 * (PHP 5.6 then returned NULL/false, PHP 8 throws a TypeError; PHP 8 also treats null as "now" for date()/mktime()).
 */
if (!function_exists('Compat56Number')) {
	function Compat56Number($value, &$ok) {
		$ok = true;
		if (is_int($value) || is_float($value)) {
			return $value;
		}
		if ($value === null || is_bool($value)) {
			return (int)$value;
		}
		if (is_string($value)) {
			$v = ltrim($value);
			if (is_numeric($v)) {
				return $v + 0;
			}
			if (preg_match('/^[+-]?(\d+\.?\d*|\.\d+)([eE][+-]?\d+)?/', $v, $m)) {
				return $m[0] + 0;
			}
		}
		$ok = false;
		return 0;
	}
}

/** mktime() with PHP 5.6 argument handling (returns false for '' / non numeric arguments, null means 0) */
if (!function_exists('CompatMktime')) {
	function CompatMktime() {
		$args = func_get_args();
		foreach ($args as $k => $v) {
			$n = Compat56Number($v, $ok);
			if (!$ok) {
				return false;
			}
			$args[$k] = (int)$n;
		}
		if (!$args) {
			return time();
		}
		return call_user_func_array('mktime', $args);
	}
}

/** gmmktime() with PHP 5.6 argument handling */
if (!function_exists('CompatGmmktime')) {
	function CompatGmmktime() {
		$args = func_get_args();
		foreach ($args as $k => $v) {
			$n = Compat56Number($v, $ok);
			if (!$ok) {
				return false;
			}
			$args[$k] = (int)$n;
		}
		if (!$args) {
			return time();
		}
		return call_user_func_array('gmmktime', $args);
	}
}

/** date($format, $timestamp) with PHP 5.6 argument handling (null = 1970, '' = false) */
if (!function_exists('CompatDate')) {
	function CompatDate($format, $timestamp = null) {
		if (func_num_args() < 2) {
			return date($format);
		}
		$n = Compat56Number($timestamp, $ok);
		if (!$ok) {
			return false;
		}
		return date($format, (int)$n);
	}
}

/** number_format() with PHP 5.6 argument handling ('' / non numeric -> NULL instead of TypeError) */
if (!function_exists('CompatNumberFormat')) {
	function CompatNumberFormat($number, $decimals = 0, $decPoint = '.', $thousandsSep = ',') {
		$n = Compat56Number($number, $ok);
		if (!$ok) {
			return null;
		}
		$d = Compat56Number($decimals, $ok);
		if (!$ok) {
			return null;
		}
		if (func_num_args() >= 4) {
			return number_format((float)$n, (int)$d, (string)$decPoint, (string)$thousandsSep);
		}
		return number_format((float)$n, (int)$d);
	}
}

?>
