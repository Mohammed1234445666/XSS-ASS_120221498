<?php
$username = htmlspecialchars($_GET["username"]);
$host = "localhost";
$username_db = "root";
$password = "";
$database_name = "web_security";

$conn = new mysqli($host,$username_db,$password,$database_name);

$sql_select = "SELECT * FROM comments";

$query_result = mysqli_query($connection, $sql_select); 

$data = mysqli_fetch_all($query_result);

foreach ($data as $comment_data) { 
    echo $comment_data['ID']; 
    $safe_comment = htmlspecialchars($comment_data['comment_text']);
    echo $safe_comment;
    echo "<br>"; 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home page</title>
</head>
<body>

<h1>Hello <?php echo $username; ?> in home page</h1>
    <form action="add_comment_logic.php" method="post"> 
    <textarea name="comment"></textarea>
    <input type="submit" name="add_comment" value="add_comment"> 
</form>

</body>
</html>