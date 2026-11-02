<?php
include_once('includes/session.inc');

$title = _('Các tham số tính lương');
include_once('includes/xheader.inc');
$fileName = 'ApplicationParameter.php';
showErrorPermission($_SESSION['IsSysAdmin'],$_SESSION['groupAction'],$fileName);

$authorization = getAuthorizationGroup($fileName);
$read_only = $authorization['ReadOnly'];
$approve = $authorization['Approval'];
?>
        <script type="text/javascript">
                var readOnly = <?php echo $read_only ? 'true' : 'false';?>;
                var approved = <?php echo $approve ? 'true' : 'false';?>;
        </script>
        <link href='css/ext-all.css' rel='stylesheet' type='text/css'>
        <script type="text/javascript" src="js/ext-base.js"></script>
        <script type="text/javascript" src="js/ext-all.js"></script>
        <script type="text/javascript" src="js/ApplicationParameter.js"></script>

        <div id="tabs1" style="margin: 0 auto; width:690px; text-align: left;">
                <div id="editor-config"></div>
        </div>

<?php include_once('includes/xfooter.inc'); ?>