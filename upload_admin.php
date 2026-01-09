93% of storage used … If you run out, you can't create, edit, and upload files. Get 100 GB of storage for ₱89.00 ₱0 for 1 month.
<?php
$mysqli = require __DIR__ . "/database.php";

if(isset($_POST["submit"])){
  $name = $_POST['name'];
  $totalFiles = count($_FILES['fileImg']['name']);
  $filesArray = array();

  for($i = 0; $i < $totalFiles; $i++){
    $imageName = $_FILES["fileImg"]["name"][$i];
    $tmpName = $_FILES["fileImg"]["tmp_name"][$i];

    $imageExtension = explode('.', $imageName);
    $imageExtension = strtolower(end($imageExtension));

    $newImageName = uniqid() . '.' . $imageExtension;

    move_uploaded_file($tmpName, 'uploads/' . $newImageName);
    $filesArray[] = $newImageName;
  }

  $filesArray = json_encode($filesArray);
  $query = "INSERT INTO rooms_tbl VALUES('', '$name', '$filesArray')";
  mysqli_query($conn, $query);
  echo
  "
  <script>
    alert('Successfully Added');
    document.location.href = 'admin_room.php';
  </script>
  ";
}
?>
<html>
  <head> </head>
  <body>
    <form action="" method="post" enctype="multipart/form-data">
      Name :
      <input type="text" name="name" required> <br>
      Image :
      <input type="file" name="fileImg[]" accept=".jpg, .jpeg, .png" required multiple> <br>
      <button type = "submit" name = "submit">Submit</button>
    </form>
    <br>
    <a href="index.php">Index</a>
  </body>
</html>