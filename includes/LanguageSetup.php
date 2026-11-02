<?php
/* This file is included in session.inc or PDFStarter.php or a report script that does not use PDFStarter.php
to check for the existance of gettext function and setup the necessary enviroment to allow for automatic translation

Set language - defined in config.php or user variable when logging in (session.inc)
NB this language must also exist in the locale on the web-server
normally the lower case two character country code underscore uppercase
2 character country code does the trick  except for en !!*/

// PHP 8: if the gettext extension is not enabled, provide a pass-through _() so the application still works
if (!function_exists('_')) {
	function _($text) {
		return $text;
	}
}

// Specify location of translation tables
// SECURITY: the language code is used for setlocale(), accept only a locale-like value
If (isset($_POST['Language']) && preg_match('/^[A-Za-z]{2,3}([_-][A-Za-z]{2,3})?(\.[A-Za-z0-9-]+)?$/', $_POST['Language'])) {
	$_SESSION['Language'] = $_POST['Language'];
	$Language = $_POST['Language'];
} elseif (!isset($_SESSION['Language'])) {
	$_SESSION['Language'] = $DefaultLanguage;
	$Language = $DefaultLanguage;
} else {
	$Language = $_SESSION['Language'];
}
 
if (function_exists('gettext')){
	$Locale = setlocale (LC_ALL, $_SESSION['Language']);
	bindtextdomain ('messages', './locale');
	textdomain ('messages');
}

?>