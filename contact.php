<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact Us - Divine Grace Restaurant</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #fffaf5;
        }

        .contact-section {
            display: flex;
            flex-wrap: wrap;
            padding: 60px 20px;
            max-width: 1200px;
            margin: auto;
            gap: 20px;
        }

        .contact-form {
            flex: 1;
            min-width: 300px;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .contact-form h2 {
            margin-bottom: 20px;
            color: #b03a2e;
        }

        .contact-form input,
        .contact-form textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 1rem;
        }

        .contact-form button {
            background-color: #b03a2e;
            color: #fff;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            transition: background 0.3s;
        }

        .contact-form button:hover {
            background-color: #922b21;
        }

        .map-container {
            flex: 1;
            min-width: 300px;
            border-radius: 10px;
            overflow: hidden;
            height: 450px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        iframe {
            width: 100%;
            height: 100%;
            border: 0;
        }

        @media (max-width: 768px) {
            .contact-section {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <div class="contact-section">
        <div class="contact-form">
            <h2>Contact Us</h2>
            <form id="contactForm">

                <input type="text" name="name" placeholder="Your Name" required>
                <input type="email" name="email" placeholder="Your Email" required>
                <input type="tel" name="phone" placeholder="Your Phone Number">
                <textarea name="message" rows="6" placeholder="Your Message" required></textarea>
                <button type="submit">Send Message</button>
            </form>
        </div>

        <div class="map-container">
            <!-- Replace the src link below with your actual location -->
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3979.9313734699914!2d7.495853515265764!3d5.524621535372049!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNcKwMzEnMjguNiJOIDfCsDI5JzM0LjMiRQ!5e0!3m2!1sen!2sng!4v1616161616161"
                allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
    <script>
        document.getElementById("contactForm").addEventListener("submit", async function(e) {
            e.preventDefault();

            const form = e.target;
            const formData = new FormData(form);

            const res = await fetch("contact_submit.php", {
                method: "POST",
                body: formData
            });

            const data = await res.json();

            if (data.success) {
                alert("✅ Your message has been sent!");
                form.reset();
            } else {
                alert("❌ " + (data.message || "Something went wrong."));
            }
        });
    </script>

</body>

</html>