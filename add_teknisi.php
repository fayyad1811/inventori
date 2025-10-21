<html>
<head>
    <title>Add Teknisi</title>
</head>

<body>
    <a href="index_teknisi.php">Go to Home</a>
    <br/><br/>
<p>Belajar Pemrograman Web</p>
    <form action="add_teknisi.php" method="post" name="form1">
        <table width="25%" border="0">
            <tr> 
                <td>Nama Teknisi</td>
                <td><input type="text" name="nama"></td>
            </tr>
            <tr> 
                <td>Alamat</td>
                <td><input type="text" name="alamat"></td>
            </tr>
            <tr> 
                <td>No HP</td>
                <td><input type="text" name="no_hp"></td>
            </tr>
             <tr> 
                <td>Gender</td>
                <td><input type="text" name="gender"></td>
            </tr>
            <tr> 
                <td></td>
                <td><input type="submit" name="Submit" value="Add_teknisi"></td>
            </tr>
        </table>
    </form>

    <?php

    // Check If form submitted, insert form data into users table.
    if(isset($_POST['Submit'])) {
        $nama= $_POST['nama'];
        $alamat = $_POST['alamat'];
        $no_hp= $_POST['no_hp'];
        $gender = $_POST['gender'];

        // include database connection file
        include_once("config.php");

        // Insert user data into table
        $result = mysqli_query($mysqli, "INSERT INTO teknisi(nama,alamat,no_hp,gender) VALUES('$nama','$alamat','$no_hp','$gender')");

        // Show message when user added
        echo "User added successfully. <a href='index_teknisi.php'>View Teknisi</a>";
    }
    ?>
</body>
</html>