<?php
session_start();

// This logic determines what the main button in the header shows
if (!isset($_SESSION['email'])) {
    // If not logged in
    $header_button_text = 'Register Now';
    $header_button_link = 'signup.php';
} else {
    // If logged in
    $header_button_text = 'My Profile';
    $header_button_link = 'profile.php';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>

<script async src="https://www.googletagmanager.com/gtag/js?id=G-YBDL7HG7JM"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-YBDL7HG7JM');
</script>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0 , user-scalable= no ">
    <title>SRiSHTi2k25 - Welcome</title>
    <link rel="icon" sizes="32x32" href="./assets/SRiSHTi-logo.png">
    
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Jura:wght@300..700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dela+Gothic+One&display=swap" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <link
    href="https://fonts.googleapis.com/css2?family=Syne:wght@400..800&display=swap"
    rel="stylesheet"
  />
    <link href="https://fonts.googleapis.com/css2?family=Bangers&family=Righteous&family=Orbitron:wght@400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./landing.css">
    <script src="./landing.js"></script>
    <script>
        function toggleMenu() {
            document.getElementById('mobileMenu').classList.toggle('open');
        }
    </script>

    

</head> 

<body>
    <!-- Header Navigation -->

<header class="header">
  <div class="left-mobile">
    <a href="<?php echo $header_button_link; ?>" class="cta-btn mobile-only"><?php echo $header_button_text; ?></a>
  </div>

  
    <div class="brand desktop-only">
      <a href="https://www.psgtech.edu/" ><img class="logo" src="./assets/psg_logo.png" /></a>
      <a href="https://www.ieee.org/" ><img class="logo" src="./assets/ieee_logo.png" /></a>
      <a href="https://www.psgtech.edu/dept/ece/ieee/" ><img class="logo" src="./assets/ieee_logo_sc.png" /></a>
    </div>

    <ul class="nav-links desktop-only">
        <li><a href="home.php">Home</a></li>
      <li><a href="events.php">Events</a></li>
      <li><a href="./workshop.php#workshop">Workshop</a></li>
      <li><a href="./workshop.php#paperpresentation">Paper Presentation</a></li>
      <li><a href="./workshop.php#flagship">Flagship</a></li>
      <li><a href="#contact">Contact</a></li>
     <li><a href="https://3d-test-sepia.vercel.app/">Campus Map</a></li>

    </ul>
  

  <div class="right-controls">
    <a href="<?php echo $header_button_link; ?>" class="cta-btn desktop-only"><?php echo $header_button_text; ?></a>
    <a href="https://www.psgtech.edu/" ><img class="logo mobile-only" src="./assets/psg_logo.png" /></a>
      <a href="https://www.ieee.org/" ><img class="logo mobile-only" src="./assets/ieee_logo.png" /></a>
      <a href="https://www.psgtech.edu/dept/ece/ieee/" ><img class="logo mobile-only" src="./assets/ieee_logo_sc.png" /></a>    
    <button class="hamburger" onclick="toggleMenu()">Menu&nbsp;&nbsp;☰</button>
  </div>

  <div class="mobile-menu" id="mobileMenu">
    <div class="brand brand-mobile">
      <img class="logo" src="./assets/psg_logo.png" />
      <img class="logo" src="./assets/ieee_logo.png" />
      <img class="logo" src="./assets/ieee_logo_sc.png" />
    </div>
    <ul class="nav-links-mobile">
        <li><a href="#events" onclick="toggleMenu()">Home</a></li>
        <li><a href="events.php#tech-events" onclick="toggleMenu()">Events</a></li>
        <li><a href="workshop.php#worshop" onclick="toggleMenu()">Workshop</a></li>
        <li><a href="workshop.php#paperpresentation" onclick="toggleMenu()">Paper Presentation</a></li>
        <li><a href="workshop.php#flagship" onclick="toggleMenu()">Flagship</a></li>
        <li><a href="#contact" onclick="toggleMenu()">Contact</a></li>
        <li><a href="https://3d-test-sepia.vercel.app/" onclick="toggleMenu()">Campus Map</a></li>

    </ul>
  </div>
</header>



    <!-- Main Content Section -->
    <main class="main-content">
        <div class="welcome-section">
            
            <img id="mainlogo" src="./assets/sristi.png">
            <p class="ieee_offl"  >
             IEEE STUDENTS CHAPTER <span>12951</span></p>
        </div>

        <div class="date-card">
            <div class="month">October</div>
            <div class="dates">11 & 12</div>
        </div>

        <div class="timr">
          <h1 style="  padding: 2rem; font-size: clamp(4vh , 2rem , 6vh); font-family: 'Dela Gothic One', sans-serif;"> Countdown </h1>
          <div class="countdown-wrapper">
    
            <div class="timer-container" id="timer">
                <div class="time-unit" data-unit="days">
                    <div class="time-card">
                        <span class="time-number" id="days">00</span>
                    </div>
                    <div class="time-label">DAYS</div>
                </div>
                
                <div class="separator">:</div>
                
                <div class="time-unit" data-unit="hours">
                    <div class="time-card">
                        <span class="time-number" id="hours">00</span>
                    </div>
                    <div class="time-label">HOURS</div>
                </div>
                                
                <div class="time-unit" data-unit="minutes">
                    <div class="time-card">
                        <span class="time-number" id="minutes">00</span>
                    </div>
                    <div class="time-label">MINUTES</div>
                </div>
                
                <div class="separator">:</div>
                
                <div class="time-unit" data-unit="seconds">
                    <div class="time-card">
                        <span class="time-number" id="seconds">00</span>
                    </div>
                    <div class="time-label">SECONDS</div>
                </div>
            </div>
        </div>
          
        </div>
        <!-- Stats Section -->
        
    </main>
    <div class="prize ff">
        <div class="prize-glow"></div>
        <div class="confetti-container" id="confettiContainer"></div>
        
        <p class="event-tag">[ SHRISTI 2K25 ]</p>
        
        <p class="prize-title">PRIZE POOL</p>
        
        <p class="prize-amount" id="prizeAmount">₹ 0</p>
    </div>
    <section id="workshops" ></section>
    <div  class="workscont">
        <p class="titl">Workshops</p>
        <div class="containr">
            <div class="cards-wrapper">
              <a href="workshop.php" class="card">
              <img src="assets\Workshop\AI_on_the_edge.jpg" alt="Workshop Name1" class="img" />
              <p class="nm">AI ON THE EDGE</p>
              </a>
              <a href="workshop.php" class="card">
              <img src="assets\Workshop\IOT.jpg" alt="Workshop Name1" class="img" />
              <p class="nm">INTERNET OF THINGS (IoT) – Hands-on Workshop on IoT for Beginners</p>
              </a>
              <a href="workshop.php" class="card">
              <img src="assets\Workshop\PLC&SCADA.jpeg" alt="Workshop Name1" class="img" />
              <p class="nm">Hands-On PLC and SCADA for Smart Control Systems</p>
              </a>
              <a href="workshop.php" class="card">
              <img src="assets\Workshop\Prompt_Engineering.jpeg" alt="Workshop Name1" class="img" />
              <p class="nm">“Prompt Engineering: Command the Future of AI”</p>
              </a>
              <a href="workshop.php" class="card">
              <img src="assets\Workshop\NanoVerse.jpeg" alt="Workshop Name1" class="img" />
              <p class="nm">NanoVerse: Engineering The Future</p>
              </a>
              <a href="workshop.php" class="card">
              <img src="assets\Workshop\MATLAB_Xplore.jpeg" alt="Workshop Name1" class="img" />
              <p class="nm">MATLAB Xplore: Learn, Apply, Achieve</p>
              </a>
              <a href="workshop.php" class="card">
              <img src="assets\Workshop\Edit_Smarter_with_Adobe.jpeg" alt="Workshop Name1" class="img" />
              <p class="nm">Edit Smarter with Adobe: Digital Media Basics</p>
              </a>
              <!--
              <a href="workshop.php" class="card">
              <img src="srishti_logo.png" alt="Workshop Name1" class="img" />
              <p class="nm">Workshop Name8</p>
              </a>
              <a href="workshop.php" class="card">
              <img src="srishti_logo.png" alt="Workshop Name1" class="img" />
              <p class="nm">Workshop Name9</p>
              </a>
              <a href="workshop.php" class="card">
              <img src="srishti_logo.png" alt="Workshop Name1" class="img" />
              <p class="nm">Workshop Name10</p>
              </a>-->
               
            </div>
        </div>
    </div>

    <p style="align-self: center;" class="titl">Explore Events</p>

    <div class="carousel-container">
        <div class="carousel" id="carousel">

                    
            <div class="cardd quiz active" onclick="location.href='events.php'">
                <img src="https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=400&h=300&fit=crop&crop=center" alt="Quiz">
                <div class="card-content">
                    <h2>TECHNICAL</h2>
                    <p>Challenge your mind daily</p>
                    <a href="events.php#tech-events">Explore ›</a>
                </div>
            </div>

            <div class="cardd bot next" onclick="location.href='events.php#nontech-events'">
                <img src="https://images.unsplash.com/photo-1485827404703-89b55fcc595e?w=400&h=300&fit=crop&crop=center" alt="Bot">
                <div class="card-content">
                    <h2>NON-TECHNICAL</h2>
                    <p>Smarter tools for smarter tasks</p>
                    <a href="./events.php#nontech-events">Explore ›</a>
                </div>
            </div>

            <div class="cardd coding hidden" onclick="location.href='events.php'">
                <img src="https://media.istockphoto.com/id/1316805164/photo/woman-play-3d-vr-game.webp?a=1&b=1&s=612x612&w=0&k=20&c=TLzAu-7ujfIqLBteUOkmVW9-JYY2TZgLDwk1bV0DQ24=" alt="Coding">
                <div class="card-content">
                    <h2>GAMING</h2>
                    <p>Logic, languages, and problem solving</p>
                    <a href="events.php">Explore ›</a>
                </div>
            </div>

            <div class="cardd design hidden" onclick="location.href='workshop.php'">
                <img src="https://images.unsplash.com/photo-1558655146-d09347e92766?w=400&h=300&fit=crop&crop=center" alt="Design">
                <div class="card-content">
                    <h2>WORKSHOP</h2>
                    <p>Creative visuals and innovation</p>
                    <a href="workshop.php">Explore ›</a>
                </div>
            </div>

            <div class="cardd gaming hidden" onclick="location.href='workshop.php#flagship'">
                <img src="https://images.unsplash.com/photo-1550745165-9bc0b252726f?w=400&h=300&fit=crop&crop=center" alt="Gaming">
                <div class="card-content">
                    <h2>FLAGSHIP</h2>
                    <p>Play. Compete. Win.</p>
                    <a href="workshop.php#flagship">Explore ›</a>
                </div>
            </div>

            <div class="cardd music hidden" onclick="location.href='workshop.php#paperpresentation'">
                <img src="assets\Workshop\ppr_pres.png" alt="Music">
                <div class="card-content">
                    <h2>PAPER-PRESENTATION</h2>
                    <p>Feel the rhythm and vibes</p>
                    <a href="workshop.php#paperpresentation">Explore ›</a>
                </div>
            </div>

            

            

            
        </div>

        <div class="navigation">
            <button class="nav-btn desktop-only " id="prevBtn">‹</button>
            <button class="nav-btn desktop-only" id="nextBtn">›</button>
            <p class="mobile-only" style="font-size:1.2rem ;color:#FFFFFF;">Swipe ⮕</p>         
        </div>

        <div class="dots" id="dots">
            <span class="dot active" data-slide="0"></span>
            <span class="dot" data-slide="1"></span>
            <span class="dot" data-slide="2"></span>
            <span class="dot" data-slide="3"></span>
            <span class="dot" data-slide="4"></span>
            <span class="dot" data-slide="5"></span>
            <span class="dot" data-slide="6"></span>
            <span class="dot" data-slide="7"></span>
        </div>
    </div>


<!-- IEEE Students Chapter Component -->
<div class="ieee-about-section">
 
    <div class="ieee-container">
        <div class="ieee-image-section">
            <div class="ieee-image-wrapper">
                <img class="ieee-image" src="./assets/psg.webp" alt="PSG College of Technology - IEEE Students Chapter">
            </div>
        </div>
        
        <div class="ieee-content-section">
            <p class="ieee-about-label">About</p>
            <h2 class="ieee-title ff">IEEE Students Chapter 12951</h2>
            <p class="ieee-description" id="ieeeDescription">
                <span class="ieee-highlight">IEEE SC 12951</span> at PSG College of Technology was initiated in <span class="ieee-year">1977</span>. It was started to involve the students in research and encourage new ideas in their respective fields. PSG has always been known to setting benchmarks in terms of quality of engineering and is one of the <span class="ieee-highlight">first and foremost institutions</span> to have a Students branch of IEEE. The IEEE Students Chapter of PSG Tech has been actively involved in organizing <span class="ieee-highlight">top notch technical fests</span> every year, sparking the interest and involvement of students from various parts of the country. It is the <span class="ieee-highlight">largest technical association</span> at PSG College of Technology.
            </p>
        </div>
    </div>
</div>


<div class="spnsr">
<div class="sponsers-section">
        <!--
    <p class="sponsers-head">Title Sponsor</p>

    <div class="featured-sponsor-card">
        <div class="featured-logo-container">
            <a href="https://www.sterlo.io/" >
            <img src="./sponsors/5.png" alt="Title Sponsor Logo" /></a>
        </div>
        <div class="featured-sponsor-details">
            <h3>SRiSHTi 2K25 is Proudly Presented By</h3>
            <p>An industry leader paving the way for future technology and innovation.</p>
        </div>
    </div> -->
<!--
    <p class="sponsers-head">Co-Sponsors</p>
    <div class="standard-sponsor-grid">
        <div class="standard-sponsor-card">
            <img src="./sponsors/3.png" alt="Co-Sponsor Logo 1" />
        </div>
        </div>
    -->
    <p class="sponsers-head">Associate Sponsors</p>
    <div class="standard-sponsor-grid associate-grid">
        <div class="standard-sponsor-card">
            <img src="./sponsors/1.jpeg" alt="Associate Sponsor 1" />
        </div>
        
        </div>

    <p class="sponsers-head">Workshop Sponsors</p>
    <div class="sponser-slider">
        <div class="logos gsap-marquee">
            <div class="logos-slide">
                <img src="./sponsors/2.jpeg" />
                <img src="./sponsors/3.jpeg" />
                </div>
            <div class="logos-slide">
                <img src="./sponsors/4.jpeg" />
                <img src="./sponsors/6.jpeg" />
                <img src="./sponsors/7.jpeg" />
                <img src="./sponsors/8.jpeg" />
                


                <img src="./sponsors/9.jpeg" />
                </div>
        </div>
    </div>
</div>
</div>

<canvas id="bg"></canvas>
  




  <div class="content">
    <section id="faq">
      <h2>Frequently Asked Questions</h2>
      <div class="faq-container">
        <div class="faq-item" onclick="toggleFAQ(this)">
          <div class="faq-question">
            <span>Do I need any prior knowledge to join the technical events/workshops?</span>
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Not at all. Just bring your enthusiasm—everything else will be covered!</div>
        </div>
        <div class="faq-item" onclick="toggleFAQ(this)">
          <div class="faq-question">
            <span>Can we form teams with friends from other colleges?</span>
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Absolutely! Teams can include members from different colleges.</div>
        </div>
        <div class="faq-item" onclick="toggleFAQ(this)">
          <div class="faq-question">
            <span>What prizes and certificates can we win?</span>
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Exciting cash prizes and official certificates are waiting for the winners and participants.</div>
        </div>
        <div class="faq-item" onclick="toggleFAQ(this)">
          <div class="faq-question">
            <span>How much do the events cost?</span>
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">The registration fee is ₹200 for PSG students and ₹250 for students from other colleges.</div>
        </div>
        <div class="faq-item" onclick="toggleFAQ(this)">
          <div class="faq-question">
            <span>Do I need to pay separately for the workshop?</span>
            <span class="faq-icon">+</span>
          </div>
          <div class="faq-answer">Yes. Workshops have their own fee, and you can register for them directly without paying the general event fee.</div>
        </div>
      </div>
    </section>


    <section id="contact">
  <h2>Contact Us</h2>
  <div class="contact-grid">
    
    <div class="contact-card">
      <p><strong>Arya T - 22D206</strong><br>
        <a href="tel:9080242324">+91 90802 4232</a>
      </p>
    </div>

    <div class="contact-card">
      <p><strong>Dileep Kumar E - 23E902</strong><br>
        <a href="tel: 8838602832">+91  8838602832</a>
      </p>
    </div>

    <div class="contact-card">
      <p><strong>Tejaswini K - 22D248</strong><br>
        <a href="tel: 7676690680">+91  7676690680</a>
      </p>
    </div>

    <div class="contact-card">
      <p><strong>P Sadhikaa Sree - 22R228</strong><br>
        <a href="tel: 9384055070">+91  9384055070</a>
      </p>
    </div>

    <div class="contact-card">
      <p><strong>Manoj kumar R - 22R620 </strong><br>
        <a href="tel:8754021741">+91 8754021741</a>
      </p>
    </div>
    
  </div>
</section>

  </div>

    <!-- Footer -->
    <footer class="footer">
        <!-- Map Embed -->
        <div class="footer-map">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7771.192506841461!2d77.00024787500976!3d11.024254389139978!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ba8582f1435fa59%3A0x137d95bfd8909293!2sPSG%20College%20Of%20Technology!5e1!3m2!1sen!2sin!4v1751117995355!5m2!1sen!2sin"
                width="100%"
                height="250"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
            ></iframe>
        </div>

        <div class="footer-content">
            <div class="footer-links">
                
                <a href="#workshops">Workshops</a>
                <a href="#contact">Contact</a>
                <a href="#faq">FAQ</a>
            </div>
            <p class="footer-text">&copy; IEEE SC 12951 | PSG College of Technology. All rights reserved.</p>
        </div>
    </footer>

    <script>
        gsap.registerPlugin(ScrollTrigger);

// Text splitting function for GSAP animation
function splitText(element) {
    const text = element.textContent;
    element.innerHTML = '';
    
    for (let i = 0; i < text.length; i++) {
        const char = text[i];
        const span = document.createElement('span');
        span.className = 'char';
        span.textContent = char === ' ' ? '\u00A0' : char; // Handle spaces
        element.appendChild(span);
    }
}

// New function to split text into words while preserving HTML structure
function splitTextIntoWords(element) {
    const walker = document.createTreeWalker(
        element,
        NodeFilter.SHOW_TEXT,
        null,
        false
    );
    
    const textNodes = [];
    let node;
    
    while (node = walker.nextNode()) {
        textNodes.push(node);
    }
    
    textNodes.forEach(textNode => {
        const words = textNode.textContent.split(/(\s+)/);
        const fragment = document.createDocumentFragment();
        
        words.forEach(word => {
            if (word.trim()) {
                // Create span for actual words
                const span = document.createElement('span');
                span.className = 'word';
                span.textContent = word;
                fragment.appendChild(span);
            } else {
                // Preserve whitespace
                fragment.appendChild(document.createTextNode(word));
            }
        });
        
        textNode.parentNode.replaceChild(fragment, textNode);
    });
}

// Initialize text splitting
const prizeAmount = document.getElementById('prizeAmount');
if (prizeAmount) splitText(prizeAmount);

const ieeeDescription = document.getElementById('ieeeDescription');
if (ieeeDescription) {
    splitTextIntoWords(ieeeDescription);
    gsap.set('.ieee-description .word', { 
        opacity: 0, 
        y: 20,
        rotationX: -90
    });
}

// Animation control variables
let slidingAnimation;
let paperSlidingAnimation;
let mainAnimationTriggered = false;
let prizeAnimationTriggered = false;
let workshopAnimationTriggered = false;
let paperAnimationTriggered = false;
let ieeeAnimationTriggered = false;
let sponsorAnimationTriggered = false;

// Workshop sliding function
function startSliding() {
    const wrapper = document.querySelector('.cards-wrapper');
    if (!wrapper) return;
    
    const cards = document.querySelectorAll('.card');
    const cardWidth = cards[0].offsetWidth + 64; // card width + gap
    
    // Calculate total width needed for seamless loop
    const totalWidth = cardWidth * cards.length;
    
    // Clone cards for seamless loop
    cards.forEach(card => {
        const clone = card.cloneNode(true);
        wrapper.appendChild(clone);
    });
    cards.forEach(card => {
        const clone = card.cloneNode(true);
        wrapper.appendChild(clone);
    });
    
    // Start infinite sliding animation
    slidingAnimation = gsap.to('.cards-wrapper', {
        x: -totalWidth,
        duration: 25,
        ease: 'none',
        repeat: -1
    });
}

// Paper presentations sliding function
function startPaperSliding() {
    const wrapper = document.querySelector('.presentation-wrapper');
    if (!wrapper) return;
    
    const cards = document.querySelectorAll('.presentation-card');
    const cardWidth = cards[0].offsetWidth + 64; // card width + gap (4rem = 64px)
    
    // Calculate total width needed for seamless loop
    const totalWidth = cardWidth * cards.length;
    
    // Clone cards for seamless loop
    cards.forEach(card => {
        const clone = card.cloneNode(true);
        wrapper.appendChild(clone);
    });
    
    // Set initial position to show the original cards first
    gsap.set('.presentation-wrapper', { x: -totalWidth });
    
    // Start infinite sliding animation (left to right)
    paperSlidingAnimation = gsap.to('.presentation-wrapper', {
        x: 0,
        duration: 25,
        ease: 'none',
        repeat: -1
    });
}

// Set initial states for all elements
// Main section elements (if they exist)
gsap.set('.main-title', { opacity: 0, y: -50 });
gsap.set('.main-content', { opacity: 0, y: 30 });

// Prize section elements
gsap.set('.event-tag', { opacity: 0, y: -20 });
gsap.set('.prize-title', { opacity: 0, y: -30 });
gsap.set('.prize-amount .char', { opacity: 0, y: 50, rotateX: -90 });

// Workshop elements
gsap.set('.titl', { opacity: 0, y: -50 });
gsap.set('.card', { opacity: 0, y: 100 });

// Paper presentation elements
gsap.set('.paper-title', { opacity: 0, y: -50 });
gsap.set('.presentation-card', { opacity: 0, y: 100 });

// IEEE section elements
gsap.set('.ieee-about-label', { opacity: 0, x: -50 });
gsap.set('.ieee-title', { opacity: 0, y: -30 });
gsap.set('.ieee-image', { opacity: 0, scale: 0.9 });

// Sponsor elements
gsap.set('.title-box', { opacity: 0, y: 50 });
gsap.set('.logos-slide img', { opacity: 0, y: 30 });

// ============ ANIMATION SEQUENCE ============

// 1. MAIN SECTION ANIMATION
ScrollTrigger.create({
    trigger: '.main-section',
    start: 'top 80%',
    onEnter: () => {
        if (!mainAnimationTriggered) {
            mainAnimationTriggered = true;
            
            const mainTl = gsap.timeline();
            mainTl.to('.main-title', { 
                duration: 1, 
                opacity: 1, 
                y: 0, 
                ease: 'power2.out' 
            })
            .to('.main-content', { 
                duration: 0.8, 
                opacity: 1, 
                y: 0, 
                ease: 'power2.out' 
            }, '-=0.5');
        }
    }
});

// 2. PRIZE POOL ANIMATION

        // Number formatting function
        function formatIndianNumber(num) {
            const numStr = num.toString();
            const lastThree = numStr.substring(numStr.length - 3);
            const otherNumbers = numStr.substring(0, numStr.length - 3);
            if (otherNumbers !== '') {
                return otherNumbers.replace(/\B(?=(\d{2})+(?!\d))/g, ",") + "," + lastThree;
            }
            return lastThree;
        }

        ScrollTrigger.create({
            trigger: '.prize',
            start: 'top 80%',
            onEnter: () => {
                if (!prizeAnimationTriggered) {
                    prizeAnimationTriggered = true;
                    
                    const prizeTl = gsap.timeline();
                    
                    // Animate event tag
                    prizeTl.to('.event-tag', {
                        opacity: 1,
                        y: 0,
                        duration: 0.8,
                        ease: 'power2.out'
                    })
                    // Animate prize title
                    .to('.prize-title', {
                        opacity: 1,
                        y: 0,
                        duration: 1,
                        ease: 'power2.out'
                    }, '-=0.4')
                    // Animate prize amount container
                    .to('.prize-amount', {
                        opacity: 1,
                        y: 0,
                        duration: 0.8,
                        ease: 'power2.out'
                    }, '-=0.6')
                    // Animate the counter
                    .to({ value: 0 }, {
                        value: 100000,
                        duration: 2.5,
                        ease: 'power2.out',
                        onUpdate: function() {
                            const currentValue = Math.floor(this.targets()[0].value);
                            const formattedValue = formatIndianNumber(currentValue);
                            document.getElementById('prizeAmount').textContent = `₹ ${formattedValue}${currentValue === 100000 ? '+' : ''}`;
                        }
                    }, '-=0.3')
                    // Final glow effect
                    .to('.prize-amount', {
                        textShadow: '0px 4px 20px rgba(255,255,255,0.4)',
                        duration: 0.5,
                        yoyo: true,
                        repeat: 1,
                        ease: 'power2.inOut'
                    }, '-=0.5');
                }
            }
        });

// 3. WORKSHOPS ANIMATION
ScrollTrigger.create({
    trigger: '.workscont',
    start: 'top 80%',
    onEnter: () => {
        if (!workshopAnimationTriggered) {
            workshopAnimationTriggered = true;
            
            const workshopTl = gsap.timeline();
            workshopTl.to('.titl', { 
                duration: 1, 
                opacity: 1, 
                y: 0, 
                ease: 'power2.out' 
            })
            .to('.card', { 
                duration: 0.8, 
                opacity: 1, 
                y: 0, 
                stagger: 0.1, 
                ease: 'power2.out' 
            }, '-=0.5')
            .call(() => {
                startSliding();
            });
        }
    }
});

// 4. PAPER PRESENTATIONS ANIMATION
ScrollTrigger.create({
    trigger: '.papers-section',
    start: 'top 80%',
    onEnter: () => {
        if (!paperAnimationTriggered) {
            paperAnimationTriggered = true;
            
            const paperTl = gsap.timeline();
            paperTl.to('.paper-title', { 
                duration: 1, 
                opacity: 1, 
                y: 0, 
                ease: 'power2.out' 
            })
            .to('.presentation-card', { 
                duration: 0.8, 
                opacity: 1, 
                y: 0, 
                stagger: 0.1, 
                ease: 'power2.out' 
            }, '-=0.5')
            .call(() => {
                startPaperSliding();
            });
        }
    }
});

// 5. IEEE ABOUT SECTION ANIMATION
ScrollTrigger.create({
    trigger: '.ieee-about-section',
    start: 'top 70%',
    onEnter: () => {
        if (!ieeeAnimationTriggered) {
            ieeeAnimationTriggered = true;
            
            const ieeeTl = gsap.timeline();
            ieeeTl.to('.ieee-image', { 
                duration: 1, 
                opacity: 1, 
                scale: 1, 
                ease: 'power2.out' 
            })
            .to('.ieee-about-label', { 
                duration: 0.8, 
                opacity: 1, 
                x: 0, 
                ease: 'power2.out' 
            }, '-=0.6')
            .to('.ieee-title', { 
                duration: 0.8, 
                opacity: 1, 
                y: 0, 
                ease: 'power2.out' 
            }, '-=0.4')
            .to('.ieee-description .word', { 
                duration: 0.6, 
                opacity: 1, 
                y: 0,
                rotationX: 0,
                stagger: {
                    amount: 2.5,
                    from: 'start'
                },
                ease: 'power2.out' 
            }, '-=0.2');
        }
    }
});

// 6. SPONSORS ANIMATION
ScrollTrigger.create({
    trigger: '.sponsors-section',
    start: 'top 80%',
    onEnter: () => {
        if (!sponsorAnimationTriggered) {
            sponsorAnimationTriggered = true;
            
            const sponsorTl = gsap.timeline();
            sponsorTl.to('.title-box', {
                opacity: 1,
                y: 0,
                duration: 1,
                ease: 'power3.out',
                stagger: 0.3,
            })
            .to('.logos-slide img', {
                opacity: 1,
                y: 0,
                duration: 1,
                ease: 'power2.out',
                stagger: {
                    each: 0.1,
                    from: 'start',
                },
            }, '-=0.5')
            .call(() => {
                // Perfect continuous marquee
                const marquees = document.querySelectorAll('.gsap-marquee');
                marquees.forEach((marquee) => {
                    // Duplicate content multiple times for seamless loop
                    const originalContent = marquee.innerHTML;
                    marquee.innerHTML = originalContent + originalContent + originalContent;
                    
                    // Calculate total width of one set of logos
                    const firstSet = marquee.children;
                    const oneSetWidth = Array.from(firstSet).slice(0, firstSet.length / 3).reduce((width, el) => {
                        return width + el.offsetWidth + parseFloat(getComputedStyle(el).marginRight || 0);
                    }, 0);
                    
                    // Continuous animation with seamless reset
                    gsap.set(marquee, { x: 0 });
                    
                    gsap.to(marquee, {
                        x: -oneSetWidth,
                        duration: 20, // Adjust speed here
                        ease: 'none',
                        repeat: -1,
                        onRepeat: function() {
                            gsap.set(marquee, { x: 0 });
                        }
                    });
                });
            });
        }
    }
});
// ============ HOVER EFFECTS ============

// Prize amount hover effect
const prizeAmountEl = document.querySelector('.prize-amount');
if (prizeAmountEl) {
    prizeAmountEl.addEventListener('mouseenter', () => {
        gsap.to('.prize-amount .char', {
            scale: 1.1,
            duration: 0.3,
            stagger: {
                amount: 0.2,
                from: 'center'
            },
            ease: 'power2.out'
        });
    });

    prizeAmountEl.addEventListener('mouseleave', () => {
        gsap.to('.prize-amount .char', {
            scale: 1,
            duration: 0.3,
            stagger: {
                amount: 0.2,
                from: 'center'
            },
            ease: 'power2.out'
        });
    });
}

// IEEE description hover effect
if (ieeeDescription) {
    ieeeDescription.addEventListener('mouseenter', () => {
        gsap.to('.ieee-description .word', {
            scale: 1.05,
            duration: 0.3,
            stagger: {
                amount: 0.5,
                from: 'random'
            },
            ease: 'power2.out'
        });
    });

    ieeeDescription.addEventListener('mouseleave', () => {
        gsap.to('.ieee-description .word', {
            scale: 1,
            duration: 0.4,
            stagger: {
                amount: 0.3,
                from: 'random'
            },
            ease: 'power2.out'
        });
    });
}

// Workshop cards hover effects
document.addEventListener('mouseover', (e) => {
    if (e.target.closest('.card')) {
        const card = e.target.closest('.card');
        
        if (slidingAnimation) slidingAnimation.pause();
        
        gsap.to(card, {
            scale: 1.05,
            boxShadow: '0 0 100px rgba(15, 15, 255, 1)',
            duration: 0.3,
            ease: 'power2.out'
        });
    }
});

document.addEventListener('mouseout', (e) => {
    if (e.target.closest('.card')) {
        const card = e.target.closest('.card');
        
        if (slidingAnimation) slidingAnimation.play();
        
        gsap.to(card, {
            scale: 1,
            boxShadow: '0 0 20px rgba(49, 90, 255, 0.5)',
            duration: 0.3,
            ease: 'power2.out'
        });
    }
});

// Paper presentation hover effects
const paperContainer = document.querySelector('.paper-container');
if (paperContainer) {
    paperContainer.addEventListener('mouseenter', () => {
        if (paperSlidingAnimation) {
            paperSlidingAnimation.pause();
        }
    });

    paperContainer.addEventListener('mouseleave', () => {
        if (paperSlidingAnimation) {
            paperSlidingAnimation.resume();
        }
    });
}

// Register button click events
document.addEventListener('click', (e) => {
    if (e.target.classList.contains('register-btn')) {
        alert('Registration form would open here!');
        // Replace with actual registration logic
    }
});

// Responsive adjustments
function handleResize() {
    ScrollTrigger.refresh();
}

window.addEventListener('resize', handleResize);


const tl = gsap.timeline();
        let previousValues = { days: -1, hours: -1, minutes: -1, seconds: -1 };

        // Animate number changes
        function animateNumberChange(id, newValue) {
            const element = document.getElementById(id);
            const currentValue = parseInt(element.textContent);
            
            if (currentValue !== newValue && previousValues[id] !== -1) {
                // Flip animation
                gsap.timeline()
                    .to(element, {
                        rotationX: 90,
                        duration: 0.3,
                        ease: "power2.in",
                        transformOrigin: "center bottom"
                    })
                    .set(element, {
                        textContent: String(newValue).padStart(2, "0")
                    })
                    .to(element, {
                        rotationX: 0,
                        duration: 0.3,
                        ease: "power2.out",
                        transformOrigin: "center top"
                    });
                
                // Glow effect
                gsap.to(element.parentElement, {
                    boxShadow: "0 0 40px rgba(255,255,255,0.6), inset 0 0 20px rgba(255,255,255,0.2)",
                    duration: 0.3,
                    yoyo: true,
                    repeat: 1
                });
            } else {
                element.textContent = String(newValue).padStart(2, "0");
            }
            
            previousValues[id] = newValue;
        }

        // Update countdown with animations
        function updateCountdown() {
            const targetDate = new Date("October 11, 2025 09:00:00").getTime();
            const now = new Date().getTime();
            const diff = targetDate - now;

            if (diff <= 0) {
                gsap.to("#timer", {
                    opacity: 0,
                    scale: 0.8,
                    duration: 1,
                    ease: "power2.inOut",
                    onComplete: () => {
                        document.getElementById("timer").innerHTML = 
                            '<div class="event-message">🎉 THE EVENT HAS STARTED! 🎉</div>';
                        gsap.to("#timer", {
                            opacity: 1,
                            scale: 1,
                            duration: 1,
                            ease: "back.out(1.7)"
                        });
                    }
                });
                return;
            }

            const second = 1000,
                  minute = second * 60,
                  hour = minute * 60,
                  day = hour * 24;

            const days = Math.floor(diff / day);
            const hours = Math.floor((diff % day) / hour);
            const minutes = Math.floor((diff % hour) / minute);
            const seconds = Math.floor((diff % minute) / second);

            animateNumberChange("days", days);
            animateNumberChange("hours", hours);
            animateNumberChange("minutes", minutes);
            animateNumberChange("seconds", seconds);
        }

        // Initial animations
        function initAnimations() {
            // Animate title
            gsap.from(".main-title", {
                opacity: 0,
                y: -50,
                scale: 0.8,
                duration: 1.5,
                ease: "back.out(1.7)"
            });

            // Animate coming soon text
            gsap.to(".coming-soon", {
                opacity: 1,
                duration: 1,
                delay: 0.5,
                ease: "power2.out"
            });

            // Animate timer units
            gsap.to(".time-unit", {
                opacity: 1,
                y: 0,
                rotationX: 0,
                duration: 1,
                stagger: 0.2,
                delay: 1,
                ease: "back.out(1.7)"
            });

            // Animate separators
            gsap.from(".separator", {
                opacity: 0,
                scale: 0,
                duration: 0.8,
                stagger: 0.1,
                delay: 1.5,
                ease: "back.out(1.7)"
            });
        }

        // Hover effects
        function addHoverEffects() {
            document.querySelectorAll('.time-card').forEach(card => {
                card.addEventListener('mouseenter', () => {
                    gsap.to(card, {
                        scale: 1.1,
                        y: -10,
                        boxShadow: "0 20px 40px rgba(255,255,255,0.3)",
                        duration: 0.3,
                        ease: "power2.out"
                    });
                });
                
                card.addEventListener('mouseleave', () => {
                    gsap.to(card, {
                        scale: 1,
                        y: 0,
                        boxShadow: "0 15px 35px rgba(0,0,0,0.3), inset 0 1px 0 rgba(255,255,255,0.3)",
                        duration: 0.3,
                        ease: "power2.out"
                    });
                });
            });
        }

        // Initialize everything

        initAnimations();
        addHoverEffects();
        updateCountdown();
        setInterval(updateCountdown, 1000);

        // Breathing animation for the entire timer
        gsap.to(".timer-container", {
            scale: 1.02,
            duration: 4,
            repeat: -1,
            yoyo: true,
            ease: "power2.inOut"
        });

         // FAQ functionality
    function toggleFAQ(el) {
      document.querySelectorAll('.faq-item').forEach(i => {
        if (i !== el) i.classList.remove('active');
      });
      el.classList.toggle('active');
    }

    // Scroll progress
    window.addEventListener('scroll', () => {
      const scrolled = (window.scrollY / (document.documentElement.scrollHeight - window.innerHeight)) * 100;
      document.getElementById('scrollProgress').style.width = scrolled + '%';
    });

    // Enhanced particle system
    const canvas = document.getElementById("bg");
    const ctx = canvas.getContext("2d");
    let w, h, particles = [];

    function resize() {
      w = canvas.width = window.innerWidth;
      h = canvas.height = window.innerHeight;
    }
    window.addEventListener("resize", resize);
    resize();

    // Create particles (reduced for performance)
    for (let i = 0; i < 40; i++) {
      particles.push({
        x: Math.random() * w,
        y: Math.random() * h,
        vx: (Math.random() - 0.5) * 0.6,
        vy: (Math.random() - 0.5) * 0.6,
        size: Math.random() * 1.5 + 0.5,
        opacity: Math.random() * 0.4 + 0.2
      });
    }

    function animate() {
      ctx.clearRect(0, 0, w, h);
      
      // Draw connections (optimized)
      ctx.strokeStyle = "rgba(230, 126, 34, 0.1)";
      ctx.lineWidth = 0.5;
      
      for (let i = 0; i < particles.length; i++) {
        for (let j = i + 1; j < particles.length; j++) {
          const dx = particles[i].x - particles[j].x;
          const dy = particles[i].y - particles[j].y;
          const distance = dx * dx + dy * dy; // Skip sqrt for performance
          
          if (distance < 10000) { // 100px squared
            ctx.globalAlpha = (10000 - distance) / 10000 * 0.2;
            ctx.beginPath();
            ctx.moveTo(particles[i].x, particles[i].y);
            ctx.lineTo(particles[j].x, particles[j].y);
            ctx.stroke();
          }
        }
      }
      
      // Draw particles (simplified)
      particles.forEach(p => {
        ctx.globalAlpha = p.opacity;
        ctx.fillStyle = 'rgba(255, 255, 255, 0.7)';
        ctx.beginPath();
        ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
        ctx.fill();

        // Update position
        p.x += p.vx;
        p.y += p.vy;

        // Boundary bounce
        if (p.x < 0 || p.x > w) p.vx *= -1;
        if (p.y < 0 || p.y > h) p.vy *= -1;
        
        // Keep particles in bounds
        p.x = Math.max(0, Math.min(w, p.x));
        p.y = Math.max(0, Math.min(h, p.y));
      });
      
      requestAnimationFrame(animate);
    }
    animate();

    // Mouse interaction (throttled for performance)
    let mouse = { x: 0, y: 0 };
    let mouseTimeout;
    
    canvas.addEventListener('mousemove', (e) => {
      mouse.x = e.clientX;
      mouse.y = e.clientY;
      
      // Throttle mouse interactions
      if (mouseTimeout) return;
      mouseTimeout = setTimeout(() => {
        particles.forEach(p => {
          const dx = mouse.x - p.x;
          const dy = mouse.y - p.y;
          const distance = dx * dx + dy * dy; // Skip sqrt
          
          if (distance < 5000) { // 70px squared
            p.vx += dx * 0.00005;
            p.vy += dy * 0.00005;
          }
        });
        mouseTimeout = null;
      }, 16); // ~60fps
    });

    let currentSlide = 0;
        const cards = document.querySelectorAll('.cardd');
        const dots = document.querySelectorAll('.dot');
        const totalSlides = cards.length;

        function updateCarousel() {
            cards.forEach((card, index) => {
                card.classList.remove('active', 'prev', 'next', 'hidden');
                
                if (index === currentSlide) {
                    card.classList.add('active');
                } else if (index === (currentSlide - 1 + totalSlides) % totalSlides) {
                    card.classList.add('prev');
                } else if (index === (currentSlide + 1) % totalSlides) {
                    card.classList.add('next');
                } else {
                    card.classList.add('hidden');
                }
            });

            dots.forEach((dot, index) => {
                dot.classList.toggle('active', index === currentSlide);
            });
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % totalSlides;
            updateCarousel();
        }

        function prevSlide() {
            currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
            updateCarousel();
        }

        function goToSlide(slideIndex) {
            currentSlide = slideIndex;
            updateCarousel();
        }

        // Event listeners
        document.getElementById('nextBtn').addEventListener('click', nextSlide);
        document.getElementById('prevBtn').addEventListener('click', prevSlide);

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => goToSlide(index));
        });

        // Auto-play carousel
        let autoPlayInterval = setInterval(nextSlide, 4000);

        // Pause auto-play on hover
        const carouselContainer = document.querySelector('.carousel-container');
        carouselContainer.addEventListener('mouseenter', () => {
            clearInterval(autoPlayInterval);
        });

        carouselContainer.addEventListener('mouseleave', () => {
            autoPlayInterval = setInterval(nextSlide, 4000);
        });

        // Touch/swipe support for mobile
        let startX = 0;
        let endX = 0;

        carouselContainer.addEventListener('touchstart', (e) => {
            startX = e.touches[0].clientX;
        });

        carouselContainer.addEventListener('touchmove', (e) => {
            endX = e.touches[0].clientX;
        });

        carouselContainer.addEventListener('touchend', () => {
            if (startX - endX > 50) {
                nextSlide();
            } else if (endX - startX > 50) {
                prevSlide();
            }
        });

        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') {
                prevSlide();
            } else if (e.key === 'ArrowRight') {
                nextSlide();
            }
        });
    </script>
</body>
</html>