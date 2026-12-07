<?php

require_once "includes/auth.php";
require_once "../includes/db.php";

$pageTitle = "Manage Rooms";

require_once "includes/header.php";
require_once "includes/sidebar.php";


/*
|--------------------------------------------------------------------------
| Get Rooms + Current Status
|--------------------------------------------------------------------------
*/

$stmt = $pdo->query("
    SELECT
        r.*,

        CASE

            WHEN r.status = 'Blocked'
            THEN 'Blocked'

            WHEN EXISTS (
                SELECT 1
                FROM bookings b
                WHERE b.room_id = r.id
                  AND b.check_in <= CURDATE()
                  AND b.check_out > CURDATE()
            )
            THEN 'Booked'

            ELSE 'Available'

        END AS current_status

    FROM rooms r

    ORDER BY r.id DESC
");

?>

<h1 class="page-title">

    Manage Rooms

</h1>


<!-- ADD ROOM -->

<div class="mb-4">

    <a
        href="add-room.php"
        class="btn btn-warning"
    >

        <i class="fa-solid fa-plus me-1"></i>

        Add New Room

    </a>

</div>


<div class="table-box">

    <div class="table-responsive">

        <table class="table table-hover align-middle">


            <!-- TABLE HEAD -->

            <thead class="table-info">

                <tr>

                    <th>
                        Room
                    </th>

                    <th>
                        Title
                    </th>

                    <th>
                        Price
                    </th>

                    <th>
                        Status
                    </th>

                    <th>
                        Actions
                    </th>

                </tr>

            </thead>


            <!-- TABLE BODY -->

            <tbody>


            <?php while (
                $room = $stmt->fetch(PDO::FETCH_ASSOC)
            ): ?>


                <tr>


                    <!-- IMAGE -->

                    <td>

                        <img
                            src="../uploads/rooms/<?= htmlspecialchars(
                                $room["image"],
                                ENT_QUOTES,
                                "UTF-8"
                            ) ?>"
                            width="120"
                            height="90"
                            style="
                                object-fit:cover;
                                border-radius:10px;
                            "
                            alt="Room"
                        >

                    </td>


                    <!-- TITLE -->

                    <td>

                        <strong>

                            <?= htmlspecialchars(
                                $room["title"],
                                ENT_QUOTES,
                                "UTF-8"
                            ) ?>

                        </strong>

                    </td>


                    <!-- PRICE -->

                    <td>

                        <strong>

                            $<?= number_format(
                                (float) $room["price"],
                                2
                            ) ?>

                        </strong>

                    </td>


                    <!-- STATUS -->

                    <td>


                        <?php if (
                            $room["current_status"] === "Available"
                        ): ?>


                            <span
                                class="badge bg-success"
                            >

                                <i class="fa-solid fa-circle-check me-1"></i>

                                Available

                            </span>


                        <?php elseif (
                            $room["current_status"] === "Booked"
                        ): ?>


                            <span
                                class="badge bg-danger"
                            >

                                <i class="fa-solid fa-calendar-check me-1"></i>

                                Booked

                            </span>


                        <?php else: ?>


                            <span
                                class="badge bg-warning text-dark"
                            >

                                <i class="fa-solid fa-ban me-1"></i>

                                Blocked

                            </span>


                        <?php endif; ?>


                    </td>


                    <!-- ACTIONS -->

                    <td>


                        <!-- EDIT -->

                        <a
                            href="edit-room.php?id=<?= (int) $room["id"] ?>"
                            class="btn btn-sm btn-primary"
                            title="Edit Room"
                        >

                            <i class="fa-solid fa-pen"></i>

                        </a>


                        <!-- DELETE -->

                        <a
                            href="delete-room.php?id=<?= (int) $room["id"] ?>"
                            class="btn btn-sm btn-danger"
                            title="Delete Room"
                            onclick="
                                return confirm(
                                    'Are you sure you want to delete this room?'
                                );
                            "
                        >

                            <i class="fa-solid fa-trash"></i>

                        </a>


                    </td>


                </tr>


            <?php endwhile; ?>


            </tbody>


        </table>

    </div>

</div>


<?php require_once "includes/footer.php"; ?>