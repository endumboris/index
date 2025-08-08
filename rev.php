<?php
$message = "";
$status = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // DB Config
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "divine_db1";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        $message = "❌ Connection failed: " . $conn->connect_error;
        $status = "error";
    } else {
        // Sanitize inputs
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);
        $date = $_POST['date'];
        $time = $_POST['time'];
        $guests = (int)$_POST['guests'];
        $requests = trim($_POST['requests']);

        // Check if customer exists
        $stmt = $conn->prepare("SELECT id FROM customers WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($customer_id);
            $stmt->fetch();
        } else {
            $stmt->close();

            $insertCustomer = $conn->prepare("INSERT INTO customers (name, email, phone) VALUES (?, ?, ?)");
            $insertCustomer->bind_param("sss", $name, $email, $phone);

            if ($insertCustomer->execute()) {
                $customer_id = $insertCustomer->insert_id;
                $insertCustomer->close();
            } else {
                $message = "❌ Error adding customer: " . $insertCustomer->error;
                $status = "error";
                $conn->close();
                sendResponse($message, $status);
            }
        }

        $stmt->close();

        // Insert reservation
        $insertReservation = $conn->prepare("INSERT INTO reservations (customer_id, reservation_date, reservation_time, num_guests, special_requests) VALUES (?, ?, ?, ?, ?)");
        $insertReservation->bind_param("issis", $customer_id, $date, $time, $guests, $requests);

        if ($insertReservation->execute()) {
            $message = "🎉 Reservation successful!";
            $status = "success";
        } else {
            $message = "❌ Error adding reservation: " . $insertReservation->error;
            $status = "error";
        }

        $insertReservation->close();
        $conn->close();
    }

    sendResponse($message, $status);
}

// Send response
function sendResponse($message, $status)
{
    if (
        !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
        strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
    ) {
        echo json_encode(["message" => $message, "status" => $status]);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Restaurant Reservation</title>
    <link rel="stylesheet" href="./style/rev.css" />
    <style>
        #confirmationMessage {
            margin-top: 15px;
            padding: 10px;
            border-radius: 5px;
            font-weight: bold;
        }

        #confirmationMessage.success {
            background-color: #d4edda;
            color: #155724;
        }

        #confirmationMessage.error {
            background-color: #f8d7da;
            color: #721c24;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Reservation Form</h2>

        <p id="confirmationMessage" class="<?= htmlspecialchars($status) ?>">
            <?= htmlspecialchars($message) ?>
        </p>

        <form id="reservationForm" action="rev.php" method="POST" novalidate>
            <label for="name">Full Name:</label>
            <input type="text" id="name" name="name" required />

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required />

            <label for="phone">Phone Number:</label>
            <input type="tel" id="phone" name="phone" required pattern="^[0-9+\-\s()]{7,}$" />

            <label for="date">Reservation Date:</label>
            <input type="date" id="date" name="date" required />

            <label for="time">Time:</label>
            <input type="time" id="time" name="time" required />

            <label for="guests">Number of Guests:</label>
            <input type="number" id="guests" name="guests" min="1" required />

            <label for="requests">Special Requests:</label>
            <textarea id="requests" name="requests"></textarea>

            <button type="submit">Submit Reservation</button>
        </form>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const form = document.getElementById("reservationForm");
            const confirmationMessage = document.getElementById("confirmationMessage");

            function showMessage(message, status) {
                confirmationMessage.textContent = message;
                confirmationMessage.className = status;
            }

            function validateForm() {
                const name = form.name.value.trim();
                const email = form.email.value.trim();
                const phone = form.phone.value.trim();
                const date = form.date.value;
                const time = form.time.value;
                const guests = form.guests.value;

                if (!name) {
                    showMessage("Please enter your full name.", "error");
                    form.name.focus();
                    return false;
                }

                if (!email || !email.includes("@")) {
                    showMessage("Please enter a valid email address.", "error");
                    form.email.focus();
                    return false;
                }

                const phonePattern = /^[0-9+\-\s()]{7,}$/;
                if (!phone || !phonePattern.test(phone)) {
                    showMessage("Please enter a valid phone number.", "error");
                    form.phone.focus();
                    return false;
                }

                if (!date) {
                    showMessage("Please select a reservation date.", "error");
                    form.date.focus();
                    return false;
                }

                if (!time) {
                    showMessage("Please select a reservation time.", "error");
                    form.time.focus();
                    return false;
                }

                if (!guests || guests < 1) {
                    showMessage("Please enter the number of guests (at least 1).", "error");
                    form.guests.focus();
                    return false;
                }

                return true;
            }

            form.addEventListener("submit", (e) => {
                e.preventDefault();

                if (!validateForm()) return;

                const formData = new FormData(form);

                fetch(form.action, {
                        method: "POST",
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        showMessage(data.message, data.status);
                        if (data.status === "success") {
                            form.reset();
                        }
                    })
                    .catch(() => {
                        showMessage("❌ An error occurred submitting the form.", "error");
                    });
            });
        });

        async function loadReservations() {
            try {
                const response = await fetch('api.php?type=reservations');
                const result = await response.json();

                const container = document.getElementById('reservation-table');
                container.innerHTML = ''; // Clear table before adding new rows

                if (result.success && result.data.length > 0) {
                    result.data.forEach(reservation => {
                        container.innerHTML += `
                    <tr class="border-b">
                        <td class="p-2">${reservation.customer_name}</td>
                        <td class="p-2">${reservation.email}</td>
                        <td class="p-2">${reservation.phone}</td>
                        <td class="p-2">${reservation.reservation_date}</td>
                        <td class="p-2">${reservation.reservation_time}</td>
                        <td class="p-2">${reservation.guests}</td>
                        <td class="p-2">${reservation.special_requests}</td>
                    </tr>
                `;
                    });
                } else {
                    container.innerHTML = `<tr><td colspan="7" class="text-center p-2">No reservations found</td></tr>`;
                }
            } catch (err) {
                console.error("Failed to load reservations", err);
            }
        }
    </script>
</body>

</html>