<?php
if (isset($_POST["name"]) && isset($_POST["age"])){
    $name = $_POST["name"];
    $age = $_POST["age"];

echo "<h2> POST DATA RECIEVE</h2>";
echo "<p>Name: $name</p>";
echo "<p>Age: $age</p>";
echo "<p> Notice how the date is hidden in The request body</p>";

}else{
    echo "No POST DATA RECEIVED";
}
?>