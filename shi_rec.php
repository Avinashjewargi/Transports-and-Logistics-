<?php
include './navbar.php';
include './connection.php';
?>

<!-- Search Form -->
<form action="./shi_rec.php" class="d-flex justify-content-center" method="get">
    <div class="input-group mb-3" style="width:500px">
        <input type="text" class="form-control" placeholder="Search by Shipment ID" name="search" required>
        <button class="btn btn-outline-secondary" type="submit">Search</button>
    </div>
</form>

<!-- Shipment Form -->
<form action="./shi_rec.php" class="d-flex justify-content-center" method="post">
    <div class="card m-5" style="width:500px">
        <b class="card-header">Shipment</b>
        <div class="card-body">
            <div class="cls">
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Shipment ID</label>
                    <input type="text" class="form-control" id="exampleInputEmail1" name="shipid" required>
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Date</label>
                    <input type="date" class="form-control" id="exampleInputEmail1" name="date" required>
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
                    <label for="exampleInputEmail4" class="form-label">Weight</label>
                    <input type="text" class="form-control" id="exampleInputEmail4" name="weight" required>
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail4" class="form-label">Customer Id</label>
                    <select name="cust_id" id="exampleInputEmail4" class="form-control">
                    <?php
                        $cidsql = "SELECT * FROM customer";
                        $cidresult = mysqli_query($con, $cidsql);
                        while ($row1 = mysqli_fetch_assoc($cidresult)) {
                            ?>
                            <option value="<?php echo $row1['cust_id']; ?>"><?php echo $row1['cust_id']; echo "  Name:"; echo $row1['name']; ?></option>
                            <?php
                        }
                    ?>
                    </select>
                </div>
            </div>
            <div class="button">
                <button type="submit" name="submit" class="btn btn-primary">Submit</button>
            </div>
        </div>
    </div>
</form>

<?php
if (isset($_POST['submit'])) {
    $shipid = $_POST['shipid'];

    $sql3 = "SELECT * FROM shipment WHERE ship_id='$shipid'";
    $result3 = mysqli_query($con, $sql3);
    if (mysqli_num_rows($result3) > 0) {
        echo "<script>alert('Ship ID already exists')</script>";
    } else {
        $sql2 = "INSERT INTO shipment VALUES($shipid,'$_POST[date]','$_POST[origin]','$_POST[destination]','$_POST[weight]','$_POST[cust_id]');";
        $result2 = mysqli_query($con, $sql2);
        if ($result2) {
            echo "<script>alert('Shipment added')</script>";
        } else {
            echo "<script>alert('Failed to add shipment')</script>";
        }
    }
}

if (isset($_GET['removeshipid'])) {
    $deletesql = "DELETE FROM shipment WHERE ship_id=$_GET[removeshipid]";
    $deleteres = mysqli_query($con, $deletesql);
    if ($deleteres) {
        echo "<script>alert('Shipment removed')</script>";
    } else {
        echo "<script>alert('Failed to remove shipment')</script>";
    }
}

$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($con, $_GET['search']);
    $sql = "SELECT * FROM shipment WHERE ship_id LIKE '%$search%'";
} else {
    $sql = 'SELECT * FROM shipment';
}
$result = mysqli_query($con, $sql);
?>

<div class="container">
    <table class="table">
        <thead>
            <tr>
                <th>Shipment ID</th>
                <th>Date</th>
                <th>Origin</th>
                <th>Destination</th>
                <th>Weight</th>
                <th>Customer Id</th>
                <th>Operation</th>
            </tr>
        </thead>
        <tbody>
            <?php
            while ($row = mysqli_fetch_assoc($result)) {
                ?>
                <tr>
                    <td><?php echo $row['ship_id']; ?></td>
                    <td><?php echo $row['ship_date']; ?></td>
                    <td><?php echo $row['origin']; ?></td>
                    <td><?php echo $row['destination']; ?></td>
                    <td><?php echo $row['weight']; ?></td>
                    <td><?php echo $row['cust_id']; ?></td>
                    <td>
                        <a href="javascript:void(0);" class="btn btn-warning editBtn" data-id="<?php echo $row['ship_id']; ?>" data-date="<?php echo $row['ship_date']; ?>" data-origin="<?php echo $row['origin']; ?>" data-destination="<?php echo $row['destination']; ?>" data-weight="<?php echo $row['weight']; ?>" data-cust_id="<?php echo $row['cust_id']; ?>">EDIT</a>
                        <a href="./shi_rec.php?removeshipid=<?php echo $row['ship_id']; ?>" class="btn btn-danger">DELETE</a>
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
            <form action="./shi_rec.php" method="post">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Shipment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="edit_shipid" id="edit_shipid">
                    <div class="mb-3">
                        <label for="edit_date" class="form-label">Date</label>
                        <input type="date" class="form-control" id="edit_date" name="edit_date" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_origin" class="form-label">Origin</label>
                        <input type="text" class="form-control" id="edit_origin" name="edit_origin" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_destination" class="form-label">Destination</label>
                        <input type="text" class="form-control" id="edit_destination" name="edit_destination" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_weight" class="form-label">Weight</label>
                        <input type="text" class="form-control" id="edit_weight" name="edit_weight" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_cust_id" class="form-label">Customer Id</label>
                        <select name="edit_cust_id" id="edit_cust_id" class="form-control">
                        <?php
                            $cidsql = "SELECT * FROM customer";
                            $cidresult = mysqli_query($con, $cidsql);
                            while ($row1 = mysqli_fetch_assoc($cidresult)) {
                                ?>
                                <option value="<?php echo $row1['cust_id']; ?>"><?php echo $row1['cust_id']; echo " "; echo $row1['name']; ?></option>
                                <?php
                            }
                        ?>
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
    $edit_shipid = $_POST['edit_shipid'];
    $edit_date = $_POST['edit_date'];
    $edit_origin = $_POST['edit_origin'];
    $edit_destination = $_POST['edit_destination'];
    $edit_weight = $_POST['edit_weight'];
    $edit_cust_id = $_POST['edit_cust_id'];

    $update_sql = "UPDATE shipment SET ship_date='$edit_date', origin='$edit_origin', destination='$edit_destination', weight='$edit_weight', cust_id='$edit_cust_id' WHERE ship_id='$edit_shipid'";
    $update_result = mysqli_query($con, $update_sql);

    if ($update_result) {
        echo "<script>alert('Shipment updated successfully');</script>";
    } else {
        echo "<script>alert('Failed to update shipment');</script>";
    }
}
?>

<script>
document.addEventListener('DOMContentLoaded', (event) => {
    document.querySelectorAll('.editBtn').forEach(button => {
        button.addEventListener('click', function() {
            const shipid = this.getAttribute('data-id');
            const date = this.getAttribute('data-date');
            const origin = this.getAttribute('data-origin');
            const destination = this.getAttribute('data-destination');
            const weight = this.getAttribute('data-weight');
            const cust_id = this.getAttribute('data-cust_id');

            document.getElementById('edit_shipid').value = shipid;
            document.getElementById('edit_date').value = date;
            document.getElementById('edit_origin').value = origin;
            document.getElementById('edit_destination').value = destination;
            document.getElementById('edit_weight').value = weight;
            document.getElementById('edit_cust_id').value = cust_id;

            new bootstrap.Modal(document.getElementById('editModal')).show();
        });
    });
});
</script>
