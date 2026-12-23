<?php
// SECURITY: only logged in users may upload (this script was reachable without login)
include_once('includes/session.inc');

// SECURITY: folder name comes from the request -> no path traversal ("../") allowed
$folder = (isset($_REQUEST['file_name']) and ($_REQUEST['file_name'] != '')) ? SafeFileName($_REQUEST['file_name']) : '';

// SECURITY: only document / image files are accepted (no .php, .phtml, ...)
$allowedCvExtensions = array('pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'rtf', 'txt', 'odt', 'ods', 'jpg', 'jpeg', 'png', 'gif', 'bmp', 'zip', 'rar', '7z');
$file_name = isset($_FILES['cv-path']['name']) ? SafeUploadPath('', $_FILES['cv-path']['name'], $allowedCvExtensions) : false;
if ($file_name === false) {
	echo '{success:false, msg:'.json_encode(isset($_FILES['cv-path']['type']) ? $_FILES['cv-path']['type'] : '').'}';
	exit;
}
$file_name = basename($file_name);

if(!is_dir("tmp/files/".$folder."/")){
	
	@mkdir("tmp/files/".$folder."/", 0775, true);
	
}

$uploaddir = "tmp/files/".$folder."/";

$uploadfile = $uploaddir . $file_name;

if(!move_uploaded_file($_FILES['cv-path']['tmp_name'], $uploadfile)){
	echo '{success:false, msg:'.json_encode($_FILES['cv-path']['type']).'}';
	exit;
}

echo '{success:true, file:'.json_encode($file_name).'}';

?>
