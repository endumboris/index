<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Order - Divine Grace Restaurant</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background: #fdfdfd;
        }

        header {
            background-color: #e63946;
            color: white;
            padding: 1rem;
            text-align: center;
            font-size: 1.5rem;
        }

        .food-item {
            border: 1px solid #ddd;
            border-radius: 10px;
            margin: 10px 0;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f9f9f9;
        }

        .order-btn {
            background-color: #b03a2e;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
        }

        input {
            width: 100%;
            margin-bottom: 10px;
            padding: 10px;
        }

        .summary {
            margin-top: 20px;
        }

        .form-section {
            margin-top: 30px;
        }
    </style>
</head>

<body>

    <header>Order Your Favorite Meal</header>

    <div id="menu-items">
        <!-- Sample items -->
    </div>

    <!-- Summary -->
    <div class="summary">
        <h3>Order Summary</h3>
        <div id="orderSummary"></div>
        <strong>Total: FCFA <span id="totalPrice">0</span></strong>
    </div>

    <!-- Form -->
    <div class="form-section">
        <h3>Customer Information</h3>
        <input type="text" id="name" placeholder="Full Name" required />
        <input type="text" id="phone" placeholder="Phone Number" required />
        <input type="text" id="address" placeholder="Delivery Address" required />
        <button class="order-btn" onclick="submitOrder()">Place Order</button>
    </div>

    <script>
        const menu = {
            burger: {
                name: "Burger",
                price: 5000,
                qty: 0
            },
            barbecue: {
                name: "Barbecue",
                price: 3000,
                qty: 0
            },
            ndole: {
                name: "Ndole",
                price: 2500,
                qty: 0
            },
            roastfish: {
                name: "Roast Fish",
                price: 3000,
                qty: 0
            },
            rice: {
                name: "Rice",
                price: 2500,
                qty: 0
            },
            whine: {
                name: "Whine",
                price: 2500,
                qty: 0
            },
            fruitjuice: {
                name: "Fruit Juice",
                price: 3000,
                qty: 0
            },
            chicken: {
                name: "Chicken",
                price: 5000,
                qty: 0
            },
            friedmushroom: {
                name: "friedmushroom",
                price: 3500,
                qty: 0
            },
        };


        function renderMenu() {
            const container = document.getElementById("menu-items");
            container.innerHTML = '';
            for (const key in menu) {
                container.innerHTML += `
                <div class="food-item">
                    <span><strong>${menu[key].name}</strong> — FCFA ${menu[key].price}</span>
                    <div>
                        <button onclick="changeQty('${key}', -1)">-</button>
                        <span id="${key}Qty">0</span>
                        <button onclick="changeQty('${key}', 1)">+</button>
                    </div>
                </div>
            `;
            }
        }

        function changeQty(item, change) {
            menu[item].qty = Math.max(0, menu[item].qty + change);
            document.getElementById(item + 'Qty').innerText = menu[item].qty;
            updateSummary();
        }

        function updateSummary() {
            let summaryHtml = '';
            let total = 0;

            for (const key in menu) {
                if (menu[key].qty > 0) {
                    const itemTotal = menu[key].qty * menu[key].price;
                    summaryHtml += `<p>${menu[key].name} x ${menu[key].qty} = FCFA ${itemTotal}</p>`;
                    total += itemTotal;
                }
            }

            document.getElementById("orderSummary").innerHTML = summaryHtml || "<p>No items selected.</p>";
            document.getElementById("totalPrice").innerText = total;
        }

        async function submitOrder() {
            const name = document.getElementById("name").value.trim();
            const phone = document.getElementById("phone").value.trim();
            const address = document.getElementById("address").value.trim();

            if (!name || !phone || !address) {
                alert("Please fill out all fields.");
                return;
            }

            const selectedItems = [];
            let totalPrice = 0;

            for (const key in menu) {
                if (menu[key].qty > 0) {
                    selectedItems.push(`${menu[key].name} x ${menu[key].qty}`);
                    totalPrice += menu[key].qty * menu[key].price;
                }
            }

            if (selectedItems.length === 0) {
                alert("Please select at least one item.");
                return;
            }

            try {
                const response = await fetch("submit_orders.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({
                        name,
                        phone,
                        address,
                        items: selectedItems.join(", "),
                        total_price: totalPrice
                    })
                });

                const data = await response.json();

                if (data.success && data.order_id) {
                    alert("✅ Order placed! Redirecting to payment...");
                    // Redirect to payment page
                    window.location.href = `payment.php?order_id=${data.order_id}`;
                } else {
                    alert("❌ Failed to place order.");
                }
            } catch (err) {
                console.error(err);
                alert("Server error. Please try again.");
            }
        }

        renderMenu();

        // Function to fetch orders from server
        async function fetchOrders() {
            try {
                const response = await fetch('admin/fetch_orders.php'); // adjust path if needed
                if (!response.ok) throw new Error('Network response was not ok');

                const orders = await response.json();

                // Render orders in table body with id="orderTable"
                const tbody = document.getElementById('orderTable');
                tbody.innerHTML = '';

                if (orders.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="8" style="text-align:center;">No orders yet</td></tr>';
                    return;
                }

                orders.forEach((order, index) => {
                    tbody.innerHTML += `
                <tr>
                    <td>${index + 1}</td>
                    <td>${order.customer_name}</td>
                    <td>${order.items}</td>
                    <td>${order.phone}</td>
                    <td>${order.address}</td>
                    <td>Pending</td>
                    <td>${order.order_time || ''}</td>
                    <td>${parseFloat(order.total_price).toFixed(2)} CFA</td>
                </tr>
            `;
                });
            } catch (error) {
                console.error('Error fetching orders:', error);
                alert('Failed to load orders.');
            }
        }

        // Call fetchOrders on page load
        window.addEventListener('DOMContentLoaded', fetchOrders);
    </script>

</body>

</html>