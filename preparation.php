<?php
	$Write="<?php $" . "UIDresult=''; " . "echo $" . "UIDresult;" . " ?>";
	file_put_contents('UIDContainer.php',$Write);
?>

<!DOCTYPE html>
<html lang="en">
<html>
	<head>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta charset="utf-8">
		<link href="css/bootstrap.min.css" rel="stylesheet">
		<script src="js/bootstrap.min.js"></script>
		<script src="jquery.min.js"></script>
		<script>
			$(document).ready(function(){
				 $("#getUID").load("UIDContainer.php");
				setInterval(function() {
					$("#getUID").load("UIDContainer.php");
				}, 500);
			});
		</script>
		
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
		
		<title>Preparation : Warehouse Scan Out System</title>
	</head>
	
	<body>

		<h2 align="center">Warehouse Scan Out System</h2>
		<ul class="topnav">
			<li><a href="index.php">Home</a></li>
			<li><a href="scan out.php">Scan Out</a></li>
			<li><a class="active" href="preparation.php">Preparation</a></li>
			<li><a href="read tag.php">Read Tag ID</a></li>
		</ul>

		<div class="container">
			<br>
			<div class="center" style="margin: 0 auto; width:495px; border-style: solid; border-color: #f2f2f2;">
				<div class="row">
					<h3 align="center">Preparation Form</h3>
				</div>
				<br>
				<form class="form-horizontal" action="insertDB.php" method="post" >
					<div class="control-group">
						<label class="control-label">ID</label>
						<div class="controls">
							<textarea name="id" id="getUID" placeholder="Please Scan your Card / Key Chain to display ID" rows="1" cols="1" required></textarea>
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
							<input name="Pos" type="text"  placeholder="" required>
						</div>
					</div>

					<div class="control-group">
						<label class="control-label">Scan Out By</label>
						<div class="controls">
							<input name="Scan_Out_By" type="text"  placeholder="" required>
						</div>
					</div>
					
					<div class="form-actions">
						<button type="submit" class="btn btn-success">Save</button>
                    </div>
				</form>
				
			</div>               
		</div> <!-- /container -->	
	</body>
</html>