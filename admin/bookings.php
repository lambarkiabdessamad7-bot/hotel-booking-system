<?php


require_once "../includes/scroll.php";
require_once "includes/auth.php";
require_once "../includes/db.php";

$pageTitle = "Manage Bookings";

require_once "includes/header.php";
require_once "includes/sidebar.php";

$stmt = $pdo->query("
SELECT
bookings.*,
rooms.title,
rooms.price
FROM bookings
INNER JOIN rooms
ON bookings.room_id = rooms.id
ORDER BY bookings.id DESC
");

$totalBookings = $pdo->query("
SELECT COUNT(*) FROM bookings
")->fetchColumn();

$totalRevenue = $pdo->query("
SELECT SUM(
DATEDIFF(check_out,check_in) * rooms.price
)
FROM bookings
INNER JOIN rooms
ON bookings.room_id=rooms.id
")->fetchColumn();

?>

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2 class="fw-bold">

Manage Bookings

</h2>

<input
type="text"
id="searchBooking"
class="form-control"
placeholder="Search booking..."
style="max-width:300px;">

</div>

<div class="row mb-4">

<div class="col-lg-6">

<div class="card border-0 shadow-sm rounded-4">

<div class="card-body">

<h6 class="text-muted">

Total Bookings

</h6>

<h2 class="fw-bold">

<?= $totalBookings ?>

</h2>

</div>

</div>

</div>

<div class="col-lg-6">

<div class="card border-0 shadow-sm rounded-4">

<div class="card-body">

<h6 class="text-muted">

Total Revenue

</h6>

<h2 class="fw-bold text-success">

$<?= number_format($totalRevenue ?? 0,2) ?>

</h2>

</div>

</div>

</div>

</div>

<div class="card border-0 shadow rounded-4">

<div class="card-body">

<div class="table-responsive">

<table class="table table-hover align-middle" id="bookingTable">

<thead class="table-info ">

<tr>


<th>Customer</th>


<th>Check In</th>

<th>Check Out</th>

<th>Created</th>

<th>Action</th>

</tr>

</thead>

<tbody>

<?php while($booking=$stmt->fetch(PDO::FETCH_ASSOC)):

$nights=(strtotime($booking["check_out"])-strtotime($booking["check_in"]))/86400;

$total=$nights*$booking["price"];

?>
<tr>



<td>

<?= htmlspecialchars($booking["full_name"], ENT_QUOTES, 'UTF-8') ?>

</td>



<td>

<?= date("d M Y / H:i A",strtotime($booking["check_in"])) ?>

</td>

<td>

<?= date("d M Y / H:i A",strtotime($booking["check_out"])) ?>

</td>






<td>

<?= date("d M Y / H:i A",strtotime($booking["created_at"])) ?>

</td>

<td>

<div class="d-flex gap-2">

<a
href="view-booking.php?id=<?= $booking["id"] ?>"
class="btn btn-primary btn-sm">

<i class="fa-solid fa-eye"></i>

</a>

<a
href="delete-booking.php?id=<?= $booking["id"] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this booking?')">

<i class="fa-solid fa-trash"></i>

</a>

</div>

</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</div>

</div>

</div>
<style>

.card{
    border-radius:20px;
}

.table{
    margin-bottom:0;
}

.table thead th{
    vertical-align:middle;
    white-space:nowrap;
}

.table tbody td{
    vertical-align:middle;
}

.btn-sm{
    width:38px;
    height:38px;
    display:flex;
    justify-content:center;
    align-items:center;
    border-radius:10px;
}

.badge{
    font-size:13px;
    padding:8px 12px;
}

#searchBooking{
    border-radius:12px;
    height:48px;
}

#searchBooking:focus{
    box-shadow:0 0 0 .2rem rgba(13,110,253,.15);
}

.table-responsive{
    overflow-x:auto;
}

@media(max-width:992px){

    .d-flex.justify-content-between{
        flex-direction:column;
        align-items:flex-start !important;
        gap:15px;
    }

    #searchBooking{
        max-width:100% !important;
        width:100%;
    }

}

</style>

<script>

const search=document.getElementById("searchBooking");

search.addEventListener("keyup",function(){

    let value=this.value.toLowerCase();

    let rows=document.querySelectorAll("#bookingTable tbody tr");

    rows.forEach(function(row){

        row.style.display=row.innerText.toLowerCase().includes(value)
        ? ""
        : "none";

    });

});

</script>

<?php require_once "includes/footer.php"; ?>