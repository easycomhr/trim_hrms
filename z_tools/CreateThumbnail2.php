<?php
	$sourcePath = "C:\\Apache\\htdocs\\nidecsankyo\\images\\";	// Path of original image
	$sourceName = ""; 				// Name of original image
	$thumbPath = "C:\\Apache\\htdocs\\nidecsankyo\\thumb\\";	// Writeable thumb path
	$thumbWidth = 80; // Intended dimension of thumb
	$thumbHeight = 120; // Intended dimension of thumb

	$dir_handle = opendir($sourcePath) or die("Unable to open $sourcePath");
	$total = 0;
	//running the while loop
	while ($sourceName = readdir($dir_handle)) {
		$ext = strrchr($sourceName, '.');
		if($ext != '.png'){
			continue;
		}
		// Beyond this point is simply code.
		$sourceImage = imagecreatefrompng("$sourcePath/$sourceName");
		$sourceWidth = imagesx($sourceImage);
		$sourceHeight = imagesy($sourceImage);

		$targetImage = imagecreate($thumbWidth, $thumbHeight);
		imagecopyresized($targetImage, $sourceImage, 0, 0, 0, 0, $thumbWidth, $thumbHeight, imagesx($sourceImage), imagesy($sourceImage));
		imagepng($targetImage, "$thumbPath/$sourceName");
		
		echo "Create thumbnail of image $sourceName <br/>\n";
		unset($sourceImage);
		unset($targetImage);
		$total += 1;
	}
	echo "Total thumnail: $total <br/>\n";
?>