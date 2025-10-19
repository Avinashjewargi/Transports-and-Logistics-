<?php
include './navbar.php';
include './connection.php';
?>

<!-- Search Form -->
<form action="./ro_rec.php" class="d-flex justify-content-center" method="get">
    <div class="input-group mb-3" style="width:500px">
        <input type="text" class="form-control" placeholder="Search by Origin or Destination" name="search" required>
        <button class="btn btn-outline-secondary" type="submit">Search</button>
    </div>
</form>

<!-- Route Form -->
<form action="./ro_rec.php" class="d-flex justify-content-center" method="post">
    <div class="card m-5" style="width:500px">
        <b class="card-header">Route</b>
        <div class="card-body">
            <div class="cls">
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Route ID</label>
                    <input type="number" class="form-control" id="exampleInputEmail1" name="rid" required>
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail2" class="form-label">Origin</label>
                    <input type="text" class="form-control" id="exampleInputEmail2" name="origin" required>
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail3" class="form-label">Destination</label>
                    <input type="text" class="form-control" id="exampleInputEmail3" name="destination" required>
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail4" class="form-label">Distance</label>
                    <input type="number" class="form-control" id="exampleInputEmail4" name="distance" required>
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail4" class="form-label">Estimated Time</label>
                    <input type="time" class="form-control" id="exampleInputEmail4" name="estTime" required>
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail4" class="form-label">Status</label>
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
    $rid = $_POST['rid'];
    $sql3 = "SELECT * FROM route WHERE route_id='$rid'";
    $result3 = mysqli_query($con, $sql3);
    if (mysqli_num_rows($result3) > 0) {
        echo "<script>alert('Route ID already exists')</script>";
    } else {
        $sql2 = "INSERT INTO route VALUES($rid,'$_POST[origin]','$_POST[destination]','$_POST[distance]','$_POST[estTime]','$_POST[status]')";
        $result2 = mysqli_query($con, $sql2);
        if ($result2) {
            echo "<script>alert('Route added')</script>";
        } else {
            echo "<script>alert('Failed to add Route')</script>";
        }
    }
}

if (isset($_GET['removerid'])) {
    $deletesql = "DELETE FROM route WHERE route_id=$_GET[removerid]";
    $deleteres = mysqli_query($con, $deletesql);
    if ($deleteres) {
        echo "<script>alert('Route removed')</script>";
    } else {
        echo "<script>alert('Failed to remove Route')</script>";
    }
}

$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($con, $_GET['search']);
    $sql = "SELECT * FROM route WHERE origin LIKE '%$search%' OR destination LIKE '%$search%'";
} else {
    $sql = 'SELECT * FROM route';
}
$result = mysqli_query($con, $sql);
?>

<div class="container">
    <table class="table">
        <thead>
            <tr>
                <th>Route ID</th>
                <th>Origin</th>
                <th>Destination</th>
                <th>Distance</th>
                <th>Estimated Time</th>
                <th>Status</th>
                <th>Operation</th>
            </tr>
        </thead>
        <tbody>
            <?php
            while ($row = mysqli_fetch_assoc($result)) {
                ?>
                <tr>
                    <td><?php echo $row['route_id']; ?></td>
                    <td><?php echo $row['origin']; ?></td>
                    <td><?php echo $row['destination']; ?></td>
                    <td><?php echo $row['distance']; ?></td>
                    <td><?php echo $row['est_time']; ?></td>
                    <td><?php echo $row['status']; ?></td>
                    <td>
                        <a href="javascript:void(0);" class="btn btn-warning editBtn" data-id="<?php echo $row['route_id']; ?>" data-origin="<?php echo $row['origin']; ?>" data-destination="<?php echo $row['destination']; ?>" data-distance="<?php echo $row['distance']; ?>" data-est_time="<?php echo $row['est_time']; ?>" data-status="<?php echo $row['status']; ?>">EDIT</a>
                        <a href="./ro_rec.php?removerid=<?php echo $row['route_id']; ?>" class="btn btn-danger">DELETE</a>
                    </td>
                </tr>
                <?php
            }
            if (mysqli_num_rows($result) <= 0) {
                ?>
                <tr>
                    <td colspan="7" class="text-center">No Data</td>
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
            <form action="./ro_rec.php" method="post">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Route</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="edit_rid" id="edit_rid">
                    <div class="mb-3">
                        <label for="edit_origin" class="form-label">Origin</label>
                        <input type="text" class="form-control" id="edit_origin" name="edit_origin" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_destination" class="form-label">Destination</label>
                        <input type="text" class="form-control" id="edit_destination" name="edit_destination" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_distance" class="form-label">Distance</label>
                        <input type="number" class="form-control" id="edit_distance" name="edit_distance" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_est_time" class="form-label">Estimated Time</label>
                        <input type="time" class="form-control" id="edit_est_time" name="edit_est_time" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_status" class="form-label">Status</label>
                        <select class="form-select" aria-label="Default select example" id="edit_status" name="edit_status">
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
    $edit_rid = $_POST['edit_rid'];
    $edit_origin = $_POST['edit_origin'];
    $edit_destination = $_POST['edit_destination'];
    $edit_distance = $_POST['edit_distance'];
    $edit_est_time = $_POST['edit_est_time'];
    $edit_status = $_POST['edit_status'];

    $update_sql = "UPDATE route SET origin='$edit_origin', destination='$edit_destination', distance='$edit_distance', est_time='$edit_est_time', status='$edit_status' WHERE route_id='$edit_rid'";
    $update_result = mysqli_query($con, $update_sql);

    if ($update_result) {
        echo "<script>alert('Route updated successfully');</script>";
    } else {
        echo "<script>alert('Failed to update route');</script>";
    }
}
?>

<script>
document.addEventListener('DOMContentLoaded', (event) => {
    document.querySelectorAll('.editBtn').forEach(button => {
        button.addEventListener('click', function() {
            const rid = this.getAttribute('data-id');
            const origin = this.getAttribute('data-origin');
            const destination = this.getAttribute('data-destination');
            const distance = this.getAttribute('data-distance');
            const est_time = this.getAttribute('data-est_time');
            const status = this.getAttribute('data-status');

            document.getElementById('edit_rid').value = rid;
            document.getElementById('edit_origin').value = origin;
            document.getElementById('edit_destination').value = destination;
            document.getElementById('edit_distance').value = distance;
            document.getElementById('edit_est_time').value = est_time;
            document.getElementById('edit_status').value = status;

            new bootstrap.Modal(document.getElementById('editModal')).show();
        });
    });
});
</script>
