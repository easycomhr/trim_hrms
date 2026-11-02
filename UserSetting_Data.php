<?php
$pageSecurity = 1;
include_once('includes/session.inc');

$type = isset($_REQUEST['type']) ? $_REQUEST['type'] : '' ;
//$action = $_REQUEST['action'];

if($type == 'get'){
	
	$data = "{success:true";
	$data .= ", 'rows': [";
	$LangDirHandle = dir('locale/');
	while (false != ($LanguageEntry = $LangDirHandle->read())){
		if (is_dir('locale/' . $LanguageEntry) and ($LanguageEntry != '..') and ($LanguageEntry != 'CVS') and ($LanguageEntry!='.') and ($LanguageEntry!='.svn')){
			if ($_SESSION['Language'] == $LanguageEntry){
				
				$language = $LanguageEntry;
				
			}else{
				$language = $LanguageEntry;
				$data .= sprintf("{ 'language': '%s'},",
				$LanguageEntry);
				
			}
		}
	}
	
	$data = substr($data,0,strlen($data)-1);
	$data .= '],language:"'.$language.'"';
	$data .= '}';
	echo $data;
	
}else if($type == 'theme'){
	
	$data = "{success:true";
	$data .= ", 'rows': [";
	$themeDirectory = dir('css/');
	while (false != ($themeName = $themeDirectory->read())){
		if (is_dir("css/$themeName") and ($themeName != '.') and ($themeName != '..') and ($themeName != 'CVS') and ($themeName != '.svn') and (substr($themeName,0,6)=='theme_')){
			if ($_SESSION['Theme'] == $themeName){
				
				$theme = substr($themeName,6);
				
			}
				
				$data .= sprintf("{ 'theme': '%s','themename':'%s'},",
				$themeName,
				substr($themeName,6));
				
			
		}
	}
	
	$data = substr($data,0,strlen($data)-1);
	$data .= '],theme:"'.$theme.'"';
	$data .= '}';
	echo $data;	
	
}else{
	
	$maxdisplay = isset($_REQUEST['record'])?$_REQUEST['record']:'';
	$theme = isset($_REQUEST['theme'])? 'theme_'.$_REQUEST['theme']:'';
	$language = isset($_REQUEST['language'])? trim($_REQUEST['language'],'_GB'):'';
	$pass = isset($_REQUEST['newpassword'])?$_REQUEST['newpassword']:'';
	$comemail = isset($_REQUEST['companyemail'])?$_REQUEST['companyemail']:'';
	$priemail = isset($_REQUEST['privateemail'])?$_REQUEST['privateemail']:'';

	$sql =	" UPDATE tblusers " .
					" SET displayrecordsmax=" .$maxdisplay. ", " .
					" theme='" . $theme . "', " .
					" language='" . $language . "', " .
					" companyemail='" . $comemail . "', " .
					" privateemail='" . $priemail . "', " .
					" password='" . CryptPass($pass) . "' " .
					" WHERE userid = '" . $_SESSION['UserID'] . "' ";
		
	$result = DB_query($sql, $db);
	$_SESSION['Theme'] = $theme;
	if($result){
		
		echo '{success: true, msg: "ok"}';		
		exit;
		
	}else{
		
		echo '{success: false}';
		exit;
		
	}
}

?>