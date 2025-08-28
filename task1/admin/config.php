<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "publications";

$connection = new mysqli($servername, $username, $password, $database);

// $table_sql = "CREATE TABLE lessons (
//     id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
//     lesname VARCHAR(255) NOT NULL,
//     cost INT(11) NOT NULL,
//     lescount INT(11) NOT NULL,
//     lesson_type_id INT(11) NOT NULL
// )";

// mysqli_query($connection, $table_sql);

session_start();

if (!isset($_SESSION['Users_List'])) {
    $_SESSION['Users_List'] = [];
}

if (isset($_POST['addUser'])) {
    $newUser = [
        'username' => $_POST['username'],
        'password' => $_POST['password'],
        'discount' => $_POST['discount'],
    ];
    $_SESSION['Users_List'][] = $newUser;
}
