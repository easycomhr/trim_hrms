<?php
include_once('config.php');
include_once ('includes/session.inc');

 
//Use  regular expression to filter file
//Get all file: /(.*\..*)/
//Get file php or gif: /(.*\.php)|(.*\.gif)/
$FILTER = "/(.*\..*)/";

// from php manual page
function formatBytes($val, $digits = 3, $mode = "SI", $bB = "B"){ //$mode == "SI"|"IEC", $bB == "b"|"B"
   $si = array("", "K", "M", "G", "T", "P", "E", "Z", "Y");
   $iec = array("", "Ki", "Mi", "Gi", "Ti", "Pi", "Ei", "Zi", "Yi");
   switch(strtoupper($mode)) {
       case "SI" : $factor = 1000; $symbols = $si; break;
       case "IEC" : $factor = 1024; $symbols = $iec; break;
       default : $factor = 1000; $symbols = $si; break;
   }
   switch($bB) {
       case "b" : $val = Num($val) * 8; break;
       default : $bB = "B"; break;
   }
   for($i=0;$i<count($symbols)-1 && $val>=$factor;$i++)
       $val = Num($val) / $factor;
   $p = strpos($val, ".");
   if($p !== false && $p > $digits) $val = round(Num($val));
   elseif($p !== false) $val = round(Num($val), Num($digits)-Num($p));
   return round(Num($val), $digits) . " " . $symbols[$i] . $bB;
}

$action = (isset($_REQUEST['action']) && $_REQUEST['action'] != '')?$_REQUEST['action']:"";
$dir = dirname(__FILE__) . "/tmp/files/";

if($action == 'get'){

    $node = (isset($_REQUEST['EmployeeID']) && $_REQUEST['EmployeeID'] != '')?$_REQUEST['EmployeeID']:"";

    if(strpos($node, '..') !== false){
        die("{msg: 'Nice try buddy.'}");
    }

    $data = "{success:true";
    $data .= ", 'rows': [ ";

    $d = @dir($dir.$node);
    if($d){

        while($f = $d->read()){
            if($f == '.' || $f == '..' || substr($f, 0, 1) == '.')continue;
            $lastmod = CompatDate('d-m-Y',filemtime($dir.$node.'/'.$f));
            $data .= "{'filename':'$f','modifydate':'$lastmod'},";

        }

        $d->close();
        $data = substr($data, 0, strlen($data)-1);
        $data .= ']';
        $data .= '}';
        echo $data;

    }else{

        echo "{success:true, 'rows': []}";

    }
}else if($action == 'delete'){
    $id = (isset($_REQUEST['id']) && $_REQUEST['id'] != '')?$_REQUEST['id']:"";
    $filename = (isset($_REQUEST['filename']) && $_REQUEST['filename'] != '')?$_REQUEST['filename']:"";
    if (strpos($id, '..') === false && strpos($filename, '..') === false) {
        $path = $dir.$id."/".$filename;
        if (is_file($path)) {
            @unlink($path);
        }
    }
    echo "{success:true}";
}


?>