<?php include ('inc_header.php')?>
<style>
    table {
        width: 600px;
        margin: 0 auto;          /* center the form table */
    }
    @media screen and (max-width: 700px) {
        table {
            width: 90%;
        }
    }
    table td {
        padding: 5px;
    }
    td.label { 
        width: 40%;
        text-align: right;      /* align labels to the right so inputs are nicely aligned */
        padding-right: 12px;
    }
    .input {
        border: 1px solid #cccccc;
        background-color: floralwhite;
        border-radius: 5px;
        padding: 10px;
        width: 100%;
    }
    input.tbl-putih {
        border: none;
        background-color: #3f72af;
        border-radius: 20px;
        margin-top: 20px;
        padding: 15px 20px 15px 20px;
        color: #FFFFFF;
        cursor: pointer;
        font-weight: bold;
    }
    input.tbl-putih:hover {
        background-color: black;
        text-decoration: none;
    }
    .error {
        padding: 20px;
        background-color: #d70f0fff;
        color:#f2dede ;
       margin-bottom: 15px;
    }
    .sukses {
        padding: 20px;
        background-color: #1418cfff;
        color:#f2dede ;
       margin-bottom: 15px;
    }
    .error ul { margin-left :10px; }
    .register-link {
        margin-top: 15px;
        text-align: center;
    }
    .register-link a {
        color: #3f72af;
        text-decoration: none;
        font-weight: bold;
    }
    .register-link a:hover {
        text-decoration: underline;
    }

    /* Added rules */
    h3 {
        text-align: center;     /* center the page title */
        margin-top: 18px;
        margin-bottom: 12px;
    }
    .form-container {
        max-width: 700px;
        margin: 0 auto 30px;
        padding: 0 12px;
        padding-left: 32px; /* changed: shift form a little more to the right */
        transform: translateX(-4cm); /* move the whole form ~4cm to the left */
    }
</style>

<h3>Login</h3>

<?php
$username = "";
$err = "";
$sukses = "";

if (isset($_POST['login'])){
    $username  = $_POST['username'];
    $password  = $_POST['password'];
    
    if ($username == "" or $password == ""){
        $err .= "<li>Please fill in all the data.</li>";
    }

    // cek username dan password di database
    if($username != ''){
        $sql1 = "select * from users where username = '$username' and password = md5('$password')";
        $q1 = mysqli_query($koneksi, $sql1);
        $n1 = mysqli_num_rows($q1);
        
        if($n1 > 0){
            // login berhasil
            $data = mysqli_fetch_assoc($q1);
            $_SESSION['user_id'] = $data['id'];
            $_SESSION['username'] = $data['username'];
            $_SESSION['fullname'] = $data['fullname'];
            $_SESSION['email'] = $data['email'];
            
            header('location:index.php');
        } else {
            $err .= "<li>Username or Password is incorrect.</li>";
        }
    }
}  
?>

<?php if($err) {echo "<div class='error'><ul>$err</ul></div>";}?> 
<?php if($sukses) {echo "<div class='sukses'>$sukses</div>";}?> 

<form method="POST" action="">
    <div class="form-container">
    <table>
        <tr>
            <td class="label">Username</td>
            <td>
                <input type="text" name="username" class="input" value="<?php echo htmlspecialchars($username)?>"/>
            </td>
        </tr>
        <tr>
            <td class="label">Password</td>
            <td>
                <input type="password" name="password" class="input"/>
            </td>
        </tr>
        <tr>
             <td></td>
             <td>
                <input type="submit" name="login" value="Login" class="tbl-putih"/>  
             </td>
        </tr>     
    </table>
    </div>
</form>

<div class="register-link">
    <p>Don't have an account? <a href="register.php">Register here</a></p>
</div>

<?php include ('inc_footer.php')?>