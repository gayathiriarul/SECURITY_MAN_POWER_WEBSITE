<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SECURITY MAN POWER</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">

  <!-- Font Awesome Icons -->
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

  <!-- External CSS -->
  <link rel="stylesheet" href="madhu.css">
</head>
<style>
  html{
      scroll-behavior: smooth;
  } 

    /* Smooth scrolling */
    html {
      scroll-behavior: smooth;
    }

  
    

    /* Fixed Header/Navbar */
    .header {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      z-index: 1000;
    }

    .navbar {
      background: #100f11;
      color: white;
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }

    .navbar a {
      color: white;
      margin: 0 15px;
      text-decoration: none;
      font-weight: 600;
    }

    .navbar a:hover {
      color: #FFD700;
    }

    /* Ensure sections stop neatly below header */
    section {
      scroll-margin-top: 100px; /* same as header height */
    }
  </style>
<body>
  

  <!-- HEADER -->
  <header class="header">
    <nav class="navbar">
      <div class="logo">
        <img src="secu logo" alt="Logo">
        <h1><span>Security Service</span></h1>
      </div>
      <div class="nav-links" id="navLinks">
        <a href="#home">Home</a>
        <a href="#about">About</a>
        <a href="#services">Services</a>
        <a href="#feedback">Feedback</a>
        <a href="#contact">Contact</a>
      </div>
    </nav>
  </header>

  <!-- HERO SECTION -->
  <section id="home" class="hero">
    <div class="hero-content">
      <div class="hero-badge">
        <i class="fas fa-shield-alt"></i> Professional Security Services
      </div>
      <h1>Your Safety Is Our <span class="highlight">Priority</span></h1>
      <p>We provide highly trained and professional security guards for industries, offices, apartments, residences, and events across India.</p>
      <div class="hero-buttons">
        <a href="#contact" class="btn-primary">Get Started <i class="fas fa-arrow-right"></i></a>
        <a href="#services" class="btn-outline">Explore Services</a>
      </div>
    </div>
  </section>

  <!-- ABOUT SECTION -->
  <section id="about">
    <h2 class="section-title">About </h2>
    
    <p class="section-sub">Trusted Provider of Professional Security Personnel</p>
    <div class="about-text">
      <p>Security Man Power specializes in industrial, corporate, residential, and event security services. Our mission is to protect people and property by providing reliable, disciplined, and professionally trained security guards.</p>
      <p><strong>Vision:</strong> To be India’s most trusted security partner.<br>
         <strong>Values:</strong> Integrity, Discipline, Professionalism, 24/7 Commitment.</p>
    </div>
    <div class="about-stats">
      <div><div class="stat-number">500+</div><p>Professional Guards</p></div>
      <div><div class="stat-number">150+</div><p>Happy Clients</p></div>
      <div><div class="stat-number">24/7</div><p>Support</p></div>
      <div><div class="stat-number">10+</div><p>Years Experience</p></div>
    </div>
  </section>

  <!-- SERVICES SECTION -->
  <section id="services">
  <h2 class="section-title">Our <span class="highlight">Services</span></h2>
  <div class="services-grid">

    <div class="service-card">
      <img src="indus.jpg" alt="Industrial Security">
      <h3>Industrial Security</h3>
      <p>Security services for factories and warehouses.</p>
    </div>

    <div class="service-card">
      <img src="corp.jpg" alt="Corporate Security">
      <h3>Corporate Security</h3>
      <p>Professional security for offices and organizations.</p>
    </div>

    <div class="service-card">
      <img src="residentiall-security-services.jpg" alt="Residential Security">
      <h3>Residential Security</h3>
      <p>Security solutions for apartments and villas.</p>
    </div>

    <div class="service-card">
      <img src="event.jpg" alt="Event Security">
      <h3>Event Security</h3>
      <p>Security management for events and conferences.</p>
    </div>

  </div>
