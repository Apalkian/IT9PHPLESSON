<?php
include "connection.php";

if(isset($_POST["upload"])){
    $filename =$_FILES["file"]["name"];
    $filetype =$_FILES["file"]["type"];
    $tempname =$_FILES["file"]["tmp_name"]; 

    //get file content
    $filedata = addslashes(file_get_contents($tempname));

    //insert file into database
    $sql = "INSERT INTO uploads (filename,filetype,filedata) VALUES ('$filename','$filetype','$filedata')";

    mysqli_query($conn, $sql);  

    echo "File uploaded successfully!";
}
?>
<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Upload PDF or Image</title>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card mt-5">
                    <div class="card-body">
                        <span class="badge text-bg-primary">Upload</span>
                            <h1 class="h4 mt-2"><strong>Upload PDF or Picture</strong></h1>

  
    <form method = "POST" enctype="multipart/form-data">
    <input class="form-control" type = "file" name = "file" required>
    <br><br>
    <button type = "submit" name = "upload" class="btn btn-primary">Upload</button>
    <button type="button" class="btn btn-secondary" onclick="window.location.href='view.php'">View Uploaded Files</button>
<script>
    containerbackground = document.querySelector(".card");
    containerbackground.style.background = "linear-gradient(to right, #571453, #930fa4)"; 
    containerbackground.querySelector(".h4").style.color = "white"; 
</script>
</form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>