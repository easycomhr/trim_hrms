<?php
	// SECURITY: only logged in users may upload (this script was reachable without login)
	include_once('includes/session.inc');

	$uploaddir = 'tmp/images/';
	$THUMB_NAILS = 'Thumbnails/';//must add flash 
	$THUMB_WIDTH = 100;
	$THUMB_HEIGHT = 100;

	// SECURITY: the MIME type sent by the browser can be forged -> verify the real image content and use a whitelist of extensions
	$allowedImageTypes = array('jpeg' => 'jpeg', 'jpg' => 'jpg', 'pjpeg' => 'pjpeg', 'png' => 'png', 'x-png' => 'png', 'gif' => 'gif', 'bmp' => 'bmp', 'webp' => 'webp');
	$imgInfo = (isset($_FILES['photo-path']) && is_uploaded_file($_FILES['photo-path']['tmp_name'])) ? @getimagesize($_FILES['photo-path']['tmp_name']) : false;
	$isImage = ($imgInfo !== false);

	if($isImage){
		$employeeId = (isset($_REQUEST['EmployeeID']) && $_REQUEST['EmployeeID'] != '') ? $_REQUEST['EmployeeID'] : ((isset($_REQUEST['file_name']) && $_REQUEST['file_name'] != '') ? $_REQUEST['file_name'] : '');
		$file_name = ($employeeId != '') ? SafeFileName($employeeId) : '';
		$ext = strtolower(pathinfo($_FILES['photo-path']['name'], PATHINFO_EXTENSION));
		if (!isset($allowedImageTypes[$ext])) {
			$mimeType = isset($imgInfo['mime']) ? strtolower(preg_replace('/^image\//', '', $imgInfo['mime'])) : strtolower(preg_replace('/^image\//', '', $_FILES['photo-path']['type']));
			$ext = isset($allowedImageTypes[$mimeType]) ? $allowedImageTypes[$mimeType] : '';
		}
		if($file_name != ''){
			if ($ext === '') {
				echo '{success:false, file:'.json_encode($_FILES['photo-path']['name']).'}';
				exit;
			}
			$file_name = $file_name.'.'.$ext;
		}else{
			$file_name = SafeUploadPath('', $_FILES['photo-path']['name'], array_keys($allowedImageTypes));
			if ($file_name === false) {
				echo '{success:false, file:'.json_encode($_FILES['photo-path']['name']).'}';
				exit;
			}
			$file_name = basename($file_name);
		}
		if (!is_dir($uploaddir)) {
			@mkdir($uploaddir, 0775, true);
		}
		if (!is_dir($uploaddir . $THUMB_NAILS)) {
			@mkdir($uploaddir . $THUMB_NAILS, 0775, true);
		}
		$uploadfile = $uploaddir . $file_name;

		if(move_uploaded_file($_FILES['photo-path']['tmp_name'], $uploadfile)){
			//create thumbnail image
			
			$thumbnail = $uploaddir . $THUMB_NAILS . $file_name;//thumbnail

			list($width, $height) = $imgInfo; 
			
			$modwidth = 80; 
 
            $diff = Num($width) / $modwidth;

            $modheight = (int)round(Num($height) / Num($diff)); 
            if (Num($modheight) < 1) {
                $modheight = 1;
            }
            $tn = imagecreatetruecolor($modwidth, $modheight) ;
            
            // PHP 8: imagecopyresampled() throws a TypeError when the source image could not be loaded
            // (PHP 5.6 only raised a suppressed warning), so the image is loaded from any supported format.
            $image = @imagecreatefromjpeg($uploadfile) ;
            if (!$image) {
                $image = @imagecreatefromstring(file_get_contents($uploadfile));
            }
            if ($image) {
                @imagecopyresampled($tn, $image, 0, 0, 0, 0, $modwidth, $modheight, $width, $height) ;
            }

            imagejpeg($tn, $thumbnail, 100) ;

			if ($employeeId != '') {
				$sqlUpdatePhoto = "UPDATE tblusers SET photopath = '" . DB_escape_string($file_name) . "' WHERE userid = '" . DB_escape_string($employeeId) . "'";
				DB_query($sqlUpdatePhoto, $db);
			}
       
			echo '{success:true, file:'.json_encode($file_name).', full_path:'.json_encode($uploaddir . $file_name).', thumbnail_path:'.json_encode($uploaddir . $THUMB_NAILS. $file_name).'}';
		 	exit;
		}
	}
    echo '{success:false, file:'.json_encode(isset($_FILES['photo-path']['name']) ? $_FILES['photo-path']['name'] : '').'}';
?>
