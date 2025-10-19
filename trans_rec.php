<?php
include './navbar.php';
include './connection.php';
?>

<!-- Search Form -->
<form action="./trans_rec.php" class="d-flex justify-content-center" method="get">
    <div class="input-group mb-3" style="width:500px">
        <input type="text" class="form-control" placeholder="Search by Vehicle ID, Model or License Plate" name="search" required>
        <button class="btn btn-outline-secondary" type="submit">Search</button>
    </div>
</form>

<!-- Vehicle Form -->
<form action="./trans_rec.php" class="d-flex justify-content-center" method="post">
    <div class="card m-5" style="width:500px">
        <b class="card-header">Vehicle</b>
        <div class="card-body">
            <div class="cls">
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Vehicle ID </label>
                    <input type="number" class="form-control" id="exampleInputEmail1" name="vid" required>
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail2" class="form-label">License Plate </label>
                    <input type="text" class="form-control" id="exampleInputEmail2" name="lplate" required>
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail3" class="form-label">Model </label>
                    <input type="text" class="form-control" id="exampleInputEmail3" name="model" required>
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail4" class="form-label">Capacity </label>
                    <input type="text" class="form-control" id="exampleInputEmail4" name="capacity" required>
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail5" class="form-label">Status </label>
                    <select class="form-select" aria-label="Default select example" name="status">
                        <option value="1" selected>Available</option>
                        <option value="0">Not Available</option>
                    </select>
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
    $vid = $_POST['vid'];
    $sql3 = "SELECT * FROM vehicle WHERE vehicle_id='$vid'";
    $result3 = mysqli_query($con, $sql3);

    if (mysqli_num_rows($result3) > 0) {
        echo "<script>alert('Vehicle ID already exists');</script>";
    } else {
        $sql2 = "INSERT INTO vehicle VALUES($vid, '$_POST[lplate]', '$_POST[model]', '$_POST[capacity]', '$_POST[status]');";
        $result2 = mysqli_query($con, $sql2);
        if ($result2) {
            echo "<script>alert('Vehicle added');</script>";
        } else {
            echo "<script>alert('Failed to add vehicle');</script>";
        }
    }
}

if (isset($_GET['removevid'])) {
    $deletesql = "DELETE FROM vehicle WHERE vehicle_id=$_GET[removevid]";
    $deleteres = mysqli_query($con, $deletesql);
    if ($deleteres) {
        echo "<script>alert('Vehicle removed');</script>";
    } else {
        echo "<script>alert('Failed to remove vehicle');</script>";
    }
}

$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($con, $_GET['search']);
    $sql = "SELECT * FROM vehicle WHERE vehicle_id LIKE '%$search%' OR model LIKE '%$search%' OR Lincense_Plate LIKE '%$search%'";
} else {
    $sql = 'SELECT * FROM vehicle';
}
$result = mysqli_query($con, $sql);
?>

<div class="container">
    <table class="table">
        <thead>
            <tr>
                <th>Vehicle ID</th>
                <th>License Plate</th>
                <th>Model</th>
                <th>Capacity</th>
                <th>Status</th>
                <th>Operation</th>
            </tr>
        </thead>
        <tbody>
            <?php
            while ($row = mysqli_fetch_assoc($result)) {
                ?>
                <tr>
                    <td><?php echo $row['vehicle_id']; ?></td>
                    <td><?php echo $row['Lincense_Plate']; ?></td>
                    <td><?php echo $row['model']; ?></td>
                    <td><?php echo $row['capacities']; ?></td>
                    <td><?php echo $row['status']; ?></td>
                    <td>
                        <a href="javascript:void(0);" class="btn btn-warning editBtn" data-id="<?php echo $row['vehicle_id']; ?>" data-lplate="<?php echo $row['Lincense_Plate']; ?>" data-model="<?php echo $row['model']; ?>" data-capacity="<?php echo $row['capacities']; ?>" data-status="<?php echo $row['status']; ?>">EDIT</a>
                        <a href="./trans_rec.php?removevid=<?php echo $row['vehicle_id']; ?>" class="btn btn-danger">DELETE</a>
                    </td>
                </tr>
                <?php
            }
            if (mysqli_num_rows($result) <= 0) {
                ?>
                <tr>
                    <td colspan="6" class="text-center">No Data</td>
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
            <form action="./trans_rec.php" method="post">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Vehicle</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="edit_vid" id="edit_vid">
                    <div class="mb-3">
                        <label for="edit_lplate" class="form-label">License Plate</label>
                        <input type="text" class="form-control" id="edit_lplate" name="edit_lplate" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_model" class="form-label">Model</label>
                        <input type="text" class="form-control" id="edit_model" name="edit_model" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_capacity" class="form-label">Capacity</label>
                        <input type="text" class="form-control" id="edit_capacity" name="edit_capacity" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_status" class="form-label">Status</label>
                        <select class="form-select" id="edit_status" name="edit_status">
                            <option value="1">Available</option>
                            <option value="0">Not Available</option>
                        </select>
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
    $edit_vid = $_POST['edit_vid'];
    $edit_lplate = $_POST['edit_lplate'];
    $edit_model = $_POST['edit_model'];
    $edit_capacity = $_POST['edit_capacity'];
    $edit_status = $_POST['edit_status'];

    $update_sql = "UPDATE vehicle SET Lincense_Plate='$edit_lplate', model='$edit_model', capacities='$edit_capacity', status='$edit_status' WHERE vehicle_id='$edit_vid'";
    $update_result = mysqli_query($con, $update_sql);

    if ($update_result) {
        echo "<script>alert('Vehicle updated successfully');</script>";
    } else {
        echo "<script>alert('Failed to u    pdate vehicle');</script>";
    }
}
?>

<script>
document.addEventListener('DOMContentLoaded', (event) => {
    document.querySelectorAll('.editBtn').forEach(button => {
        button.addEventListener('click', function() {
            const vid = this.getAttribute('data-id');
            const lplate = this.getAttribute('data-lplate');
            const model = this.getAttribute('data-model');
            const capacity = this.getAttribute('data-capacity');
            const status = this.getAttribute('data-status');

            document.getElementById('edit_vid').value = vid;
            document.getElementById('edit_lplate').value = lplate;
            document.getElementById('edit_model').value = model;
            document.getElementById('edit_capacity').value = capacity;
            document.getElementById('edit_status').value = status;

            new bootstrap.Modal(document.getElementById('editModal')).show();
        });
    });
});
</script>
