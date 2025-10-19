<?php
include './navbar.php';
include './connection.php';
?>

<!-- Search Form -->
<form action="./tru_rec.php" class="d-flex justify-content-center" method="get">
    <div class="input-group mb-3" style="width:500px">
        <input type="text" class="form-control" placeholder="Search by Trucking ID, Shipment ID, or Location" name="search" required>
        <button class="btn btn-outline-secondary" type="submit">Search</button>
    </div>
</form>

<!-- Trucking Form -->
<form action="./tru_rec.php" class="d-flex justify-content-center" method="post">
    <div class="card m-5" style="width:500px">
        <b class="card-header">Trucking</b>
        <div class="card-body">
            <div class="cls">
                <div class="mb-3">
                    <label for="trucid" class="form-label">Trucking ID</label>
                    <input type="number" class="form-control" id="trucid" name="trucid" required>
                </div>
                <div class="mb-3">
                    <label for="ship_id" class="form-label">Shipment Id</label>
                    <select name="ship_id" id="ship_id" class="form-control">
                        <?php
                        $cidsql = "SELECT * FROM shipment";
                        $cidresult = mysqli_query($con, $cidsql);
                        while ($row1 = mysqli_fetch_assoc($cidresult)) {
                            ?>
                            <option value="<?php echo $row1['ship_id']; ?>"><?php echo $row1['ship_id'] . "  Date: " . $row1['ship_date']; ?></option>
                            <?php
                        }
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="location" class="form-label">Location</label>
                    <input type="text" class="form-control" id="location" name="location" required>
                </div>
                <div class="mb-3">
                    <label for="stime" class="form-label">Time Stamp</label>
                    <input type="time" class="form-control" id="stime" name="stime" required>
                </div>
                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" aria-label="Default select example" name="status" required>
                        <option value="1">Available</option>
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
    $trucid = $_POST['trucid'];
    $sql3 = "SELECT * FROM tracking WHERE track_id='$trucid'";
    $result3 = mysqli_query($con, $sql3);
    if (mysqli_num_rows($result3) > 0) {
        echo "<script>alert('Trucking ID already exists');</script>";
    } else {
        $sql2 = "INSERT INTO tracking VALUES($trucid, '$_POST[ship_id]', '$_POST[location]', '$_POST[stime]', '$_POST[status]');";
        $result2 = mysqli_query($con, $sql2);
        if ($result2) {
            echo "<script>alert('Trucking ID added');</script>";
        } else {
            echo "<script>alert('Failed to add Trucking ID');</script>";
        }
    }
}

if (isset($_GET['removetrucid'])) {
    $deletesql = "DELETE FROM tracking WHERE track_id=$_GET[removetrucid]";
    $deleteres = mysqli_query($con, $deletesql);
    if ($deleteres) {
        echo "<script>alert('Trucking ID removed');</script>";
    } else {
        echo "<script>alert('Failed to remove Trucking ID');</script>";
    }
}

$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($con, $_GET['search']);
    $sql = "SELECT * FROM tracking WHERE track_id LIKE '%$search%' OR ship_id LIKE '%$search%' OR location LIKE '%$search%'";
} else {
    $sql = 'SELECT * FROM tracking';
}
$result = mysqli_query($con, $sql);
?>

<div class="container">
    <table class="table">
        <thead>
            <tr>
                <th>Trucking ID</th>
                <th>Shipment ID</th>
                <th>Location</th>
                <th>Time Stamp</th>
                <th>Status</th>
                <th>Operation</th>
            </tr>
        </thead>
        <tbody>
            <?php
            while ($row = mysqli_fetch_assoc($result)) {
                ?>
                <tr>
                    <td><?php echo $row['track_id']; ?></td>
                    <td><?php echo $row['ship_id']; ?></td>
                    <td><?php echo $row['location']; ?></td>
                    <td><?php echo $row['timestamp']; ?></td>
                    <td><?php echo $row['status']; ?></td>
                    <td>
                        <a href="javascript:void(0);" class="btn btn-warning editBtn" data-id="<?php echo $row['track_id']; ?>" data-ship_id="<?php echo $row['ship_id']; ?>" data-location="<?php echo $row['location']; ?>" data-timestamp="<?php echo $row['timestamp']; ?>" data-status="<?php echo $row['status']; ?>">EDIT</a>
                        <a href="./tru_rec.php?removetrucid=<?php echo $row['track_id']; ?>" class="btn btn-danger">DELETE</a>
                    </td>
                </tr>
                <?php
            }
            if (mysqli_num_rows($result) <= 0) {
                ?>
                <tr><td colspan="6" class="text-center">No Data</td></tr>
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
            <form action="./tru_rec.php" method="post">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Trucking</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="edit_trucid" id="edit_trucid">
                    <div class="mb-3">
                        <label for="edit_ship_id" class="form-label">Shipment ID</label>
                        <select name="edit_ship_id" id="edit_ship_id" class="form-control">
                            <?php
                            $cidsql = "SELECT * FROM shipment";
                            $cidresult = mysqli_query($con, $cidsql);
                            while ($row1 = mysqli_fetch_assoc($cidresult)) {
                                ?>
                                <option value="<?php echo $row1['ship_id']; ?>"><?php echo $row1['ship_id'] . " " . $row1['ship_date']; ?></option>
                                <?php
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit_location" class="form-label">Location</label>
                        <input type="text" class="form-control" id="edit_location" name="edit_location" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_stime" class="form-label">Time Stamp</label>
                        <input type="time" class="form-control" id="edit_stime" name="edit_stime" required>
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
    $edit_trucid = $_POST['edit_trucid'];
    $edit_ship_id = $_POST['edit_ship_id'];
    $edit_location = $_POST['edit_location'];
    $edit_stime = $_POST['edit_stime'];
    $edit_status = $_POST['edit_status'];

    $update_sql = "UPDATE tracking SET ship_id='$edit_ship_id', location='$edit_location', timestamp='$edit_stime', status='$edit_status' WHERE track_id='$edit_trucid'";
    $update_result = mysqli_query($con, $update_sql);

    if ($update_result) {
        echo "<script>alert('Trucking updated successfully');</script>";
    } else {
        echo "<script>alert('Failed to update Trucking');</script>";
    }
}
?>

<script>
document.addEventListener('DOMContentLoaded', (event) => {
    document.querySelectorAll('.editBtn').forEach(button => {
        button.addEventListener('click', function() {
            const trucid = this.getAttribute('data-id');
            const ship_id = this.getAttribute('data-ship_id');
            const location = this.getAttribute('data-location');
            const timestamp = this.getAttribute('data-timestamp');
            const status = this.getAttribute('data-status');

            document.getElementById('edit_trucid').value = trucid;
            document.getElementById('edit_ship_id').value = ship_id;
            document.getElementById('edit_location').value = location;
            document.getElementById('edit_stime').value = timestamp;
            document.getElementById('edit_status').value = status;

            new bootstrap.Modal(document.getElementById('editModal')).show();
        });
    });
});
</script>
