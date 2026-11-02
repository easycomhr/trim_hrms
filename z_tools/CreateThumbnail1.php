<?php

include "config.php";
$THUMB_NAILS = 'Thumbnails/';
$THUMB_WIDTH = 100;
$THUMB_HEIGHT = 100;

$d = dir($PHOTO_PATH);
$counter = 0;
while($f = $d->read()){
    if($f == '.' || $f == '..' || substr($f, 0, 1) == '.' || $f == '')continue;
    $file_name = $PHOTO_PATH.$f;
    $thumbnail = $PHOTO_PATH.$THUMB_NAILS.$f;

    if(is_dir($file_name))
    	continue;

	echo 'File: '.$f."<br/>";
	list($width, $height) = getimagesize($file_name) ; 
			
	$modwidth = $THUMB_WIDTH; 
 
    $diff = $width / $modwidth;
 
    $modheight = $height / $diff; 
    $tn = imagecreatetruecolor($modwidth, $modheight) ;
            
    $image = imagecreatefromjpeg($file_name) ; 
    imagecopyresampled($tn, $image, 0, 0, 0, 0, $modwidth, $modheight, $width, $height) ;
 
    imagejpeg($tn, $thumbnail, 100) ;
    $counter +=1;

}
$d->close();

echo 'Create total ' . $counter . ' thumbnails.';
?>
