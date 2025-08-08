<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pay with Mobile Money</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
            background: #f4f4f4;
        }

        form {
            background: white;
            padding: 20px;
            max-width: 400px;
            margin: auto;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        label,
        select,
        input {
            display: block;
            margin: 15px 0;
            width: 100%;
        }

        button {
            padding: 10px;
            background-color: #b03a2e;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }
    </style>
</head>

<body>

    <form id="paymentForm">
        <h2>Mobile Money Payment</h2>

        <label for="network">Choose Network</label>
        <select id="network" required>
            <option value="">Select</option>
            <option value="mtn">MTN Mobile Money</option>
            <option value="orange">Orange Money</option>
        </select>

        <label for="phone">Phone Number</label>
        <input type="tel" id="phone" placeholder="e.g. 670123456" required />

        <label for="amount">Amount (CFA)</label>
        <input type="number" id="amount" placeholder="e.g. 5000" required />

        <button type="submit">Pay Now</button>
    </form>

    <script>
        document.getElementById('paymentForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const network = document.getElementById('network').value;
            const phone = document.getElementById('phone').value;
            const amount = document.getElementById('amount').value;

            // Corrected alert using template literals (backticks)
            alert(`Simulated payment request to ${network} for ${amount} CFA from ${phone}`);

            // Example: use fetch() to send to server endpoint
            /*
            fetch('payment.php', {
              method: 'POST',
              headers: { 'Content-Type': 'application/json' },
              body: JSON.stringify({ network, phone, amount })
            })
            .then(res => res.json())
            .then(data => {
              alert(data.message);
            });
            */
        });
    </script>

</body>

</html>