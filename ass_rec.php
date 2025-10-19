<?php
include './navbar.php';
include './connection.php';
?>

<!-- Search Form -->
<form action="./ass_rec.php" class="d-flex justify-content-center" method="get">
    <div class="input-group mb-3" style="width:500px">
        <input type="text" class="form-control" placeholder="Search by Assignment ID, Vehicle ID, Driver ID, or Route ID" name="search" required>
        <button class="btn btn-outline-secondary" type="submit">Search</button>
    </div>
</form>

<!-- Assignment Form -->
<form action="./ass_rec.php" class="d-flex justify-content-center" method="post" onsubmit="return validateDates()">
    <div class="card m-5" style="width:500px">
        <b class="card-header">Assignment</b>
        <div class="card-body">
            <div class="cls">
                <div class="mb-3">
                    <label for="assignid" class="form-label">Assignment ID</label>
                    <input type="text" class="form-control" id="assignid" name="assignid" required>
                </div>
                <div class="mb-3">
                    <label for="vehicle_id" class="form-label">Vehicle ID</label>
                    <select name="vehicle_id" id="vehicle_id" class="form-control">
                        <?php
                        $cidsql = "SELECT * FROM vehicle";
                        $cidresult = mysqli_query($con, $cidsql);
                        while ($row1 = mysqli_fetch_assoc($cidresult)) {
                            ?>
                            <option value="<?php echo $row1['vehicle_id']; ?>"><?php echo $row1['vehicle_id'] . " Lincense:" . $row1['Lincense_Plate']; ?></option>
                            <?php
                        }
                        ?>
                    </select>
                
                </div>
                <div class="mb-3">
                    <label for="driver_id" class="form-label">Driver ID</label>
                    <select name="driver_id" id="driver_id" class="form-control">
                        <?php
                        $cidsql = "SELECT * FROM driver";
                        $cidresult = mysqli_query($con, $cidsql);
                        while ($row1 = mysqli_fetch_assoc($cidresult)) {
                            ?>
                            <option value="<?php echo $row1['driver_id']; ?>"><?php echo $row1['driver_id'] . " Name:" . $row1['Dname']; ?></option>
                            <?php
                        }
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="route_id" class="form-label">Route ID</label>
                    <select name="route_id" id="route_id" class="form-control">
                        <?php
                        $cidsql = "SELECT * FROM route";
                        $cidresult = mysqli_query($con, $cidsql);
                        while ($row1 = mysqli_fetch_assoc($cidresult)) {
                            ?>
                            <option value="<?php echo $row1['route_id']; ?>"><?php echo $row1['route_id'] . " Distance:" . $row1['distance']; ?></option>
                            <?php
                        }
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="startdate" class="form-label">Start Date</label>
                    <input type="date" class="form-control" id="startdate" name="startdate" required>
                </div>
                <div class="mb-3">
                    <label for="enddate" class="form-label">End Date</label>
                    <input type="date" class="form-control" id="enddate" name="enddate" required>
                </div>
                <div class="button">
                    <button type="submit" class="btn btn-primary" name="submit">Submit</button>
                </div>
            </div>
        </div>
    </div>
</form>

<?php
if (isset($_POST['submit'])) {
    $assignid = $_POST['assignid'];
    $sql3 = "SELECT * FROM assignment WHERE assign_id='$assignid'";
    $result3 = mysqli_query($con, $sql3);
    if (mysqli_num_rows($result3) > 0) {
        echo "<script>alert('Assignment ID already exists');</script>";
    } else {
        $sql2 = "INSERT INTO assignment VALUES('$assignid', '$_POST[vehicle_id]', '$_POST[driver_id]', '$_POST[route_id]', '$_POST[startdate]', '$_POST[enddate]');";
        $result2 = mysqli_query($con, $sql2);
        if ($result2) {
            echo "<script>alert('Assignment ID added');</script>";
        } else {
            echo "<script>alert('Failed to add assignment ID');</script>";
        }
    }
}

if (isset($_GET['removeassignid'])) {
    $deletesql = "DELETE FROM assignment WHERE assign_id='$_GET[removeassignid]'";
    $deleteres = mysqli_query($con, $deletesql);
    if ($deleteres) {
        echo "<script>alert('Assignment ID removed');</script>";
    } else {
        echo "<script>alert('Failed to remove assignment ID');</script>";
    }
}

$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($con, $_GET['search']);
    $sql = "SELECT * FROM assignment WHERE assign_id LIKE '%$search%' OR vehicle_id LIKE '%$search%' OR driver_id LIKE '%$search%' OR route_id LIKE '%$search%'";
} else {
    $sql = 'SELECT * FROM assignment';
}
$result = mysqli_query($con, $sql);
?>