</section>


  

  <!-- FEEDBACK / TESTIMONIALS -->
  <section id="feedback">
    <h2 class="section-title">Client <span class="highlight">Feedback</span></h2>
    <p class="section-sub">We are proud to have satisfied thousands of clients</p>
    <div class="feedback-grid">
      <div class="feedback-card">
        <p>"Security Man Power provided excellent guards for our factory. Professional, disciplined, and reliable!"</p>
        <h4>- Rajesh, Industrial Client</h4>
      </div>
      <div class="feedback-card">
        <p>"Our corporate office feels safe and secure thanks to their trained personnel. Highly recommended."</p>
        <h4>- Priya, Corporate Client</h4>
      </div>
      <div class="feedback-card">
        <p>"During our wedding event, their team managed everything smoothly. Guests felt safe and comfortable."</p>
        <h4>- Anil, Event Client</h4>
      </div>
    </div>
  </section>

  <!-- CONTACT SECTION -->
  <section id="contact">
    <h2 class="section-title">Let's <span class="highlight">Connect</span></h2>
    <form id="contactForm">
      <input type="text" id="name" placeholder="Full Name *" required>
      <input type="email" id="email" placeholder="Business Email *" required>
      <input type="text" id="phone" placeholder="Phone Number">
      <textarea id="message" rows="5" placeholder="Tell us about your requirements..." required></textarea>
      <button type="submit">Send Message <i class="fas fa-paper-plane"></i></button>
      <p id="formFeedback"></p>
    </form>
    <script>
document.getElementById("contactForm").addEventListener("submit", function (e) {
    e.preventDefault();

    const name = document.getElementById("name").value;
    const email = document.getElementById("email").value;
    const phone = document.getElementById("phone").value;
    const message = document.getElementById("message").value;

    const whatsappMessage =
        `New Enquiry:%0A%0A` +
        `Full Name: ${name}%0A` +
        `Business Email: ${email}%0A` +
        `Phone Number: ${phone}%0A` +
        `Requirements: ${message}`;

    const whatsappURL =
        `https://wa.me/918523994814?text=${whatsappMessage}`;

    window.open(whatsappURL, "_blank");

    document.getElementById("formFeedback").innerText =
        "Redirecting to WhatsApp...";
});
</script>
  </section>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="footer-box">
      <h3>SECURITY MAN POWER</h3>
      <p>Providing reliable and professional security services for industries, corporate offices, residential communities, and events across India.</p>
    </div>
    <div class="footer-box">
      <h4>Our Services</h4>
      <a href="#">Industrial Security</a>
      <a href="#">Corporate Security</a>
      <a href="#">Residential Security</a>
      <a href="#">Event Security</a>
    </div>
    <div class="footer-box">
      <h4>Contact Us</h4>
      <p><i class="fas fa-map-marker-alt"></i> Hosur, Tamil Nadu, India</p>
      <p><i class="fas fa-phone"></i> +91 98765 43210</p>
      <p><i class="fas fa-envelope"></i> info@securitymanpower.com</p>
      <!-- WhatsApp Integration -->
<a href="https://wa.me/919876543210" target="_blank" class="footer-whatsapp">
    <img src="whatsapp" alt="WhatsApp">
  </a>

    </div>
    
    <div class="footer-bottom">© 2026 SECURITY MAN POWER | All Rights Reserved</div>
  </footer>

  <!-- JAVASCRIPT -->
  <script>
    const menuToggle = document.getElementById("menuToggle");
    const navLinks = document.getElementById("navLinks");
    menuToggle.addEventListener("click", () => {
      navLinks.classList.toggle("active");
    });

    const form = document.getElementById("contactForm");
    const feedback = document.getElementById("formFeedback");
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      const name = document.getElementById("name").value.trim();
      const email = document.getElementById("email").value.trim();
      const message = document.getElementById("message").value.trim();
      if (name === "" || email === "" || message === "") {
        feedback.innerHTML = "Please fill all required fields.";
        feedback.style.color = "red";
        return;
      }
      feedback.innerHTML = "Thank you! Our team will contact you soon.";
      feedback.style.color = "green";
      form.reset();
    });
  </script>
</body>
</html>
