<?php
   
$pdf->line($RectLeft, $RectTop, $RectRight, $RectTop);
$pdf->line($RectLeft, $YPos-$line_height/2 , $RectRight, $YPos-$line_height/2);
$pdf->line($RectLeft, $RectTop , $RectLeft, $YPos-$line_height/2);
       
$LeftOvers = $pdf->addTextWrap($RectLeft,$YPos,$field0width,$FontSize,_('Date.'), 'center');
$pdf->line($RectLeft+$field0width, $RectTop,$RectLeft+$field0width, $YPos-$line_height/2);
    
if ($selectedForm == 'Long_Form'){
  	$LeftOvers = $pdf->addTextWrap($RectLeft+$field0width+$LeftIndent,$YPos,$field1width,$FontSize,_('Project'), 'left');
  	$pdf->line($RectLeft+$field0width+$field1width, $RectTop,$RectLeft+$field0width+$field1width, $YPos-$line_height/2);
}    

$LeftOvers = $pdf->addTextWrap($RectLeft+$field0width+$field1width+$LeftIndent,$YPos,$field2width,$FontSize,_('Task'), 'left');
$pdf->line($RectLeft+$field0width+$field1width+$field2width, $RectTop,$RectLeft+$field0width+$field1width+$field2width, $YPos-$line_height/2);

if ($selectedForm == 'Long_Form'){    
   	$LeftOvers = $pdf->addTextWrap($RectLeft+$field0width+$field1width+$field2width+$LeftIndent,$YPos,$field3width,$FontSize,_('Description'), 'left');
   	$pdf->line($RectLeft+$field0width+$field1width+$field2width+$field3width, $RectTop,$RectLeft+$field0width+$field1width+$field2width+$field3width, $YPos-$line_height/2);
}
    
$LeftOvers = $pdf->addTextWrap($RectLeft+$field0width+$field1width+$field2width+$field3width,$YPos,$field4width,$FontSize,_('From'), 'center');   
$pdf->line($RectLeft+$field0width+$field1width+$field2width+$field3width+$field4width, $RectTop,$RectLeft+$field0width+$field1width+$field2width+$field3width+$field4width, $YPos-$line_height/2);
    
$LeftOvers = $pdf->addTextWrap($RectLeft+$field0width+$field1width+$field2width+$field3width+$field4width,$YPos,$field5width,$FontSize,_('To'), 'center');
$pdf->line($RectLeft+$field0width+$field1width+$field2width+$field3width+$field4width+$field5width, $RectTop,$RectLeft+$field0width+$field1width+$field2width+$field3width+$field4width+$field5width, $YPos-$line_height/2);
	
$LeftOvers = $pdf->addTextWrap($RectLeft+$field0width+$field1width+$field2width+$field3width+$field4width+$field5width,$YPos,$field6width,$FontSize,_('OffTime'), 'center');
$pdf->line($RectLeft+$field0width+$field1width+$field2width+$field3width+$field4width+$field5width+$field6width, $RectTop,$RectLeft+$field0width+$field1width+$field2width+$field3width+$field4width+$field5width+$field6width, $YPos-$line_height/2);
	
$LeftOvers = $pdf->addTextWrap($RectLeft+$field0width+$field1width+$field2width+$field3width+$field4width+$field5width+$field6width,$YPos,$field7width,$FontSize,_('OT.'), 'center');
$pdf->line($RectLeft+$field0width+$field1width+$field2width+$field3width+$field4width+$field5width+$field6width+$field7width, $RectTop,$RectLeft+$field0width+$field1width+$field2width+$field3width+$field4width+$field5width+$field6width+$field7width, $YPos-$line_height/2);
	    																				
$YPos -= $line_height;
   
$FontSize=5;    
$pdf->selectFont('./fonts/Arial.afm');
    
?>