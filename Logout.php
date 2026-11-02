<?php
include_once('includes/session.inc');

$browser = getBrowser();

?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=us-ascii" />
<link
	rel="icon" href="css/VTMlogo.png"
	type="image/x-icon" />
<link
	rel="shortcut icon" href="css/VTMlogo.png"
	type="image/x-icon" />
<link rel="stylesheet" href="css/<?php echo $theme;?>/login.css" type="text/css" />
<title><?php echo $_SESSION['CompanyRecord']['coyname'];?> - <?php echo _('Log Off'); ?></title>

<style type="text/css">
.login-body {
    
	background: <?php echo $background; ?> !important;
}

.x-window-tc{background:<?php echo $backgroundBorder; ?> !important;border-radius: 5px 5px 5px 5px;}
			.x-window-tl{background:<?php echo $backgroundBorder; ?> !important;border-radius: 5px 5px 0px 0px;}
			.x-window-tr{background:<?php echo $backgroundBorder; ?> !important;border-radius: 5px 5px 5px 5px;}
			.x-window-bc{background:<?php echo $backgroundBorder; ?> !important;border-radius: 5px 5px 5px 5px;}
			.x-window-bl{background:<?php echo $backgroundBorder; ?> !important;border-radius: 0px 0px 5px 5px;}
			.x-window-br{background:<?php echo $backgroundBorder; ?> !important;border-radius: 5px 5px 5px 5px;}
			.x-window-mc{background:<?php echo $backgroundBorder; ?> !important;border-radius: 5px 5px 5px 5px;}
			.x-window-ml{background:<?php echo $backgroundBorder; ?> !important;}
			.x-window-mr{background:<?php echo $backgroundBorder; ?> !important;}	

#box
{
    position: absolute;
    width: 500px;
    height: 500px;
    left: 50%;
    top: 50%;
    margin-left: -250px;
    margin-top: -200px;
}
.util-FormIntro-sepx {
	overflow: hidden;
	background-image: url(css/x-ux-formintro-sepx.png);
	background-position: center;
	background-repeat: repeat-x;
}
</style>

<script type="text/javascript">
</script>

 <link href="css/ext-all.css" media="screen" rel="stylesheet" type="text/css" />
<link href="css/loginExtra.css" media="screen" rel="stylesheet" type="text/css" /> 
</head>

