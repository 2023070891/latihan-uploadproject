<?php include("inc_header.php") ?>

<?php
$nik       = "";
$name      = "";
$gender    = "";
$birth     = "";
$location  = "";
$error     = "";
$success   = "";

$id = isset($_GET['id']) ? $_GET['id'] : "";

if ($id != "") {
    $sql1 = "SELECT * FROM data WHERE id='$id'";
    $q1 = mysqli_query($koneksi, $sql1);

    if (mysqli_num_rows($q1) > 0) {
        $r1 = mysqli_fetch_array($q1);
        $nik       = $r1['nik'];
        $name      = $r1['name'];
        $gender    = $r1['gender'];
        $birth     = $r1['birth'];
        $location  = $r1['location'];
    } else {
        $error = "Data tidak ditemukan!";
        $id = "";
    }
}

if (isset($_POST["save"])) {
    $nik       = $_POST['nik'];
    $name      = $_POST['name'];
    $gender    = $_POST['gender'];
    $birth     = $_POST['birth'];
    $location  = $_POST['location'];

    if ($nik == '' || $name == '' || $gender == '' || $birth == '' || $location == '') {
        $error .= "Please fill in all data.";
    }

    if (empty($error)) {
        // query insert / update
        if ($id != "") {
            $sql1 = "UPDATE data SET 
                        nik='$nik',
                        name='$name',
                        gender='$gender',
                        birth='$birth',
                        location='$location'
                     WHERE id='$id'";
        } else {
            $sql1 = "INSERT INTO data(nik, name, gender, birth, location) 
                     VALUES ('$nik', '$name', '$gender', '$birth', '$location')";
        }

        $q1 = mysqli_query($koneksi, $sql1);

        if ($q1) {
            $success = "Data saved successfully";
        } else {
            $error .= "Data failed to save";
        }
    }
}
?>

<div class="container mt-4 mb-5">
    <h1 class="mb-3">Input Data Website</h1>

    <a href="data.php" class="btn btn-link mb-3">&lt;&lt; Return</a>

    <?php if ($error) { ?>
        <div class="alert alert-danger" role="alert">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php } ?>

    <?php if ($success) { ?>
        <div class="alert alert-success" role="alert">
            <?= htmlspecialchars($success) ?>
        </div>
    <?php } ?>

    <form action="" method="post">
        <div class="mb-3 row">
            <label for="nik" class="col-sm-2 col-form-label">Nik</label>
            <div class="col-sm-10">
                <input type="number" class="form-control" id="nik" value="<?= htmlspecialchars($nik) ?>" name="nik" />
            </div>
        </div>

        <div class="mb-3 row">
            <label for="name" class="col-sm-2 col-form-label">Name</label>
            <div class="col-sm-10">
                <input type="text" class="form-control" id="name" value="<?= htmlspecialchars($name) ?>" name="name" />
            </div>
        </div>

        <div class="mb-3 row">
            <label for="gender" class="col-sm-2 col-form-label">Gender</label>
            <div class="col-sm-10">
                <input type="text" class="form-control" id="gender" value="<?= htmlspecialchars($gender) ?>" name="gender" />
            </div>
        </div>

        <div class="mb-3 row">
            <label for="birth" class="col-sm-2 col-form-label">Birth</label>
            <div class="col-sm-10">
                <input type="date" class="form-control" id="birth" value="<?= htmlspecialchars($birth) ?>" name="birth" />
            </div>
        </div>

        <div class="mb-3 row">
            <label for="location" class="col-sm-2 col-form-label">Location</label>
            <div class="col-sm-10">
                <input type="text" class="form-control" id="location" value="<?= htmlspecialchars($location) ?>" name="location" />
            </div>
        </div>

        <div class="mb-3 row">
            <div class="col-sm-2"></div>
            <div class="col-sm-10">
                <input type="submit" name="save" value="Save Data" class="btn btn-primary" />
            </div>
        </div>
    </form>
</div>

<?php include("inc_footer.php") ?>