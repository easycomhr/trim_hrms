<?php
/* 
 * PDF page header .
 * 
 *
 */
	 
$PageNumber++;
if ($PageNumber>1){
	$pdf->newPage();
}
// I want to make more space than default Page margin
$Left_Margin=20;
$Right_Margin=6;
$LeftIndent=3;	 	// For left alignment column, an indent make it look more beautiful
$RowTopIndent=3;	// To adjust the top position of data in a row.
		
$FontSize = 8;
$AddMoreHeaderSpace=5;  // Otherwise the Logo is too near the top of page
$YPos = $Page_Height - $Top_Margin-$AddMoreHeaderSpace;
$LogoHeight=20;
$pdf->addJpegFromFile('companies/' . $_SESSION['DatabaseName'] . '/logo.jpg',$Left_Margin,$YPos,120,$LogoHeight);
	
$YPos=$YPos-($LogoHeight/2); 
$pdf->addText($Left_Margin,$YPos,$FontSize,$_SESSION['CompanyRecord']['coyname']);
 	
$pdf->selectFont('./fonts/Arial.afm');
$pdf->addText($Page_Width-$Right_Margin-120,$YPos,$FontSize,
	_('Printed'). ': ' . date($_SESSION['DefaultDateFormat'])
	. '   '. _('Page'). ' ' . $PageNumber);
 	
 	
$YPos -= 2*$line_height;
$FontSize =16;
$pdf->selectFont('./fonts/Arial-Bold.afm');
$Heading1 = _("$pdftitle") ;
	
// Each character $FontSize =16 occupies around 11 pixels on the PDF report.
$pdf->addText($Left_Margin +$Page_Width/2 - 11*strlen($Heading1)/2, $YPos, $FontSize, strtoupper($Heading1));
	
if ($ReportDate<>'') {
	$YPos -= $line_height + 2;
	$FontSize =10;
	$Heading2 = _('FOR') . ': ' . strtoupper($ReportDate);
	// Each character with $FontSize =10 occupies around 7 pixels on the PDF report.
	$pdf->addText($Left_Margin + $Page_Width/2 - 7*strlen($Heading2)/2, $YPos, $FontSize, $Heading2);
	$YPos -= 3*$line_height;
		
} elseif ($TableName<>'') {
	$YPos -= $line_height + 2;
	$FontSize =10;
	$Heading2 = _('TIMESHEET') . ': ' . strtoupper($TableName);
	// Each character with $FontSize =10 occupies around 7 pixels on the PDF report.
	$pdf->addText($Left_Margin , $YPos, $FontSize, $Heading2);
		$YPos -= 2*$line_height;
}
			
/*Set up headings */
$FontSize=7;
$pdf->selectFont('./fonts/Arial-Bold.afm');

$field0width=55;   // Date
if ($selectedForm == 'Long_Form') {
	$field1width=120;  // Project
	$field2width=80;   // Task
    $field3width=160;  // Description
}    
$field4width=30;   // From
$field5width=30;   // To
$field6width=35;   // OffTime
$field7width=38;   // OT Factor
    
$RectTop=$YPos + $line_height + 3;
$RectLeft=$Left_Margin + 2;
$RectRight=$RectLeft + $field0width + $field1width + $field2width + $field3width + $field4width + $field5width + $field6width + $field7width;
$RectTop_SecondLine=$YPos - 2*$line_height/3;
    
$pdf->line($RectLeft, $RectTop,$RectRight, $RectTop);
$pdf->line($RectLeft, $YPos-$line_height/2 ,$RectRight, $YPos-$line_height/2);
$pdf->line($RectLeft, $RectTop ,$RectLeft, $YPos-$line_height/2);
       
$LeftOvers = $pdf->addTextWrap($RectLeft,$YPos,$field0width,$FontSize,_('Date.'), 'center');
$pdf->line($RectLeft+$field0width, $RectTop,$RectLeft+$field0width, $YPos-$line_height/2);

if ($selectedForm == 'Long_Form') {    
	$LeftOvers = $pdf->addTextWrap($RectLeft+$field0width+$LeftIndent,$YPos,$field1width,$FontSize,_('Project'), 'left');
	$pdf->line($RectLeft+$field0width+$field1width, $RectTop,$RectLeft+$field0width+$field1width, $YPos-$line_height/2);
    
	$LeftOvers = $pdf->addTextWrap($RectLeft+$field0width+$field1width+$LeftIndent,$YPos,$field2width,$FontSize,_('Task'), 'left');
	$pdf->line($RectLeft+$field0width+$field1width+$field2width, $RectTop,$RectLeft+$field0width+$field1width+$field2width, $YPos-$line_height/2);
    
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

$FontSize=7;    
$pdf->selectFont('./fonts/Arial.afm');
    
?>