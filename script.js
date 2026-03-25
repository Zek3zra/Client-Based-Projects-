// Smooth Scrolling for Navigation
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const targetId = this.getAttribute('href');
        if (targetId === "#") return;
        
        const targetElement = document.querySelector(targetId);
        if (targetElement) {
            targetElement.scrollIntoView({
                behavior: 'smooth'
            });
        }
    });
});

// Automatic Fade Carousel Logic
let slideIndex = 0;
const slides = document.querySelectorAll(".carousel-slide");

function showNextSlide() {
    if (slides.length === 0) return;
    
    // Remove active class from current slide
    slides[slideIndex].classList.remove("active");
    
    // Move to next slide, loop back to 0 if at the end
    slideIndex = (slideIndex + 1) % slides.length;
    
    // Add active class to new slide
    slides[slideIndex].classList.add("active");
}

// Start auto-fading every 5 seconds if slides exist
if(slides.length > 0) {
    setInterval(showNextSlide, 5000);
}

// --- ACTUAL WORKING MOBILE MENU LOGIC ---
const mobileBtn = document.getElementById('mobile-btn');
const navLinks = document.querySelector('.nav-links');

if(mobileBtn) {
    // Open/Close menu when clicking the hamburger
    mobileBtn.addEventListener('click', () => {
        navLinks.classList.toggle('active');
    });
}

// Close the mobile menu automatically when a link is clicked
document.querySelectorAll('.nav-links a').forEach(link => {
    link.addEventListener('click', () => {
        navLinks.classList.remove('active');
    });
});