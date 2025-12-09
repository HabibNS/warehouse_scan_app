<?php
     
require 'database.php';

if (!empty($_POST)) {
    // keep track post values
    $id = $_POST['id'];
    $mc_type = $_POST['MC_Type'];
    $storage_location = $_POST['Storage_Location'];
    $wct_to = $_POST['WCT_To'];
    $pos = $_POST['Pos'];
    $scan_out_by = $_POST['Scan_Out_By'];
        
    // insert data
    $pdo = Database::connect();
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $sql = "INSERT INTO scanout_trolley_rfid (id, MC_Type, Storage_Location, WCT_To, Pos, Scan_Out_By) VALUES (?, ?, ?, ?, ?, ?)";
    $q = $pdo->prepare($sql);
    $q->execute(array($id, $mc_type, $storage_location, $wct_to, $pos, $scan_out_by));
    Database::disconnect();
    header("Location: read tag scan out.php");

}
?>
