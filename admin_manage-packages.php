<?php
session_start();
include("db.php");
include("admin_header.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit;
}

$message = "";

// Add new package
if(isset($_POST['add'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $amount = intval($_POST['amount']);
    $duration = intval($_POST['duration']); // in months
    mysqli_query($conn, "INSERT INTO packages (name,amount,duration) VALUES ('$name','$amount','$duration')");
    $message = "Package added successfully!";
}

// Delete package
if(isset($_GET['delete'])){
    $package_id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM packages WHERE id='$package_id'");
    $message = "Package deleted successfully!";
}

// Fetch packages
$packages = mysqli_query($conn, "SELECT * FROM packages ORDER BY id DESC");
?>

<div class="container">
    <h2>Manage Packages</h2>
    <?php if($message) echo "<p style='color:green;'>$message</p>"; ?>
    <form method="post">
        <input type="text" name="name" placeholder="Package Name" required>
        <input type="number" name="amount" placeholder="Amount" required>
        <input type="number" name="duration" placeholder="Duration (Months)" required>
        <button type="submit" name="add">Add Package</button>
    </form>
    <br>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>Name</th>
            <th>Amount</th>
            <th>Duration</th>
            <th>Actions</th>
        </tr>
        <?php while($p = mysqli_fetch_assoc($packages)){ ?>
        <tr>
            <td><?php echo htmlspecialchars($p['name']); ?></td>
            <td>₹<?php echo number_format($p['amount']); ?></td>
            <td><?php echo $p['duration']; ?> months</td>
            <td>
                <a href="admin_manage-packages.php?delete=<?php echo $p['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
