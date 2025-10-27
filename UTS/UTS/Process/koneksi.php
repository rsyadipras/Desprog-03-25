<?php 
// SQL server configuration 
$serverName = "VIRA-ALFITA-YUN\SQLEXPRESS"; 
$dbUsername = ""; 
$dbPassword = ""; 
$dbName     = "beasiswa"; 
 
// Create database connection 
try {   
    // php data object untuk menyambungkan php dengan database
    $conn = new PDO( "sqlsrv:Server=$serverName;Database=$dbName;", $dbUsername, $dbPassword);
    
    // Mengatur mode error handling
    $conn->setAttribute( PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION );  
    
} catch( PDOException $e ) {   
    // Menampilkan pesan error jika terjadi kesalahan
    die( "Error connecting to SQL Server: ".$e->getMessage() );    
} 
?>
