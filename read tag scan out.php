<?php
    require 'database.php';
    $id = null;
    if (!empty($_GET['id'])) {
        $id = $_REQUEST['id'];
    }
     
    $pdo = Database::connect();
	$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	$sql = "SELECT * FROM table_rfid_scanout where id = ?";
	$q = $pdo->prepare($sql);
	$q->execute(array($id));
	$data = $q->fetch(PDO::FETCH_ASSOC);
	Database::disconnect();
	
	$msg = null;
	if (!$data || !$data['Scan_Out_By']) {
		$msg = "The ID of your Card / KeyChain is not registered !!!";
		$data = array(
			'id' => $id,
			'MC_Type' => "--------",
			'Storage_Location' => "--------",
			'WCT_To' => "--------",
			'Pos' => "--------",
			'Scan_Out_By' => "--------"
		);
	} else {
		$msg = null;
	}
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
   	<link   href="css/bootstrap.min.css" rel="stylesheet">
   	<script src="js/bootstrap.min.js"></script>
	<style>
		td.lf {
			padding-left: 15px;
			padding-top: 12px;
			padding-bottom: 12px;
		}
	</style>
</head>
 
<body>	
	<div>
		<form class="form-horizontal" action="insertDB.php" method="post">
			<table  width="452" border="1" bordercolor="#10a0c5" align="center"  cellpadding="0" cellspacing="1"  bgcolor="#000" style="padding: 2px">
				<tr>
					<td  height="40" align="center"  bgcolor="#10a0c5"><font  color="#FFFFFF">
					<b>Scan Out</b></font></td>
				</tr>
				<tr>
					<td bgcolor="#f9f9f9">
						<table width="452"  border="0" align="center" cellpadding="5"  cellspacing="0">
							<tr>
								<td width="113" align="left" class="lf">ID</td>
								<td style="font-weight:bold">:</td>
								<td align="left" name="id"><?php echo isset($data['id']) ? $data['id'] : ''; ?></td>
							</tr>
							<tr bgcolor="#f2f2f2">
								<td align="left" class="lf">MC/Type</td>
								<td style="font-weight:bold">:</td>
								<td align="left" name="MC_Type"><?php echo isset($data['MC_Type']) ? $data['MC_Type'] : ''; ?></td>
							</tr>
							<tr>
								<td align="left" class="lf">Storage Location</td>
								<td style="font-weight:bold">:</td>
								<td align="left" name="Storage_Location"><?php echo isset($data['Storage_Location']) ? $data['Storage_Location'] : ''; ?></td>
							</tr>
							<tr bgcolor="#f2f2f2">
								<td align="left" class="lf">WCT To</td>
								<td style="font-weight:bold">:</td>
								<td align="left" name="WCT_To"><?php echo isset($data['WCT_To']) ? $data['WCT_To'] : ''; ?></td>
							</tr>
							<tr>
								<td align="left" class="lf">Pos</td>
								<td style="font-weight:bold">:</td>
								<td align="left" name="Pos"><?php echo isset($data['Pos']) ? $data['Pos'] : ''; ?></td>
							</tr>
							<tr bgcolor="#f2f2f2">
								<td align="left" class="lf">Scan Out By</td>
								<td style="font-weight:bold">:</td>
								<td align="left" name="Scan_Out_By"><?php echo isset($data['Scan_Out_By']) ? $data['Scan_Out_By'] : ''; ?></td>
							</tr>
						</table>
					</td>
				</tr>
			</table>
		</form>
	</div>
	<p style="color:red;"><?php echo $msg;?></p>
</body>
</html>
