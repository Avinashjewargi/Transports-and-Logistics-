<?php
include './navbar.php';
include './connection.php';
?>

<!-- Search Form -->
<form action="./dri_rec.php" class="d-flex justify-content-center" method="get">
    <div class="input-group mb-3" style="width:500px">
        <input type="text" class="form-control" placeholder="Search by Driver ID or Name or License Number" name="search" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" required>
        <button class="btn btn-outline-secondary" type="submit">Search</button>
    </div>
</form>

<!-- Driver Form -->
<form action="./dri_rec.php" class="d-flex justify-content-center" method="post">
    <div class="card m-5" style="width:500px">
        <b class="card-header">Driver</b>
        <div class="card-body">
            <div class="cls">
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Driver ID </label>
                    <input type="number" class="form-control" id="exampleInputEmail1" name="dri" required>
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail2" class="form-label">Driver Name</label>
                    <input type="text" class="form-control" id="exampleInputEmail2" name="dname" required>
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail3" class="form-label">License Number</label>
                    <input type="text" class="form-control" id="exampleInputEmail3" name="licno" required>
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail4" class="form-label">Contact Info </label>
                    <input type="text" class="form-control" id="exampleInputEmail4" name="contact" required>
                </div>
                <div class="button">
                    <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                </div>
            </div>
        </div>
    </div>
</form>

<?php
if (isset($_POST['submit'])) {
    $dri = $_POST['dri'];
    $sql3 = "SELECT * FROM driver WHERE driver_id='$dri'";
    $result3 = mysqli_query($con, $sql3);

    if (mysqli_num_rows($result3) > 0) {
        echo "<script>alert('Driver ID already exists');</script>";
    } else {
        $sql2 = "INSERT INTO driver (driver_id, Dname, Lincense_number, contactInfo) VALUES($dri, '$_POST[dname]', '$_POST[licno]', '$_POST[contact]');";
        $result2 = mysqli_query($con, $sql2);
        if ($result2) {
            echo "<script>alert('Driver added');</script>";
        } else {
            echo "<script>alert('Failed to add driver');</script>";
        }
    }
}

if (isset($_GET['removedri'])) {
    $deletesql = "DELETE FROM driver WHERE driver_id=$_GET[removedri]";
    $deleteres = mysqli_query($con, $deletesql);
    if ($deleteres) {
        echo "<script>alert('Driver removed');</script>";
    } else {
        echo "<script>alert('Failed to remove driver');</script>";
    }
}

$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($con, $_GET['search']);
    $sql = "SELECT * FROM driver WHERE driver_id LIKE '%$search%' OR Dname LIKE '%$search%' OR Lincense_number LIKE '%$search%'";
} else {
    $sql = 'SELECT * FROM driver';
}
$result = mysqli_query($con, $sql);
?>

<div class="container">
    <table class="table">
        <thead>
            <tr>
                <th>Driver ID</th>
                <th>Driver Name</th>
                <th>License Number</th>
                <th>Contact</th>
                <th>Operation</th>
            </tr>
        </thead>
        <tbody>
            <?php
            while ($row = mysqli_fetch_assoc($result)) {
                ?>
                <tr>
                    <td><?php echo $row['driver_id']; ?></td>
                    <td><?php echo $row['Dname']; ?></td>
                    <td><?php echo $row['Lincense_number']; ?></td>
                    <td><?php echo $row['contactInfo']; ?></td>
                    <td>
                        <a href="javascript:void(0);" class="btn btn-warning editBtn" data-id="<?php echo $row['driver_id']; ?>" data-dname="<?php echo $row['Dname']; ?>" data-licno="<?php echo $row['Lincense_number']; ?>" data-contact="<?php echo $row['contactInfo']; ?>">EDIT</a>
                        <a href="./dri_rec.php?removedri=<?php echo $row['driver_id']; ?>" class="btn btn-danger">DELETE</a>
                    </td>
                </tr>
                <?php
            }
            if (mysqli_num_rows($result) <= 0) {
                ?>
                <tr>
                    <td colspan="5" class="text-center">No Data</td>
                </tr>
                <?php
            }
            ?>
        </tbody>
    </table>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="./dri_rec.php" method="post">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Driver</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="edit_dri" id="edit_dri">
                    <div class="mb-3">
                        <label for="edit_dname" class="form-label">Driver Name</label>
                        <input type="text" class="form-control" id="edit_dname" name="edit_dname" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_licno" class="form-label">License Number</label>
                        <input type="text" class="form-control" id="edit_licno" name="edit_licno" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_contact" class="form-label">Contact Info</label>
                        <input type="text" class="form-control" id="edit_contact" name="edit_contact" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" name="update">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
if (isset($_POST['update'])) {
    $edit_dri = $_POST['edit_dri'];
    $edit_dname = $_POST['edit_dname'];
    $edit_licno = $_POST['edit_licno'];
    $edit_contact = $_POST['edit_contact'];

    $update_sql = "UPDATE driver SET Dname='$edit_dname', Lincense_number='$edit_licno', contactInfo='$edit_contact' WHERE driver_id='$edit_dri'";
    $update_result = mysqli_query($con, $update_sql);

    if ($update_result) {
        echo "<script>alert('Driver updated successfully');</script>";
    } else {
        echo "<script>alert('Failed to update driver');</script>";
    }
}
?>

<script>
document.addEventListener('DOMContentLoaded', (event) => {
    document.querySelectorAll('.editBtn').forEach(button => {
        button.addEventListener('click', function() {
            const dri = this.getAttribute('data-id');
            const dname = this.getAttribute('data-dname');
            const licno = this.getAttribute('data-licno');
            const contact = this.getAttribute('data-contact');

            document.getElementById('edit_dri').value = dri;
            document.getElementById('edit_dname').value = dname;
            document.getElementById('edit_licno').value = licno;
            document.getElementById('edit_contact').value = contact;

            new bootstrap.Modal(document.getElementById('editModal')).show();
        });
    });
});
</script>
