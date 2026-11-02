<?php

if(!session_id()){ 
	@session_start();
}

define ("Distortion",0);
define ("Distance",20);
define("Turn",60);
define("Doping",0);

$r[0]="biegcgbiamakhieggghiimikhqimiohqesgsbqescsbqamao";
$r[1]="ckegdiegeieheielekelenemeneqeoeqeserescsdsesgsfs";
$r[2]="bhegcgbhakaihheggghhijiiasescsesisgsijgmikgmasdp";
$r[3]="bhegcgbhajaiegijigdmijimdmipimbrescsbrapaqesipis";
$r[4]="egckdiaockbmaocobocoeodoeogofogoiohogignglgngsgq";
$r[5]="agegcgegigggigiiihagamakamekakekioikesioisaqesas";
$r[6]="biegcgbiaoakaoekakekioikesioiseghhggbrescsbraoaq";
$r[7]="agaiahagcgbgcgegdgegggfgggighgiggkhigkeofmeocsdq";
$r[8]="ajegagegijigajemamemijimapemamemipimapesasesipis";
$r[9]="hqesgshqikinikeoioeoakaoegakagesbrcshheggghhikii";

echo "v=";

$cont=-1;
$code="";

for ($f=0;$f<5;$f++) {
	$n[$f]=rand(0,9);
	$code.=(string)$n[$f];
	$dist=0;
	if ($f==0){
		$dist = rand(0,Distance/4);
	}elseif ($f==4){
		$dist=-rand(0,Distance/4);
	}else{
		$dist=rand(-Distance/4,Distance/4);
	}
	$ang=rand(-1500,1500)*Turn/100000;
	for ($g=0;Num($g)<8;$g++){
		$ala=$n[$f];
		if ((rand(0,200)<Doping) and (Num($g)>0)){
 			$g--;
			$ala=rand(0,9);
		}
		$cont++;
		$c[$cont]="";
		for ($h=0;Num($h)<3;$h++){
			$nx=((ord(substr($r[$ala],(Num($g)*6)+(Num($h)*2),1))-96)*5)-25;
			$ny=((ord(substr($r[$ala],(Num($g)*6)+(Num($h)*2)+1,1))-96)*5)-65;
			$ian=atan2($ny,$nx);
			$ian=Num($ian)+Num($ang);
			$hip=sqrt(pow(Num($nx),2)+pow(Num($ny),2));
			$nx=25+Num($hip)*cos($ian)+rand(-Distortion/5,Distortion/5)+(Num($dist)+50*$f);
			$ny=65+Num($hip)*sin($ian)+rand(-Distortion/5,Distortion/5);
			if (Num($nx)<1){
				$nx=1;
			}
			if (Num($nx)>250){
				$nx=250;
			}
			$x=substr("0".dechex($nx),-2);
			$y=substr("0".dechex($ny),-2);
			$c[$cont].=$x.$y;
		}
	}
}
for ($f=0;$f<21;$f++) {
	$g=rand(0,$cont);
	$h=rand(0,$cont);
	$x=$c[$g];
	$c[$g]=$c[$h];
	$c[$h]=$x;
}
$_SESSION["code"]=$code; 
for ($f=0;$f<=$cont;$f++){
	echo $c[$f];
}
?>

