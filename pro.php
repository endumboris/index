<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF‑8">
    <meta name="viewport" content="width=device‑width, initial-scale=1.0">
    <title>Divine Grace Restaurant</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-cream text-gray-800">

    <header class="bg-red-800 text-white shadow">
        <div class="container mx-auto flex justify-between items-center p-4">
            <div class="flex items-center space-x-2 text-xl font-bold text-white-800">
                <i class="fas fa-utensils"></i>
                <span>Divine Grace Restaurant</span>
            </div>

            <nav id="nav-links" class="space-x-4 hidden md:flex">
                <a href="index.php" class="hover:underline">Home</a>
                <a href="contact.php" class="hover:underline">Contact</a>
                <a href="#about" class="hover:underline">About</a>
                <a href="order.php" class="hover:underline">Order</a>
                <a href="rev.php" class="hover:underline">Reservation</a>
            </nav>
            <button class="md:hidden" onclick="toggleMenu()">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </header>

    <section class="home bg-red-100 py-20 text-center relative">
        <div class="container mx-auto px-4">
            <h1 class="text-4xl md:text-5xl font-bold animate-fadeIn">Welcome to Divine Grace Restaurant</h1>
            <p class="mt-6 text-lg md:text-xl animate-fadeIn delay-200">
                Delicious moments await you—savor divine flavors from our kitchen to your heart.
            </p>
            <a href="#menu" class="mt-8 inline-block bg-red-800 text-white py-3 px-6 rounded-full hover:bg-red-900">View Menu</a>
            <div class="absolute bottom-10 w-full text-center">
                <button onclick="scrollToMenu()" class="text-red-800 text-4xl animate-bounce"><i class="fas fa-chevron-down"></i></button>
            </div>
        </div>
    </section>

    <section id="menu" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-semibold mb-8 text-center">Our Menu</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- menu item -->
                <div class="group bg-gray-50 rounded-lg overflow-hidden shadow hover:shadow-lg transition">
                    <div class="relative">
                        <img src="./img/burger.jpg" alt="Burger" class="w-full h-48 object-cover group-hover:scale-105 transition duration-300">
                        <span class="absolute top-2 right-2 bg-red-800 text-white p-2 rounded-full"><i class="fas fa-utensils"></i></span>
                    </div>
                    <div class="p-4">
                        <h3 class="text-xl font-semibold">Delicious Burger</h3>
                        <p class="text-red-800 font-bold mt-2">FCFA 5000</p>
                        <p class="text-gray-600 mt-1 uppercase text-sm">Fast Food</p>
                        <a href="order.php?item=delicious%20burger" class="mt-4 inline-block bg-red-800 text-white py-2 px-4 rounded hover:bg-red-900">Order Now</a>
                    </div>
                </div>


                <div class="group bg-gray-50 rounded-lg overflow-hidden shadow hover:shadow-lg transition">
                    <div class="relative">
                        <img src="./img/babecue.jpg" alt="babecue" class="w-full h-48 object-cover group-hover:scale-105 transition duration-300">
                        <span class="absolute top-2 right-2 bg-red-800 text-white p-2 rounded-full"><i class="fas fa-utensils"></i></span>
                    </div>
                    <div class="p-4">
                        <h3 class="text-xl font-semibold">Babecue</h3>
                        <p class="text-red-800 font-bold mt-2">FCFA 3000</p>
                        <p class="text-gray-600 mt-1 uppercase text-sm">Italian</p>
                        <a href="order.php?item=babecue" class="mt-4 inline-block bg-red-800 text-white py-2 px-4 rounded hover:bg-red-900">Order Now</a>
                    </div>
                </div>

                <div class="group bg-gray-50 rounded-lg overflow-hidden shadow hover:shadow-lg transition">
                    <div class="relative">
                        <img src="./img/fruit juice.jpg" alt="fruit juice" class="w-full h-48 object-cover group-hover:scale-105 transition duration-300">
                        <span class="absolute top-2 right-2 bg-red-800 text-white p-2 rounded-full"><i class="fas fa-utensils"></i></span>
                    </div>
                    <div class="p-4">
                        <h3 class="text-xl font-semibold">Fruit Juice</h3>
                        <p class="text-red-800 font-bold mt-2">FCFA 3000</p>
                        <p class="text-gray-600 mt-1 uppercase text-sm">Italian</p>
                        <a href="order.php?item=fruit%20juice" class="mt-4 inline-block bg-red-800 text-white py-2 px-4 rounded hover:bg-red-900">Order Now</a>
                    </div>
                </div>

                <div class="group bg-gray-50 rounded-lg overflow-hidden shadow hover:shadow-lg transition">
                    <div class="relative">
                        <img src="./img/chick.jpg" alt="chick" class="w-full h-48 object-cover group-hover:scale-105 transition duration-300">
                        <span class="absolute top-2 right-2 bg-red-800 text-white p-2 rounded-full"><i class="fas fa-utensils"></i></span>
                    </div>
                    <div class="p-4">
                        <h3 class="text-xl font-semibold">Chicken</h3>
                        <p class="text-red-800 font-bold mt-2">FCFA 5000</p>
                        <p class="text-gray-600 mt-1 uppercase text-sm">Italian</p>
                        <a href="order.php?item=chick" class="mt-4 inline-block bg-red-800 text-white py-2 px-4 rounded hover:bg-red-900">Order Now</a>
                    </div>
                </div>

                <div class="group bg-gray-50 rounded-lg overflow-hidden shadow hover:shadow-lg transition">
                    <div class="relative">
                        <img src="./img/roast fish.jpg" alt="roast fish" class="w-full h-48 object-cover group-hover:scale-105 transition duration-300">
                        <span class="absolute top-2 right-2 bg-red-800 text-white p-2 rounded-full"><i class="fas fa-utensils"></i></span>
                    </div>
                    <div class="p-4">
                        <h3 class="text-xl font-semibold">Roast Fish</h3>
                        <p class="text-red-800 font-bold mt-2">FCFA 3000</p>
                        <p class="text-gray-600 mt-1 uppercase text-sm">cam traditional</p>
                        <a href="order.php?item=roast%20fish" class="mt-4 inline-block bg-red-800 text-white py-2 px-4 rounded hover:bg-red-900">Order Now</a>
                    </div>
                </div>


                <div class="group bg-gray-50 rounded-lg overflow-hidden shadow hover:shadow-lg transition">
                    <div class="relative">
                        <img src="./img/ndole.jpg" alt="ndole" class="w-full h-48 object-cover group-hover:scale-105 transition duration-300">
                        <span class="absolute top-2 right-2 bg-red-800 text-white p-2 rounded-full"><i class="fas fa-utensils"></i></span>
                    </div>
                    <div class="p-4">
                        <h3 class="text-xl font-semibold">Ndole</h3>
                        <p class="text-red-800 font-bold mt-2">FCFA 2500</p>
                        <p class="text-gray-600 mt-1 uppercase text-sm">cam meal</p>
                        <a href="order.php?item=ndole" class="mt-4 inline-block bg-red-800 text-white py-2 px-4 rounded hover:bg-red-900">Order Now</a>
                    </div>
                </div>

                <div class="group bg-gray-50 rounded-lg overflow-hidden shadow hover:shadow-lg transition">
                    <div class="relative">
                        <img src="./img/rice.jpg" alt="rice" class="w-full h-48 object-cover group-hover:scale-105 transition duration-300">
                        <span class="absolute top-2 right-2 bg-red-800 text-white p-2 rounded-full"><i class="fas fa-utensils"></i></span>
                    </div>
                    <div class="p-4">
                        <h3 class="text-xl font-semibold">Rice</h3>
                        <p class="text-red-800 font-bold mt-2">FCFA 2500</p>
                        <p class="text-gray-600 mt-1 uppercase text-sm">cam meal</p>
                        <a href="order.php?item=rice" class="mt-4 inline-block bg-red-800 text-white py-2 px-4 rounded hover:bg-red-900">Order Now</a>
                    </div>
                </div>

                <div class="group bg-gray-50 rounded-lg overflow-hidden shadow hover:shadow-lg transition">
                    <div class="relative">
                        <img src="./img/wine.jpg" alt="wine" class="w-full h-48 object-cover group-hover:scale-105 transition duration-300">
                        <span class="absolute top-2 right-2 bg-red-800 text-white p-2 rounded-full"><i class="fas fa-utensils"></i></span>
                    </div>
                    <div class="p-4">
                        <h3 class="text-xl font-semibold">Whine</h3>
                        <p class="text-red-800 font-bold mt-2">FCFA 2500</p>
                        <p class="text-gray-600 mt-1 uppercase text-sm">Fresh Whine</p>
                        <a href="order.php?item=wine" class="mt-4 inline-block bg-red-800 text-white py-2 px-4 rounded hover:bg-red-900">Order Now</a>
                    </div>
                </div>

                <div class="group bg-gray-50 rounded-lg overflow-hidden shadow hover:shadow-lg transition">
                    <div class="relative">
                        <img src="https://previews.123rf.com/images/rawpixel/rawpixel1812/rawpixel181201127/113085771-fried-mushroom-filling-for-quesadillas-food-photography-recipe-idea.jpg" alt="fried mushroom" class="w-full h-48 object-cover group-hover:scale-105 transition duration-300">
                        <span class="absolute top-2 right-2 bg-red-800 text-white p-2 rounded-full"><i class="fas fa-utensils"></i></span>
                    </div>
                    <div class="p-4">
                        <h3 class="text-xl font-semibold">Fried Mushroom</h3>
                        <p class="text-red-800 font-bold mt-2">FCFA 300</p>
                        <p class="text-gray-600 mt-1 uppercase text-sm">tasty</p>
                        <a href="order.php?item=fried%20mushroom" class="mt-4 inline-block bg-red-800 text-white py-2 px-4 rounded hover:bg-red-900">Order Now</a>
                    </div>
                </div>


                <!-- Repeat for other items -->
            </div>
        </div>
    </section>

    <section id="about" class="py-16 bg-cream">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold text-red-800 mb-12">About Us</h2>
            <div class="grid gap-8 grid-cols-1 md:grid-cols-2 lg:grid-cols-4">
                <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                    <div class="text-red-800 text-4xl mb-4"><i class="fas fa-utensils"></i></div>
                    <h3 class="text-xl font-semibold mb-2">Our Passion</h3>
                    <p>Where flavor meets grace—creating memorable experiences one dish at a time.</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                    <div class="text-red-800 text-4xl mb-4"><i class="fas fa-history"></i></div>
                    <h3 class="text-xl font-semibold mb-2">Our Story</h3>
                    <p>Rooted in tradition and innovation, united through food and community.</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                    <div class="text-red-800 text-4xl mb-4"><i class="fas fa-handshake"></i></div>
                    <h3 class="text-xl font-semibold mb-2">Our Promise</h3>
                    <p>Quality ingredients, handcrafted recipes, and heartfelt hospitality.</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                    <div class="text-red-800 text-4xl mb-4"><i class="fas fa-users"></i></div>
                    <h3 class="text-xl font-semibold mb-2">Join Our Table</h3>
                    <p>You’re welcome here—savor joy, laughter, and divine flavors with loved ones.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="py-16 bg-white">
        <div class="container mx-auto px-4 md:flex md:gap-8">
            <div class="md:flex-1 mb-8 md:mb-0">
                <h2 class="text-2xl font-bold text-red-800 mb-4">Contact Us</h2>
                <form action="contact_submit.php" method="post" class="space-y-4">
                    <input type="text" name="name" placeholder="Your Name" required class="w-full p-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-red-400">
                    <input type="email" name="email" placeholder="Your Email" required class="w-full p-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-red-400">
                    <input type="tel" name="phone" placeholder="Your Phone Number" class="w-full p-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-red-400">
                    <textarea name="message" rows="5" placeholder="Your Message" required class="w-full p-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-red-400"></textarea>
                    <button type="submit" class="bg-red-800 text-white py-3 px-6 rounded hover:bg-red-900 transition">Send Message</button>
                </form>
            </div>
            <div class="md:flex-1">
                <h2 class="text-2xl font-bold text-red-800 mb-4">Our Location</h2>
                <div class="w-full h-64 bg-gray-200 rounded-lg overflow-hidden">

                    <iframe
                        class="w-full h-full"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3979.894080543407!2d9.692638973603136!3d4.0420320959317095!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x106113388dce95e1%3A0x1ced7ed779790ede!2sDIVINE%20GRACE%20CATERING%20SERVICE!5e0!3m2!1sen!2scm!4v1752527153927!5m2!1sen!2scm"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>

                </div>
            </div>
    </section>

    <footer class="bg-red-800 text-white py-8">
        <div class="container mx-auto px-4 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <h3 class="text-xl font-semibold mb-4">Divine Grace Restaurant</h3>
                <p>Serving you a taste of heaven with every dish. Passionate about great food and exceptional hospitality.</p>
            </div>
            <div>
                <h3 class="text-xl font-semibold mb-4">Quick Links</h3>
                <nav class="space-y-2">
                    <a href="#" class="hover:underline">Home</a>
                    <a href="#" class="hover:underline">About</a>
                    <a href="#" class="hover:underline">Menu</a>
                    <a href="#" class="hover:underline">Contact</a>
                    <a href="#" class="hover:underline">Reservation</a>
                </nav>
            </div>
            <div>
                <h3 class="text-xl font-semibold mb-4">Contact</h3>
                <p>Bali Serena Hotel, Douala</p>
                <p>Email: info@divinegracerestaurant.com</p>
                <p>Phone: +237 678603325</p>
                <div class="flex space-x-4 mt-4">
                    <a href="#" class="hover:text-gray-300"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="hover:text-gray-300"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="hover:text-gray-300"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="hover:text-gray-300"><i class="fab fa-whatsapp"></i></a>
                    <a href="#" class="hover:text-gray-300"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
        <div class="text-center mt-8">&copy; 2025 Divine Grace Restaurant. All Rights Reserved.</div>
    </footer>

    <script>
        function toggleMenu() {
            const nav = document.getElementById('nav-links');
            nav.classList.toggle('hidden');
        }

        function scrollToMenu() {
            document.getElementById('menu').scrollIntoView({
                behavior: 'smooth'
            });
        }
    </script>
</body>

</html>