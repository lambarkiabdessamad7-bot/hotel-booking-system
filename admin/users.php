<?php

require_once "../includes/scroll.php";
require_once "includes/auth.php";
require_once "../includes/db.php";

$pageTitle = "Manage Users";

require_once "includes/header.php";
require_once "includes/sidebar.php";

$search = $_GET["search"] ?? "";

if($search != ""){

$stmt = $pdo->prepare("
SELECT
users.*,
COUNT(bookings.id) AS total_bookings
FROM users
LEFT JOIN bookings
ON users.email = bookings.email
WHERE users.full_name LIKE ?
OR users.email LIKE ?
GROUP BY users.id
ORDER BY users.id DESC
");

$stmt->execute([
"%$search%",
"%$search%"
]);

}else{

$stmt = $pdo->query("
SELECT
users.*,
COUNT(bookings.id) AS total_bookings
FROM users
LEFT JOIN bookings
ON users.email = bookings.email
GROUP BY users.id
ORDER BY users.id DESC
");

}

?>

<h1 class="page-title">

Manage Users

</h1>
<?php if(isset($_GET["deleted"])): ?>

<div class="alert alert-success">

User deleted successfully.

</div>

<?php endif; ?>

<div class="table-box">

<div class="d-flex justify-content-between align-items-center mb-4">

<h4>

All Users

</h4>

<form method="GET" class="d-flex">

<input
type="text"
name="search"
class="form-control me-2"
placeholder="Search user..."
value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>">

<button
class="btn btn-primary">

<i class="fa-solid fa-search"></i>

</button>

</form>

</div>

<table class="table table-hover align-middle">

<thead class="table-info">

<tr>

<th>Name</th>

<th>Email</th>

<th>Created</th>

<th>Actions</th>

</tr>

</thead>

<tbody>

<?php while($user = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
<tr>
<td>

<?= htmlspecialchars($user["full_name"], ENT_QUOTES, 'UTF-8') ?>

</td>

<td>

<?= htmlspecialchars($user["email"], ENT_QUOTES, 'UTF-8') ?>

</td>



<td>

<?= date("d M Y /h:i A",strtotime($user["created_at"])) ?>

</td>

<td>

<div class="btn-group">


<a
href="edit-user.php?id=<?= $user["id"] ?>"
class="btn btn-warning btn-sm">

<i class="fa-solid fa-pen"></i>

</a>

<a
href="delete-user.php?id=<?= $user["id"] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this user?')">

<i class="fa-solid fa-trash"></i>

</a>

</div>

</td>

</tr>
<?php endwhile; ?>

<?php if($stmt->rowCount() == 0): ?>

<tr>

<td colspan="6" class="text-center text-muted py-4">

No users found.

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>
<style>

.table-box{

    background:#fff;
    padding:25px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,.08);

}

.table thead{

    background:#1f2937;
    color:#fff;

}

.table thead th{

    border:none;
    padding:15px;
    font-weight:600;

}

.table tbody td{

    vertical-align:middle;
    padding:15px;

}

.btn-group .btn{

    margin-right:5px;
    border-radius:8px;

}

.btn-group .btn:last-child{

    margin-right:0;

}

.badge{

    font-size:14px;
    padding:8px 12px;

}

</style>

<?php require_once "includes/footer.php"; ?>