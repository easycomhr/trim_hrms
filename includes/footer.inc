<?php

// You have to look header.inc for opening markers which their corresponding closing markers are put in this file

								echo '<br/>';
							echo '</TD>'; // Table ID="mainpage", TR#01, TD#01
						echo '</TR>'; // Table ID="mainpage", TR#01
					echo '</TABLE>'; // ID='mainpage'
				echo '</TD>'; // Table ID="entirebrowser", TR#01, TD#01
	
			/*Do the borders */
				echo "<TD bgcolor='#555555' colspan='3'></TD>";
			echo '</TR>'; // Table ID="entirebrowser", TR#01
			echo "<TR bgcolor='#555555'><TD  colspan='3'></TD></TR>";
			echo "<TR bgcolor='#555555'><TD class='footer_line' colspan='5'><font size='1'>&nbsp;</font></TD></TR>";
	
		echo '</TABLE>'; // ID="entirebrowser"

		$endTime = microtime(true);
		$ss =  number_format(Num($endTime)-Num($_SESSION['STARTTIME']),5,',','.');

		echo "<DIV style='background: #BDC7D5 !important;'>";
			echo '<TABLE align=center ID=footer style="background:transparent !important;" >';
				echo '<TR>';
				echo '<TD class="echo" align=center style="background:transparent !important;">';
						echo '<font size=1>' . str_replace("_", " ", 'VTM') . ' | ' . "<label id='date_label'></label>" . " (Page loaded in $ss seconds)" . '</font>';
					echo '</TD>';
								
				echo '</TR>';
		echo "<DIV>";
	echo '</BODY>';
echo '</HTML>';

?>



<script>


	
		var now = new Date();
		var atm = 'AM';
		var hour = now.getHours();
		
		if(hour >= 12){
			hour = hour - 12;
			atm = 'PM';
		}
	
		var day = now.getDay();
	
		if(day == 1){
			day = 'Monday';
		}else if(day == 2){
			day = 'Tuesday';
		}else if(day == 3){
			day = 'Wednesday';
		}else if(day == 4){
			day = 'Thursday';
		}else if(day == 5){
			day = 'Friday';
		}else if(day == 6){
			day = 'Saturday';
		}else if(day == 0){
			day = 'Sunday';
		}
		
		document.getElementById("date_label").innerHTML = day+' '+now.getDate()+'/'+(now.getMonth()+1)+'/'+now.getFullYear() + ' | ' + hour+':'+now.getMinutes() + ' ' +atm;
	
		window.setInterval(function () {
			
			now = new Date();
	
			atm = 'AM';
			hour = now.getHours();
			if(hour >= 12){
				hour = hour - 12;
				atm = 'PM';
			}
	
			day = now.getDay();
	
			if(day == 1){
				day = 'Monday';
			}else if(day == 2){
				day = 'Tuesday';
			}else if(day == 3){
				day = 'Wednesday';
			}else if(day == 4){
				day = 'Thursday';
			}else if(day == 5){
				day = 'Friday';
			}else if(day == 6){
				day = 'Saturday';
			}else if(day == 0){
				day = 'Sunday';
			}
			
			document.getElementById("date_label").innerHTML = day+' '+now.getDate()+'/'+(now.getMonth()+1)+'/'+now.getFullYear() + ' | ' + hour+':'+now.getMinutes() + ' ' +atm;
	      
	    }, 5000);
	


</script>
