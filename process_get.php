<?php
if (isset($_GET["name"]) && isset($_GET["age"])){
    $name = $_GET["name"];
    $age = $_GET["age"];

    echo "<h2> GET DATA RECIEVE</h2>";
    echo "<p>Name: $name</p>";
    echo "<p>Age: $age</p>";
    echo "<p> Notice how the date is visible in The URL</p>";

}else{
    echo "No GET DATA RECEIVED";
}
?>