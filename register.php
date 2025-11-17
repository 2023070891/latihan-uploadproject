<?php include ('inc_header.php')?>

<h3>Register</h3>
<?php
$fullname = "";
$username = "";
$age      = "";
$email    = "";
$err = "";
$sukses = "";

if (isset($_POST['simpan'])){
    $fullname               = $_POST['fullname'];
    $username               = $_POST['username'];
    $age                    = $_POST['age'];
    $email                  = $_POST['email'];
    $password               = $_POST['password'];
    $confirmation_password  = $_POST['confirmation_password'];
    
    if ($fullname == "" or $username == "" or $password == "" or $age == "" or $email == "" or $confirmation_password == ""){
        $err .= "<li>Please fill in the data.</li>";
    }

    //cek di bagian database, apakal username sudah dipakai
    if($username != ''){
        $sql1 = "select username from users where username = '$username'";
        $q1 = mysqli_query($koneksi, $sql1);
        $n1 = mysqli_num_rows($q1);
        if($n1 > 0){
            $err .= "<li>Username is used.</li>";
        }
    }

    // cek validasi password
    if($password != $confirmation_password){
        $err .= "<li>Password and Confirmation Password not matched</li>";
    }
    if(strlen($password) < 8){
        $err .= "<li>Password at least 8 characters.</li>";
    }   

    if(empty($err)){
        $status = md5(rand(0,1000));
        $sql1 = "insert into users(fullname, username, age, email, password, status) values ('$fullname', '$username', '$age', '$email', md5('$password'), '$status')";
        $q1 = mysqli_query($koneksi, $sql1);
        if($q1){
            $sukses = "Data saved successfully";
        }
    }
}  
?>
<?php if($err) {echo "<div class='error'><ul>$err</ul></div>";}?> 
<?php if($sukses) {echo "<div class='sukses'>$sukses</div>";}?> 
<form method="POST" action="">
    <table>
        <tr>
            <td class="label">Fullname</td>
            <td>
                <input type="text" name="fullname" class="input" value="<?php echo $fullname?>"/>
            </td>
        </tr>
        <tr>
            <td class="label">Username</td>
            <td>
                <input type="text" name="username" class="input" value="<?php echo $username?>"/>
            </td>
        </tr>
        <tr>
            <td class="label">Age</td>
            <td>
                <input type="number" name="age" class="input" value="<?php echo $age?>"/>
            </td>
        </tr>
        <tr>
            <td class="label">Email</td>
            <td>
                <input type="email" name="email" class="input" value="<?php echo $email?>"/>
            </td>
        </tr>
        <tr>
            <td class="label">Password</td>
            <td>
                <input type="password" name="password" class="input"/>
            </td>
        </tr>
        <tr>
            <td class="label">Confirm Password</td>
            <td>
                <input type="password" name="confirmation_password" class="input"/>
            </td>
        </tr>
        <tr>
             <td></td>
             <td>
                <input type="submit" name="simpan" value="Register" class="tbl-putih"/>  
             </td>
        </tr>     
    </table>
</form>

<style>
    .form-container {
        max-width: 700px;
        margin: 0 auto 30px;
        padding: 0 12px;
        transform: translateX(7cm); /* move the whole form ~7cm to the right */
    }
</style>

<?php include ('inc_footer.php')?>