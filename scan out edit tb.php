<?php
    require 'database.php';
    $id = null;
    if ( !empty($_GET['id'])) {
        $id = $_REQUEST['id'];
    }
     
    $pdo = Database::connect();
	$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	$sql = "SELECT * FROM table_rfid_scanout where id = ?";
	$q = $pdo->prepare($sql);
	$q->execute(array($id));
	$data = $q->fetch(PDO::FETCH_ASSOC);
	Database::disconnect();
?>

<!DOCTYPE html>
<html lang="en">
<html>
	<head>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta charset="utf-8">
		<link href="css/bootstrap.min.css" rel="stylesheet">
		<script src="js/bootstrap.min.js"></script>
		
		<style>
		html {
			font-family: Arial;
			display: inline-block;
			margin: 0px auto;
		}
		
		textarea {
			resize: none;
		}

		ul.topnav {
			list-style-type: none;
			margin: auto;
			padding: 0;
			overflow: hidden;
			background-color: #4CAF50;
			width: 70%;
		}

		ul.topnav li {float: left;}

		ul.topnav li a {
			display: block;
			color: white;
			text-align: center;
			padding: 14px 16px;
			text-decoration: none;
		}

		ul.topnav li a:hover:not(.active) {background-color: #3e8e41;}

		ul.topnav li a.active {background-color: #333;}

		ul.topnav li.right {float: right;}

		@media screen and (max-width: 600px) {
			ul.topnav li.right, 
			ul.topnav li {float: none;}
		}
		</style>
		
		<title>Edit : Warehouse Scan Out System</title>
		
	</head>
	
	<body>

		<h2 align="center">Warehouse Scan Out System</h2>
		
		<div class="container">
     
			<div class="center" style="margin: 0 auto; width:495px; border-style: solid; border-color: #f2f2f2;">
				<div class="row">
					<h3 align="center">Edit Scan Out</h3>
					<p id="defaultType" hidden><?php echo $data['MC_Type'];?></p>
				</div>
		 
				<form class="form-horizontal" action="scan out edit tb.php?id=<?php echo $id?>" method="post">
					<div class="control-group">
						<label class="control-label">ID</label>
						<div class="controls">
							<input name="id" type="text"  placeholder="" value="<?php echo $data['id'];?>" readonly>
						</div>
					</div>
					
					<div class="control-group">
						<label class="control-label">MC/Type</label>
						<div class="controls">
							<select name="MC_Type">
								<option value="K0WL">K0WL (PCX)</option>
								<option value="K0WN">K0WN (ADV)</option>
								<option value="K1ZN">K1ZN (BEAT)</option>
							</select>
						</div>
					</div>
					
					<div class="control-group">
						<label class="control-label">Storage Location</label>
						<div class="controls">
							<select name="Storage_Location">
								<option value="P1P2">P1P2 (Regular)</option>
								<option value="P1E2">P1E2 (Ekspor)</option>
							</select>
						</div>
					</div>
					
					<div class="control-group">
						<label class="control-label">WCT To</label>
						<div class="controls">
							<select name="WCT_To">
								<option value="Assy Engine I">Assy Engine I</option>
								<option value="Assy Engine II">Assy Engine II</option>
								<option value="Painting Plastic">Painting Plastic</option>
								<option value="Plastic Injection">Plastic Injection</option>
								<option value="Assy Unit I">Assy Unit I</option>
								<option value="Assy Unit II">Assy Unit II</option>
								<option value="Gen Sub Assy I">Gen Sub Assy I</option>
								<option value="Gen Sub Assy II">Gen Sub Assy II</option>
								<option value="Welding I">Welding I</option>
								<option value="Welding II">Welding II</option>
								<option value="Welding Press">Welding Press</option>
								<option value="Painting Steel">Painting Steel</option>
							</select>
						</div>
					</div>
					
					<div class="control-group">
						<label class="control-label">Pos</label>
						<div class="controls">
							<input name="Pos" type="text"  placeholder="" value="<?php echo $data['Pos'];?>" required>
						</div>
					</div>

					<div class="control-group">
						<label class="control-label">Scan Out By</label>
						<div class="controls">
							<input name="Scan Out By" type="text"  placeholder="" value="<?php echo $data['Scan_Out_By'];?>" required>
						</div>
					</div>
					
					<div class="form-actions">
						<button type="submit" class="btn btn-success">Update</button>
						<a class="btn" href="scan out.php">Back</a>
					</div>
				</form>
			</div>               
		</div> <!-- /container -->	
		
		<script>
			var g = document.getElementById("defaultType").innerHTML;
			if(g=="K1ZN") {
				document.getElementById("mySelect").selectedIndex = "0";
			} else {
				document.getElementById("mySelect").selectedIndex = "1";
			}
		</script>
	</body>
</html>