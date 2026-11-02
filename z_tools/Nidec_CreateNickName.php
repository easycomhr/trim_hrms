<?php
include_once('includes/session.inc');
$title = _('Time Recorder Setting Editor');
include_once('includes/xheader.inc');

if ( array_key_exists('submit',$_POST)){	
	//start create hash table user
	$hashTableUser = array();
	$sql = "SELECT `userid`, `realname` FROM `tblusers`";
	$result = DB_query($sql,$db);
	while($myrow = DB_fetch_array($result))	{
		$hashTableUser[$myrow["userid"]] = $myrow["userid"];
	}	
	if( $result ) {
		DB_free_result($result);
	}
	//end
	
	//Start create nickName
	foreach($hashTableUser as $key => $value){
		$nickName = MakeNickName($value);
		$sql = "UPDATE tblusers SET nickname ='".$nickName."' WHERE `userid`='".$key."'";
		DB_query($sql,$db);
	}
	//end
}
function MakeNickName($fullName){
	$elements = preg_split('/[ ]+/',$fullName);

	$namePos = count($elements) -1;
	$nickName = $elements[$namePos];

	for($i=0;$i < count($elements)-1;$i++){
		$nickName = $nickName . mb_substr($elements[$i],0,1,'UTF-8');
	}
	return $nickName;
}
			
echo "".
'<form enctype="multipart/form-data" method="POST">'.
	'<table width="500">'.
		'<tr><td><p><input type="submit" name="submit" value="Create NickName" /></p></td></tr>'.
	'</table>'.
'</form>'.
"";
include_once('includes/xfooter.inc');
?>