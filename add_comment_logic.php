<?php
$host = "localhost";
$username = "root";
$password = "";
$database_name = "web_security";

$conn = new mysqli($host,$username,$password,$database_name);

if (isset($_POST['add_comment'])) { 
    $comment = $_POST['comment']; 
    
    $insert_sql = "INSERT INTO comments (comment_text) VALUES ('$comment')"; 
    
    mysqli_query($connection, $insert_sql); 
    
    echo 'insertion done'; 
}
?>

?>