<div class="container">
    <table class="table">
        <thead>
            <tr>
                <th>Assignment ID</th>
                <th>Vehicle ID</th>
                <th>Driver ID</th>
                <th>Route ID</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Operation</th>
            </tr>
        </thead>
        <tbody>
            <?php
            while ($row = mysqli_fetch_assoc($result)) {
                ?>
                <tr>
                    <td><?php echo $row['assign_id']; ?></td>
                    <td><?php echo $row['vehicle_id']; ?></td>
                    <td><?php echo $row['driver_id']; ?></td>
                    <td><?php echo $row['route_id']; ?></td>
                    <td><?php echo $row['start_date']; ?></td>
                    <td><?php echo $row['end_date']; ?></td>
                    <td>
                        <a href="javascript:void(0);" class="btn btn-warning editBtn" data-id="<?php echo $row['assign_id']; ?>" data-vehicle_id="<?php echo $row['vehicle_id']; ?>" data-driver_id="<?php echo $row['driver_id']; ?>" data-route_id="<?php echo $row['route_id']; ?>" data-start_date="<?php echo $row['start_date']; ?>" data-end_date="<?php echo $row['end_date']; ?>">EDIT</a>
                        <a href="./ass_rec.php?removeassignid=<?php echo $row['assign_id']; ?>" class="btn btn-danger">DELETE</a>
                    </td>
                </tr>
                <?php
            }
            if (mysqli_num_rows($result) <= 0) {
                ?>
                <tr><td colspan="7" class="text-center">No Data</td></tr>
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
            <form action="./ass_rec.php" method="post" onsubmit="return validateEditDates()">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Assignment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="edit_assignid" id="edit_assignid">
                    <div class="mb-3">
                        <label for="edit_vehicle_id" class="form-label">Vehicle ID</label>
                        <select name="edit_vehicle_id" id="edit_vehicle_id" class="form-control">
                            <?php
                            $cidsql = "SELECT * FROM vehicle";
                            $cidresult = mysqli_query($con, $cidsql);
                            while ($row1 = mysqli_fetch_assoc($cidresult)) {
                                ?>
                                <option value="<?php echo $row1['vehicle_id']; ?>"><?php echo $row1['vehicle_id'] . " " . $row1['License_Plate']; ?></option>
                                <?php
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit_driver_id" class="form-label">Driver ID</label>
                        <select name="edit_driver_id" id="edit_driver_id" class="form-control">
                            <?php
                            $cidsql = "SELECT * FROM driver";
                            $cidresult = mysqli_query($con, $cidsql);
                            while ($row1 = mysqli_fetch_assoc($cidresult)) {
                                ?>
                                <option value="<?php echo $row1['driver_id']; ?>"><?php echo $row1['driver_id'] . " " . $row1['Dname']; ?></option>
                                <?php
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit_route_id" class="form-label">Route ID</label>
                        <select name="edit_route_id" id="edit_route_id" class="form-control">
                            <?php
                            $cidsql = "SELECT * FROM route";
                            $cidresult = mysqli_query($con, $cidsql);
                            while ($row1 = mysqli_fetch_assoc($cidresult)) {
                                ?>
                                <option value="<?php echo $row1['route_id']; ?>"><?php echo $row1['route_id'] . " " . $row1['distance']; ?></option>
                                <?php
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit_startdate" class="form-label">Start Date</label>
                        <input type="date" class="form-control" id="edit_startdate" name="edit_startdate" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_enddate" class="form-label">End Date</label>
                        <input type="date" class="form-control" id="edit_enddate" name="edit_enddate" required>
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
    $edit_assignid = $_POST['edit_assignid'];
    $edit_vehicle_id = $_POST['edit_vehicle_id'];
    $edit_driver_id = $_POST['edit_driver_id'];
    $edit_route_id = $_POST['edit_route_id'];
    $edit_startdate = $_POST['edit_startdate'];
    $edit_enddate = $_POST['edit_enddate'];

    $update_sql = "UPDATE assignment SET vehicle_id='$edit_vehicle_id', driver_id='$edit_driver_id', route_id='$edit_route_id', start_date='$edit_startdate', end_date='$edit_enddate' WHERE assign_id='$edit_assignid'";
    $update_result = mysqli_query($con, $update_sql);

    if ($update_result) {
        echo "<script>alert('Assignment updated successfully');</script>";
    } else {
        echo "<script>alert('Failed to update assignment');</script>";
    }
}
?>

<script>
function validateDates() {
    const startDate = document.getElementById('startdate').value;
    const endDate = document.getElementById('enddate').value;
    if (new Date(startDate) > new Date(endDate)) {
        alert('End Date should be greater than or equal to Start Date');
        return false;
    }
    return true;
}

function validateEditDates() {
    const startDate = document.getElementById('edit_startdate').value;
    const endDate = document.getElementById('edit_enddate').value;
    if (new Date(startDate) > new Date(endDate)) {
        alert('End Date should be greater than or equal to Start Date');
        return false;
    }
    return true;
}

document.addEventListener('DOMContentLoaded', (event) => {
    document.querySelectorAll('.editBtn').forEach(button => {
        button.addEventListener('click', function() {
            const assignid = this.getAttribute('data-id');
            const vehicle_id = this.getAttribute('data-vehicle_id');
            const driver_id = this.getAttribute('data-driver_id');
            const route_id = this.getAttribute('data-route_id');
            const start_date = this.getAttribute('data-start_date');
            const end_date = this.getAttribute('data-end_date');

            document.getElementById('edit_assignid').value = assignid;
            document.getElementById('edit_vehicle_id').value = vehicle_id;
            document.getElementById('edit_driver_id').value = driver_id;
            document.getElementById('edit_route_id').value = route_id;
            document.getElementById('edit_startdate').value = start_date;
            document.getElementById('edit_enddate').value = end_date;

            new bootstrap.Modal(document.getElementById('editModal')).show();
        });
    });
});
</script>
