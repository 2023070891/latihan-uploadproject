<?php include_once("../inc_header.php"); ?>
<?php
$success = "";
$katakunci = (isset($_GET['katakunci'])) ? trim($_GET['katakunci']) : "";
$op = isset($_GET['op']) ? $_GET['op'] : "";

if ($op == 'delete') {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id > 0) {
        $sql1 = "DELETE FROM data WHERE id = '$id'";
        $q1 = mysqli_query($koneksi, $sql1);
        if ($q1) {
            $success = "Data deleted successfully";
        } else {
            $success = "Failed to delete data: " . mysqli_error($koneksi);
        }
    }
}
?>
<h1>Data Website</h1>
<p>
    <a href="halaman_input.php">
        <input type="button" class="btn btn-primary" value="Input Data" />
    </a>
</p>

<?php if ($success) { ?>
    <div class="alert alert-primary" role="alert">
        <?php echo $success; ?>
    </div>
<?php } ?>

<form class="row g-3" method="get">
    <div class="col-auto">
        <input type="text" class="form-control" placeholder="Enter Data" name="katakunci" value="<?php echo htmlspecialchars($katakunci) ?>"/>
    </div>
    <div class="col-auto">
        <input type="submit" name="search" value="Search" class="btn btn-secondary" />
    </div>
</form>

<table class="table table-striped">
    <thead>
        <tr>
            <th class="col-1">#</th>
            <th>Nik</th>
            <th>Name</th>
            <th>Gender</th>
            <th>Birth</th>
            <th>Location</th>
            <th class="col-2">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sqltambahan = "";
        $per_halaman = 2;

        if ($katakunci !== "") {
            $safe = mysqli_real_escape_string($koneksi, $katakunci);
            $array_katakunci = preg_split('/\s+/', $safe);
            $sqlcari = [];
            for ($x = 0; $x < count($array_katakunci); $x++) {
                $k = $array_katakunci[$x];
                $sqlcari[] = "(nik LIKE '%$k%' OR name LIKE '%$k%' OR gender LIKE '%$k%' OR birth LIKE '%$k%' OR location LIKE '%$k%')";
            }
            if (count($sqlcari) > 0) {
                $sqltambahan = " WHERE " . implode(" OR ", $sqlcari);
            }
        }

        $sql1 = "SELECT * FROM data $sqltambahan";
        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        $mulai = ($page > 1) ? ($page * $per_halaman) - $per_halaman : 0;

        $q1 = mysqli_query($koneksi, $sql1);
        $total = mysqli_num_rows($q1);
        $pages = ($total > 0) ? ceil($total / $per_halaman) : 1;
        $nomor = $mulai + 1;

        $sql1 = $sql1 . " ORDER BY id DESC LIMIT $mulai, $per_halaman";
        $q1 = mysqli_query($koneksi, $sql1);

        while ($r1 = mysqli_fetch_array($q1)) {
            ?>
            <tr>
                <td><?php echo $nomor++; ?></td>
                <td><?php echo htmlspecialchars($r1['nik']); ?></td>
                <td><?php echo htmlspecialchars($r1['name']); ?></td>
                <td><?php echo htmlspecialchars($r1['gender']); ?></td>
                <td><?php echo htmlspecialchars($r1['birth']); ?></td>
                <td><?php echo htmlspecialchars($r1['location']); ?></td>
                <td>
                    <a href="halaman_input.php?id=<?php echo $r1['id']; ?>">
                        <span class="badge bg-warning text-dark">Update</span>
                    </a>
                    &nbsp;
                    <a href="data.php?op=delete&id=<?php echo $r1['id']; ?>"
                       onclick="return confirm('Are you sure to delete this data?')">
                        <span class="badge bg-danger">Delete</span>
                    </a>
                </td>
            </tr>
            <?php
        }
        ?>
    </tbody>
</table>

<nav aria-label="page navigation example">
    <ul class="pagination">
        <?php
        $cari = isset($_GET['cari']) ? $_GET['cari'] : "";
        for ($i = 1; $i <= $pages; $i++) {
            $link = "data.php?katakunci=" . urlencode($katakunci) . "&cari=" . urlencode($cari) . "&page=" . $i;
            echo "<li class=\"page-item\"><a class=\"page-link\" href=\"$link\">$i</a></li>";
        }
        ?>
    </ul>
</nav>

<?php include_once("../inc_footer.php"); ?>