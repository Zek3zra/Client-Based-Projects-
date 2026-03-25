<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adrianos | Where Passion Meets Flavour</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body>

    <header class="header-wrapper">
        <nav class="navbar">
            <div class="container nav-content">
                <a href="#home" class="logo-link">
                    <img src="pics/logoadri.png" alt="Adrianos Logo" class="logo-img">
                </a>
                
                <div class="nav-links">
                    <a href="#home">Home</a>
                    <a href="#experience">The Experience</a>
                    <a href="#menu">Menu</a>
                    <a href="#branches">Branches</a>
                </div>
                <button class="mobile-menu-btn" id="mobile-btn">☰</button>
            </div>
        </nav>
    </header>

    <section id="home" class="hero-carousel">
        <div class="carousel-slide active">
            <img src="pics/4.jpg" alt="Cozy Cafe Interior">
        </div>
        <div class="carousel-slide">
            <img src="pics/1 (1).jpg" alt="Pouring Coffee">
        </div>
        <div class="carousel-slide">
            <img src="pics/13.png" alt="Delicious Meals">
        </div>
         <div class="carousel-slide">
            <img src="pics/2.jpg" alt="Delicious Meals">
        </div>
         <div class="carousel-slide">
            <img src="pics/10.jpg" alt="Delicious Meals">
        </div>
         <div class="carousel-slide">
            <img src="pics/7.jpg" alt="Delicious Meals">
        </div>
         <div class="carousel-slide">
            <img src="pics/17.png" alt="Delicious Meals">
        </div>

        <div class="hero-overlay"></div>

        <div class="container hero-content">
            <h2>Where passion meets <span>flavour.</span></h2>
            <p>Your daily dose of comfort. Whether you're craving a premium cold brew, a refreshing fruit tea, or a hearty rice meal, there's a seat for you here.</p>
            <a href="#menu" class="btn-primary">Explore Menu</a>
        </div>
    </section>

   <section id="experience" class="experience bg-light">
        <div class="container">
            <div class="text-center mb-large">
                <h3>The Adrianos Experience</h3>
                <p>More than just a coffee shop.</p>
            </div>
            <div class="grid-3 text-center">
                <div class="feature-box">
                    <div class="feature-icon">
                        <img src="pics/10.jpg" alt="Premium Brews">
                    </div>
                    <h4>Premium Brews</h4>
                    <p>From classic hot Americanos to our signature Adz Latte and Premium Cold Brews.</p>
                </div>
                <div class="feature-box">
                    <div class="feature-icon">
                        <img src="pics/food.png" alt="Hearty Meals">
                    </div>
                    <h4>Hearty Meals</h4>
                    <p>Craving more than coffee? We serve delicious rice meals, burgers, and shawarma wraps.</p>
                </div>
                <div class="feature-box">
                    <div class="feature-icon">
                        <img src="pics/plaec.png" alt="Cozy Ambiance">
                    </div>
                    <h4>Cozy Ambiance</h4>
                    <p>Comfortable seating and a warm atmosphere perfect for catching up or winding down.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="menu" class="menu-preview">
        <div class="container">
            <div class="text-center mb-large">
                <h3>A Sneak Peek</h3>
                <p>Crafted with passion, poured with love.</p>
            </div>
            <div class="grid-3">
                <div class="card">
                    <img src="pics/10.jpg" alt="Coffee" class="card-img">
                    <div class="card-content">
                        <h4>Espresso & Cold Brew</h4>
                        <p class="menu-desc">Handcrafted to perfection to jumpstart your day.</p>
                        <ul class="no-price-list">
                            <li>Spanish Latte</li>
                            <li>Biscoff Latte</li>
                            <li>Adz Latte (Barista's Brew)</li>
                        </ul>
                    </div>
                </div>
                <div class="card">
                    <img src="pics/refresher.png" alt="Refreshers" class="card-img">
                    <div class="card-content">
                        <h4>Refreshers & Milk Based</h4>
                        <p class="menu-desc">Cool down with our refreshing, creamy alternatives.</p>
                        <ul class="no-price-list">
                            <li>Strawberry Matcha Milk</li>
                            <li>Mixed Berries Fruit Tea</li>
                            <li>Thai Milk Tea</li>
                        </ul>
                    </div>
                </div>
                <div class="card">
                    <img src="pics/meal.png" alt="Food & Meals" class="card-img">
                    <div class="card-content">
                        <h4>Savory Bites & Meals</h4>
                        <p class="menu-desc">Satisfying starters and hearty meals to pair with your drink.</p>
                        <ul class="no-price-list">
                            <li>Burger Steak w/ Rice</li>
                            <li>Beef Shawarma Wrap</li>
                            <li>Nacho Fries</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="branches" class="branches bg-light">
        <div class="container">
            <div class="text-center mb-large">
                <h3>Our Branches</h3>
                <p>Find your nearest cozy corner.</p>
            </div>
            <div class="grid-branches">
                
                <div class="branch-card">
                    <img src="pics/main.png" alt="Adrianos La Carlota" class="branch-img">
                    <div class="branch-info">
                        <h4>La Carlota (Main)</h4>
                        <p class="branch-address"> Burgos Street, Brgy 3 Poblacion</p>
                        <p class="branch-address" style="font-size: 0.9rem;">(In front of McDonalds Drive Thru)</p>
                        <a href="https://maps.app.goo.gl/CyZTCZY9pC6emD1JA" target="_blank" class="btn-outline">Get Directions</a>
                    </div>
                </div>

                <div class="branch-card">
                    <img src="pics/1 (1).jpg" alt="Adrianos Branch 2" class="branch-img">
                    <div class="branch-info">
                        <h4>La Carlota Branch</h4>
                        <p class="branch-address"> People's Park, La Carlota</p>
                        <p class="branch-address" style="font-size: 0.9rem;">(Food Truck)</p>
                        <a href="https://maps.app.goo.gl/sUEC4N9e5AK19FFV9" target="_blank" class="btn-outline">Get Directions</a>
                    </div>
                </div>

                <div class="branch-card">
                    <img src="pics/ponte.jpg" alt="Adrianos Branch 3" class="branch-img">
                    <div class="branch-info">
                        <h4>Pontevedra Branch</h4>
                        <p class="branch-address"> Reclemation Area</p>
                        <p class="branch-address" style="font-size: 0.9rem;">(Food Truck)</p>
                        <a href="https://maps.app.goo.gl/PsYJAWX5unFkK8a89" target="_blank" class="btn-outline">Get Directions</a>
                    </div>
                </div>

                <div class="branch-card">
                    <img src="pics/bacolod.jpg" alt="Adrianos Branch 4" class="branch-img">
                    <div class="branch-info">
                        <h4>Bacolod Branch</h4>
                        <p class="branch-address"> Door #4 Villa Angela Hi-Strip 6</p>
                        <p class="branch-address" style="font-size: 0.9rem;">(Infront of Quan)</p>
                        <a href="https://maps.app.goo.gl/THSTh1VrocgSThGW9" target="_blank" class="btn-outline">Get Directions</a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <footer class="enhanced-footer">
        <div class="container footer-grid">
            <div class="footer-brand">
                <a href="#home">
                    <img src="pics/whitelogo.png" alt="Adrianos Logo" class="footer-logo-img">
                </a>
                <p style="margin-top: 15px;">Where passion meets flavour. Your daily dose of comfort right in the heart of La Carlota.</p>
            </div>
            <div class="footer-links">
                <h4>Quick Links</h4>
                <a href="#home">Home</a>
                <a href="#experience">The Experience</a>
                <a href="#menu">Menu</a>
                <a href="#branches">Branches</a>
            </div>
            <div class="footer-contact">
                <h4>Contact Us</h4>
                <p>📍 Burgos St, Brgy 3 Poblacion</p>
                <p>✉️ hello@adrianos.com</p>
                <p>📞 +63 912 345 6789</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date("Y"); ?> Adrianos. All rights reserved.</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>