<body class="login-body">
<form action="<?php echo $_SERVER['PHP_SELF'];?>" name="loginform" method="post">
<div class=" x-window reception-LoginWindow" id="box">	
	<div class="x-window-tl">
		<div class="x-window-tr">
			<div class="x-window-tc">
				<?php switch($browser){case 'MF':?>
							<div style="-moz-user-select: none;" id="ext-gen40" class="x-window-header x-unselectable">
							<?php break;case 'IE':?>
							<div style="-moz-user-select: none;margin-bottom:5px;" id="ext-gen40" class="x-window-header x-unselectable">
							<?php break;case 'AS':?>
							<div style="-moz-user-select: none;" id="ext-gen40" class="x-window-header x-unselectable">
							<?php break;case 'GC':?>
							<div style="-moz-user-select: none;" id="ext-gen40" class="x-window-header x-unselectable">
							<?php break;case 'Opera':?>
							<div style="-moz-user-select: none;" id="ext-gen40" class="x-window-header x-unselectable">
							<?php break;}?>
					<span class="x-window-header-text"></span>
				</div>
			</div>

		</div>
	</div>
	<div id="ext-gen41" class="x-window-bwrap">
	<div class="x-window-ml">
		<div class="x-window-mr">
			<div id="ext-gen45" class="x-window-mc" style="margin-left:3px !important; margin-right:3px !important;">
				<span style="color:red"></span>
				<?php switch ($browser){case 'MF':?>
				
				<div style="width: 480px; height: 265px;" id="ext-gen42" class="x-window-body">
					<div class=" reception-LoginWindow-softwareLabel" id="ext-comp-1015" style="margin-top:-2px;background:<?php echo $backgroundHeader; ?>;float:left;"><img src="css/vtmlogo2.gif" /> </div>
					<div class=" reception-LoginWindow-softwareLabel" id="ext-comp-1015" style="margin-top:0px;background:<?php echo $backgroundHeader; ?>;padding-bottom:5px;float:left;width: 335px;text-align:right !important;"><img style="vertical-align:middle;padding-top:5px;" src="css/easycom2.png" /> </div>
					
				<?php break;case 'IE':?>
				<div style="width: 480px; height: 285px;" id="ext-gen42" class="x-window-body">
				<div  style="width:480;padding-right:20px;background:<?php echo $backgroundHeader; ?>;">
				<div class=" reception-LoginWindow-softwareLabel" id="ext-comp-1015" style="margin-top:-2px;background:<?php echo $backgroundHeader; ?>;float:left;"><img src="css/vtmlogo2.gif" /> </div>
				<div class=" reception-LoginWindow-softwareLabel" id="ext-comp-1015" style="margin-top:0px;background:<?php echo $backgroundHeader; ?>;padding-bottom:10px;float:left;width: 100px;text-align:right !important;"></div>
				<img style="vertical-align:middle;float:left;margin-top:10px;margin-left:125px;" src="css/easycom2.png" />
				</div>
				<?php break;case 'AS':?>
				<div style="width: 480px; height: 265px;" id="ext-gen42" class="x-window-body">
				<div class=" reception-LoginWindow-softwareLabel" id="ext-comp-1015" style="margin-top:-2px;background:<?php echo $backgroundHeader; ?>;float:left;"><img src="css/vtmlogo2.gif" /> </div>
				<div class=" reception-LoginWindow-softwareLabel" id="ext-comp-1015" style="margin-top:0px;background:<?php echo $backgroundHeader; ?>;padding-bottom:5px;float:left;width: 335px;text-align:right !important;"><img style="vertical-align:middle;padding-top:5px;" src="css/easycom2.png" /> </div>
					
				<?php break;case 'GC':?>
				<div style="width: 480px; height: 265px;" id="ext-gen42" class="x-window-body">
				<div class=" reception-LoginWindow-softwareLabel" id="ext-comp-1015" style="margin-top:-2px;background:<?php echo $backgroundHeader; ?>;float:left;"><img src="css/vtmlogo2.gif" /> </div>
				<div class=" reception-LoginWindow-softwareLabel" id="ext-comp-1015" style="margin-top:0px;background:<?php echo $backgroundHeader; ?>;padding-bottom:5px;float:left;width: 335px;text-align:right !important;"><img style="vertical-align:middle;padding-top:5px;" src="css/easycom2.png" /> </div>
					
				<?php break;case 'Opera':?>
				<div style="width: 480px; height: 265px;" id="ext-gen42" class="x-window-body">
				<div class=" reception-LoginWindow-softwareLabel" id="ext-comp-1015" style="margin-top:-2px;background:<?php echo $backgroundHeader; ?>;float:left;"><img src="css/vtmlogo2.gif" /> </div>
				<div class=" reception-LoginWindow-softwareLabel" id="ext-comp-1015" style="margin-top:0px;background:<?php echo $backgroundHeader; ?>;padding-bottom:5px;float:left;width: 335px;text-align:right !important;"><img style="vertical-align:middle;padding-top:5px;" src="css/easycom2.png" /> </div>
					
				<?php break;}?>
					
					<div class=" reception-LoginWindow-editionLabel" id="ext-comp-1016">&nbsp</div>
					
					<div class=" formIntro" id="ext-comp-1013" style="padding-top:10px;">
						<div class="util-FormIntro-container">
							<div id="ext-gen50" class="util-FormIntro-label">Log Out</div>							
							<div class="util-FormIntro-outersep">							
								<div class="util-FormIntro-sepx">&nbsp;</div>								
							</div>							
						</div>						
					</div>		
					<div class=" x-panel x-small-editor reception-LoginWindow-formPanel x-panel-noborder x-form-label-right" id="ext-comp-1014" style="float:right;margin-top:-10px;width:150px !important;padding-bottom:10px;">
							<img src="css/easycomLogo2.png" />
							</div>			
					<div class=" x-panel x-small-editor reception-LoginWindow-formPanel x-panel-noborder x-form-label-right" id="ext-comp-1014">
						<div id="ext-gen52" class="x-panel-bwrap">
							<div id="ext-gen56" class="x-form-item " tabindex="-1">		
								<div class="x-form-item" style="float:left;">
									<td colspan="3" valign="top" >
                                		<table border="0" cellpadding="0" cellspacing="0" width="100%">
											<tr>
												<td align="center" class="loginText">
													<br />
													<?php echo _('Thank you for using the best 3 in one Human Resource/Timesheet/Payroll'); ?>
													<br /><br /><br />
													<?php echo $_SESSION['CompanyRecord']['coyname'];?>
													<br />
													<a href=" <?php echo $urlAfterLogout != "" ? $urlAfterLogout : $rootpath."/index.php";?>"><b><?php echo _('Click here to Login Again'); ?></b></a>
													<br /><br />
												</td>
											</tr>
                                		</table>
                            		</td>
								</div>	
								<div class="x-form-item" id="x-form-el-ext-comp-1011" style="float:left;">			
																						
								</div>
								<div class="x-form-clear-left"></div>
							</div>
							<div id="ext-gen56" class="x-form-item " tabindex="-1">
								<div class="x-form-item" style="float:left;">
								</div>
							
							</div>							
						
						</div>
						<div class="util-FormIntro-outersep">
								<div class="util-FormIntro-sepx">&nbsp;</div>
							</div>						
						<td align = "right" class="x-btn-mc">										
								<div id="ext-gen51" class="util-FormIntro-description"></div>
					</div>		
						
					<div class=" reception-LoginWindow-editionLabel" id="ext-comp-1016">&nbsp</div>
					<?php switch ($browser){case 'MF':?>		
					<div style="color: #2D5094; font-size: 11px; padding: 5px 10px 0px 0px;text-align:right;margin-top:-5px;" id="ext-comp-1016">easyCom Web Application Version 3.0</div>																					
					<?php break;case 'IE':?>
					<div style="color: #2D5094; font-size: 11px; padding: 5px 10px 3px 5px;text-align:right;padding-top:-10px;margin-top:-6px;" id="ext-comp-1016">easyCom Web Application Version 3.0</div>
					<?php break;case 'AS':?>
					<div style="color: #2D5094; font-size: 11px; padding: 5px 10px 0px 0px;text-align:right;margin-top:-5px;" id="ext-comp-1016">easyCom Web Application Version 3.0</div>
					<?php break;case 'GC':?>
					<div style="color: #2D5094; font-size: 11px; padding: 5px 10px 0px 0px;text-align:right;margin-top:-5px;" id="ext-comp-1016">easyCom Web Application Version 3.0</div>
					<?php break;case 'Opera':?>
					<div style="color: #2D5094; font-size: 11px; padding: 10px 10px 0px 0px;text-align:right;margin-top:0px;" id="ext-comp-1016">easyCom Web Application Version 3.0</div>
					<?php break;}?>
					</div>					
					
					<div class=" reception-LoginWindow-softwareLabel" id="ext-comp-1015" style="padding: 2px;background:url(css/back2.png);">
									<marquee SCROLLDELAY=100; style="color:#FFFFFF;font-size:12px;">Managing company with easyCOM is easy!</marquee>
								</div>
					
				</div>
				
			</div>
			
		</div>
	</div>		
	<div id="ext-gen44" class="x-window-bl">
		<div class="x-window-br">
		
			<div class="x-window-bc">
			
			<?php switch ($browser){case 'MF':?>
							<div style="width: 466px;height: 3px;" id="ext-gen43" class="x-window-footer x-panel-btns">
							<?php break;case 'IE':?>
							<div style="width: 466px;height: 5px;margin-bottom:2px;" id="ext-gen43" class="x-window-footer x-panel-btns">
							<?php break;case 'AS':?>
							<div style="width: 466px;height: 3px;" id="ext-gen43" class="x-window-footer x-panel-btns">
							<?php break;case 'Opera':?>
							<div style="width: 466px;height: 3px;" id="ext-gen43" class="x-window-footer x-panel-btns">
							<?php break;case 'GC':?>
							<div style="width: 466px;height: 3px;" id="ext-gen43" class="x-window-footer x-panel-btns">
							<?php break;}?>
				
				
					<div style="width: auto;" id="ext-comp-1018" class="x-panel-fbar x-small-editor x-toolbar-layout-ct">
						<table class="x-toolbar-ct" cellspacing="0"><tbody>
							<tr>
								<td class="x-toolbar-left" align="left">
									<table cellspacing="0"><tbody><tr class="x-toolbar-left-row"></tr></tbody></table>
								</td>
								<td class="x-toolbar-right" align="right">
									<table class="x-toolbar-right-ct" cellspacing="0"><tbody><tr>

										<td>
											<table cellspacing="0">
											<tbody><tr class="x-toolbar-right-row">
												<td id="ext-gen60" class="x-toolbar-cell">
													<table style="width: 75px;" id="ext-comp-1010" class="x-btn" cellspacing="0">
														<tbody class="x-btn-small 
															x-btn-icon-small-left">
															
															
														<?php switch($browser){case 'MF':?>																		
																		<tr>
																			<td class="x-btn-tl"><i>&nbsp;</i></td>
																			<td class="x-btn-tc"></td>
																			<td class="x-btn-tr"><i>&nbsp;</i></td>
																		</tr>
																		<tr>
																			<td class="x-btn-ml"><i>&nbsp;</i></td>
																			<td class="x-btn-mr"><i>&nbsp;</i></td>
																		</tr>
																		<tr>
																			<td class="x-btn-bl"><i>&nbsp;</i></td>
																			<td class="x-btn-bc"></td>
																			<td class="x-btn-br"><i>&nbsp;</i></td>
																		</tr>
																		<?php break; case 'IE':?>
																		<tr>
																			
																		</tr>
																		<tr>
																			
																		</tr>
																		<tr>
																			
																		</tr>
																		<?php break; case 'GC':?>
																		<tr>
																		<td class="x-btn-tl"><i>&nbsp;</i></td>
																		<td class="x-btn-tc"></td>
																		<td class="x-btn-tr"><i>&nbsp;</i></td>
																		</tr>
																		<tr>
																		<td class="x-btn-ml"><i>&nbsp;</i></td>
																		<td class="x-btn-mr"><i>&nbsp;</i></td>
																		</tr>
																		<tr>
																		<td class="x-btn-bl"><i>&nbsp;</i></td>
																		<td class="x-btn-bc"></td>
																		<td class="x-btn-br"><i>&nbsp;</i></td>
																		</tr>
																		<?php break; case 'AS':?>
																		<tr>
																		<td class="x-btn-tl"><i>&nbsp;</i></td>
																		<td class="x-btn-tc"></td>
																		<td class="x-btn-tr"><i>&nbsp;</i></td>
																		</tr>
																		<tr>
																		<td class="x-btn-ml"><i>&nbsp;</i></td>
																		<td class="x-btn-mr"><i>&nbsp;</i></td>
																		</tr>
																		<tr>
																		<td class="x-btn-bl"><i>&nbsp;</i></td>
																		<td class="x-btn-bc"></td>
																		<td class="x-btn-br"><i>&nbsp;</i></td>
																		</tr>
																		<?php break; case 'Opera':?>
																		<tr>
																		<td class="x-btn-tl"><i>&nbsp;</i></td>
																		<td class="x-btn-tc"></td>
																		<td class="x-btn-tr"><i>&nbsp;</i></td>
																		</tr>
																		<tr>
																		<td class="x-btn-ml"><i>&nbsp;</i></td>
																		<td class="x-btn-mr"><i>&nbsp;</i></td>
																		</tr>
																		<tr>
																		<td class="x-btn-bl"><i>&nbsp;</i></td>
																		<td class="x-btn-bc"></td>
																		<td class="x-btn-br"><i>&nbsp;</i></td>
																		</tr>
																		<?php break; }?>
														
														</tbody>

													</table>
												</td>
												<td>
													<table cellspacing="0px"><tbody><tr class="x-toolbar-extras-row"></tr></tbody></table>
												</td>
											</tr></tbody>
											</table>
										</td></tr></tbody>
									</table>

									</td>
								</tr></tbody>
							</table>
					</div>
				</div>
			</div>
		</div>
	</div>
	</div>
</div>
</form>
						
</body>
</html>
<?php
	// Cleanup
	if(!session_id()){
		session_start();
	}
		
	$background = $_SESSION['Background'];
	$backgroundHeader = $_SESSION['BackgroundHeader'];
	$backgroundBorder = $_SESSION['BackgroundBorder'];
	$theme = $_SESSION['Theme'];
	
	session_unset();
	session_destroy();
	
	$_SESSION['Theme'] = $theme;
	$_SESSION['Background'] = $background;
	$_SESSION['BackgroundHeader'] = $backgroundHeader;
	$_SESSION['BackgroundBorder'] = $backgroundBorder;
?>
</body>
</html>

