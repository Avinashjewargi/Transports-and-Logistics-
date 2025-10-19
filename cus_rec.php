<?php
include './navbar.php';
include './connection.php';
?>

<!-- Search Form -->
<form action="./cus_rec.php" class="d-flex justify-content-center" method="get">
    <div class="input-group mb-3" style="width:500px">
        <input type="text" class="form-control" placeholder="Search by Name or ID" name="search" required>
        <button class="btn btn-outline-secondary" type="submit">Search</button>
    </div>
</form>

<!-- Customer Form -->
<form action="./cus_rec.php" class="d-flex justify-content-center" method="post">
    <div class="card m-5" style="width:500px">
        <b class="card-header">Customer</b>
        <div class="card-body">
            <div class="cls">
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Customer ID </label>
                    <input type="number" class="form-control" id="exampleInputEmail1" name="cusid" required>
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail2" class="form-label">Customer Name </label>
                    <input type="text" class="form-control" id="exampleInputEmail2" name="cname" required>
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail2" class="form-label">Address </label>
                    <input type="address" class="form-control" id="exampleInputEmail2" name="address" required>
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail3" class="form-label">Contact Details </label>
                    <input type="number" class="form-control" id="exampleInputEmail3" name="contact" required>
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
    $cusid = $_POST['cusid'];
    $sql3 = "SELECT * FROM customer WHERE cust_id='$cusid'";
    $result3 = mysqli_query($con, $sql3);

    if (mysqli_num_rows($result3) > 0) {
        echo "<script>alert('Customer ID already exists');</script>";
    } else {
        $sql2 = "INSERT INTO customer VALUES($cusid, '$_POST[cname]', '$_POST[address]', '$_POST[contact]');";
        $result2 = mysqli_query($con, $sql2);
        if ($result2) {
            echo "<script>alert('Customer added');</script>";
        } else {
            echo "<script>alert('Failed to add customer');</script>";
        }
    }
}

if (isset($_GET['removecusid'])) {
    $deletesql = "DELETE FROM customer WHERE cust_id=$_GET[removecusid]";
    $deleteres = mysqli_query($con, $deletesql);
    if ($deleteres) {
        echo "<script>alert('Customer removed');</script>";
    } else {
        echo "<script>alert('Failed to remove customer');</script>";
    }
}

if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($con, $_GET['search']);
    $sql = "SELECT * FROM customer WHERE cust_id LIKE '%$search%' OR name LIKE '%$search%'";
} else {
    $sql = 'SELECT * FROM customer';
}
$result = mysqli_query($con, $sql);
?>

<!-- Customer Table -->
<div class="container">
    <table class="table">
        <thead>
            <tr>
                <th>Customer ID</th>
                <th>Customer Name</th>
                <th>Address</th>
                <th>Contact Number</th>
                <th>Operation</th>
            </tr>
        </thead>
        <tbody>
            <?php
            while ($row = mysqli_fetch_assoc($result)) {
                ?>
                <tr>
                    <td><?php echo $row['cust_id']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['address']; ?></td>
                    <td><?php echo $row['contactInfo']; ?></td>
                    <td>
                        <a href="javascript:void(0);" class="btn btn-warning editBtn" data-id="<?php echo $row['cust_id']; ?>" data-name="<?php echo $row['name']; ?>" data-address="<?php echo $row['address']; ?>" data-contact="<?php echo $row['contactInfo']; ?>">EDIT</a>
                        <a href="./cus_rec.php?removecusid=<?php echo $row['cust_id']; ?>" class="btn btn-danger">DELETE</a>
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
            <form action="./cus_rec.php" method="post">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Customer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="edit_cusid" id="edit_cusid">
                    <div class="mb-3">
                        <label for="edit_cname" class="form-label">Customer Name</label>
                        <input type="text" class="form-control" id="edit_cname" name="edit_cname" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_address" class="form-label">Address</label>
                        <input type="text" class="form-control" id="edit_address" name="edit_address" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_contact" class="form-label">Contact Details</label>
                        <input type="number" class="form-control" id="edit_contact" name="edit_contact" required>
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
    $edit_cusid = $_POST['edit_cusid'];
    $edit_cname = $_POST['edit_cname'];
    $edit_address = $_POST['edit_address'];
    $edit_contact = $_POST['edit_contact'];

    $update_sql = "UPDATE customer SET name='$edit_cname', address='$edit_address', contactInfo='$edit_contact' WHERE cust_id='$edit_cusid'";
    $update_result = mysqli_query($con, $update_sql);

    if ($update_result) {
        echo "<script>alert('Customer updated successfully');</script>";
    } else {
        echo "<script>alert('Failed to update customer');</script>";
    }
}
?>

<script>
document.addEventListener('DOMContentLoaded', (event) => {
    document.querySelectorAll('.editBtn').forEach(button => {
        button.addEventListener('click', function() {
            const cusid = this.getAttribute('data-id');
            const cname = this.getAttribute('data-name');
            const address = this.getAttribute('data-address');
            const contact = this.getAttribute('data-contact');
            
            document.getElementById('edit_cusid').value = cusid;
            document.getElementById('edit_cname').value = cname;
            document.getElementById('edit_address').value = address;
            document.getElementById('edit_contact').value = contact;

            new bootstrap.Modal(document.getElementById('editModal')).show();
        });
    });
});
</script>
