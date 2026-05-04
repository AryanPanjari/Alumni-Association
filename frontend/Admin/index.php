<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumni Association | Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="index.css">
</head>
<body>
  
    <nav class="navbar">
        <div class="logo-img"><img src="" alt="College Logo"></div>
        <nav class="portfolio-nav">
            <a href="../scroll/home.php" class="active">Home</a>
            <div class="dropdown">
                <a href="#">About</a>
                <div class="dropdown-content">
                    <a href="../Mission/mission.html">Mission & Objectives</a>
                    <a href="../manage/mc.html">Management Committee</a>                  
                </div>
                
            </div>

           
    <div class="dropdown">
        <a href="#">Achivements</a>
        <div class="dropdown-content">
            <a href="../mini/mini.html">Projects</a>
            <!--<a href="#">Courses</a>
            <a href="#">Faculty</a> -->
        </div>
    </div>


            <a href="../events/event.html">Events</a>
            <a href="../codex/sfit_clubs.html">College Committees</a>
            <a href="../Mentor FacultyCMPN/cmpnmf.html">Mentors</a>
            <a href="../donation/donationh.php">Support Us</a>
            <a href="../scroll/home.php">
                <button 
                    style="background-color:red; color:white; border:none; padding:8px 16px; cursor:pointer; font-weight:500;"
                    onclick="alert('You have logged out');">
                    Logout
                </button>
            </a>
        </nav>
    </nav>

    
    <section class="intro">

        <div class="portfolio-header">
            
            
        </div>

        <div class="home-wrapper">
            <div class="home-img">
                <img src="data:image/jpeg;base64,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" alt="SFIT Campus">
            </div>
            <div class="home-content">
                <h1>Shaping <span>Engineers</span></h1>
                <h3 class="typing-text">We are <span></span></h3>
                <p>A legacy of excellence in technical education — nurturing innovation, integrity, and purpose since 1998.</p>
                <div class="social-icons">
                    <a href="#" target="_blank"><i class="fa-brands fa-linkedin"></i></a>
                    <a href="#" target="_blank"><i class="fa-brands fa-facebook"></i></a>
                    <a href="#" target="_blank"><i class="fa-brands fa-youtube"></i></a>
                    <a href="#" target="_blank"><i class="fa-brands fa-instagram"></i></a>
                </div>
                <a href="#" class="btn">Explore Now</a>
            </div>
        </div>

    </section>

    
    <section class="sticky">
        <div class="sticky-header">
            <h1>Three pillars with one purpose</h1>
        </div>

        <div class="card-container">
            <div class="card" id="card-1">
                <div class="card-front">
                    <img src="part_1.png" alt="Innovation">
                </div>
                <div class="card-back">
                    <span>( 01 )</span>
                    <p>Faculty</p>
                </div>
            </div>

            <div class="card" id="card-2">
                <div class="card-front">
                    <img src="part_2.png" alt="Excellence">
                </div>
                <div class="card-back">
                    <span>( 02 )</span>
                    <p>Alumni Student</p>
                </div>
            </div>

            <div class="card" id="card-3">
                <div class="card-front">
                    <img src="part_3.png" alt="Integrity">
                </div>
                <div class="card-back">
                    <span>( 03 )</span>
                    <p> Current Students</p>
                </div>
            </div>
        </div>
    </section>

    
    <section class="outro">
        <h1>The benfits of studying at 'University-name' continue long after you graduate and the success story begins with you. Meet fellow alumni and learn about the opportunities they've made the most of.</h1>
        <br>
        <h1>Looking to build skills
The rekindle organized by Alumni Association is a good way to interact with the alumni.<br> In all it’s a good way to explore and polish your skills.</h1>
    </section>

    <!-- ── Infinity Ticker ─────────────────────────────────── -->
    <section class="ticker-section-wrap">

      <style>
        .ticker-section-wrap {
          width: 100%;
          background-color: #000;
          padding: 4rem 0;
          overflow: hidden;
        }

        .ticker-section-wrap .ticker-label {
          text-align: center;
          font-family: 'Poppins', sans-serif;
          font-size: 1.2rem;
          letter-spacing: 0.3em;
          text-transform: uppercase;
          color: rgba(255,255,255,0.35);
          margin-bottom: 2.5rem;
        }

        .ticker-wrap {
          position: relative;
          width: 100%;
          overflow: hidden;
        }

        .ticker-wrap:hover .ticker-track { animation-play-state: paused; }

        .ticker-wrap::before,
        .ticker-wrap::after {
          content: '';
          position: absolute;
          top: 0; bottom: 0;
          width: 120px;
          z-index: 2;
          pointer-events: none;
        }
        .ticker-wrap::before { left:  0; background: linear-gradient(to right, #000, transparent); }
        .ticker-wrap::after  { right: 0; background: linear-gradient(to left,  #000, transparent); }

        .ticker-track {
          display: flex;
          gap: 18px;
          width: max-content;
          animation: ticker-scroll 28s linear infinite;
        }

        .ticker-wrap.reverse .ticker-track { animation-direction: reverse; }

        @keyframes ticker-scroll {
          from { transform: translateX(0); }
          to   { transform: translateX(calc(-1 * (220px + 18px) * 8)); }
        }

        /* ── Image card (Option 2) ── */
        .ticker-card {
          flex-shrink: 0;
          width: 220px;
          height: 150px;
          border-radius: 8px;
          overflow: hidden;
          position: relative;
          cursor: default;
          background-size: cover;
          background-position: center;
          background-repeat: no-repeat;
          background-color: #1a1a1a;
          transition: transform .25s, box-shadow .25s;
          padding: 14px 16px;
          display: flex;
          flex-direction: column;
          justify-content: space-between;
        }

        /* dark overlay so text is always readable */
        .ticker-card::after {
          content: '';
          position: absolute;
          inset: 0;
          background: linear-gradient(to top, rgba(0,0,0,0.75) 0%, rgba(0,0,0,0.25) 50%, rgba(0,0,0,0.1) 100%);
          z-index: 0;
          transition: background .35s;
        }

        .ticker-card:hover {
          transform: translateY(-4px);
          box-shadow: 0 8px 30px rgba(218,165,32,0.35);
        }

        .ticker-card:hover::after {
          background: linear-gradient(to top, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0.4) 60%, rgba(0,0,0,0.15) 100%);
        }

        .tc-num, .tc-title, .tc-tag {
          position: relative;
          z-index: 1;
        }

        .tc-num {
          font-size: 10px;
          color: rgba(255,255,255,0.6);
          letter-spacing: .12em;
          font-family: 'Poppins', monospace;
          text-shadow: 0 1px 3px rgba(0,0,0,0.8);
        }

        .tc-title {
          font-family: 'Poppins', sans-serif;
          font-size: 1.5rem;
          font-weight: 700;
          color: #fff;
          line-height: 1.2;
          text-shadow: 0 1px 4px rgba(0,0,0,0.9);
        }

        .tc-tag {
          font-size: 9px;
          letter-spacing: .1em;
          text-transform: uppercase;
          padding: 3px 9px;
          background: rgba(0,0,0,0.5);
          color: goldenrod;
          border-radius: 2px;
          display: inline-block;
          font-family: 'Poppins', monospace;
          border: 1px solid rgba(218,165,32,0.4);
          align-self: flex-start;
        }

        .tc-dot {
          display: inline-block;
          width: 5px; height: 5px;
          border-radius: 50%;
          background: #ce2017;
          margin-right: 5px;
          vertical-align: middle;
          position: relative;
          top: -1px;
        }

        .ticker-row-gap { height: 20px; }
      </style>

      <p class="ticker-label">Our Community</p>

      <!-- Row 1 — forward (campus images) -->
      <div class="ticker-wrap">
        <div class="ticker-track">
          <div class="ticker-card" style="background-image:url('part_1.png')"><span class="tc-num">01</span><span class="tc-title">Faculty</span><span class="tc-tag"><span class="tc-dot"></span>mentors</span></div>
          <div class="ticker-card" style="background-image:url('part_2.png')"><span class="tc-num">02</span><span class="tc-title">Alumni</span><span class="tc-tag"><span class="tc-dot"></span>graduates</span></div>
          <div class="ticker-card" style="background-image:url('part_3.png')"><span class="tc-num">03</span><span class="tc-title">Students</span><span class="tc-tag"><span class="tc-dot"></span>future makers</span></div>
          <div class="ticker-card" style="background-image:url('p.jpg.png')"><span class="tc-num">04</span><span class="tc-title">Campus</span><span class="tc-tag"><span class="tc-dot"></span>since 1998</span></div>
          <div class="ticker-card" style="background-image:url('part_1.png')"><span class="tc-num">05</span><span class="tc-title">Innovation</span><span class="tc-tag"><span class="tc-dot"></span>research</span></div>
          <div class="ticker-card" style="background-image:url('part_2.png')"><span class="tc-num">06</span><span class="tc-title">Excellence</span><span class="tc-tag"><span class="tc-dot"></span>academics</span></div>
          <div class="ticker-card" style="background-image:url('part_3.png')"><span class="tc-num">07</span><span class="tc-title">Integrity</span><span class="tc-tag"><span class="tc-dot"></span>values</span></div>
          <div class="ticker-card" style="background-image:url('p.jpg.png')"><span class="tc-num">08</span><span class="tc-title">Legacy</span><span class="tc-tag"><span class="tc-dot"></span>Name</span></div>
          <!-- duplicate set for seamless loop -->
          <div class="ticker-card" style="background-image:url('part_1.png')"><span class="tc-num">01</span><span class="tc-title">Faculty</span><span class="tc-tag"><span class="tc-dot"></span>mentors</span></div>
          <div class="ticker-card" style="background-image:url('part_2.png')"><span class="tc-num">02</span><span class="tc-title">Alumni</span><span class="tc-tag"><span class="tc-dot"></span>graduates</span></div>
          <div class="ticker-card" style="background-image:url('part_3.png')"><span class="tc-num">03</span><span class="tc-title">Students</span><span class="tc-tag"><span class="tc-dot"></span>future makers</span></div>
          <div class="ticker-card" style="background-image:url('p.jpg.png')"><span class="tc-num">04</span><span class="tc-title">Campus</span><span class="tc-tag"><span class="tc-dot"></span>since 1998</span></div>
          <div class="ticker-card" style="background-image:url('part_1.png')"><span class="tc-num">05</span><span class="tc-title">Innovation</span><span class="tc-tag"><span class="tc-dot"></span>research</span></div>
          <div class="ticker-card" style="background-image:url('part_2.png')"><span class="tc-num">06</span><span class="tc-title">Excellence</span><span class="tc-tag"><span class="tc-dot"></span>academics</span></div>
          <div class="ticker-card" style="background-image:url('part_3.png')"><span class="tc-num">07</span><span class="tc-title">Integrity</span><span class="tc-tag"><span class="tc-dot"></span>values</span></div>
          <div class="ticker-card" style="background-image:url('p.jpg.png')"><span class="tc-num">08</span><span class="tc-title">Legacy</span><span class="tc-tag"><span class="tc-dot"></span>Name</span></div>
        </div>
      </div>

      <div class="ticker-row-gap"></div>

      <!-- Row 2 — reverse -->
      <div class="ticker-wrap reverse">
        <div class="ticker-track">
          <div class="ticker-card" style="background-image:url('p.jpg.png')"><span class="tc-num">A1</span><span class="tc-title">Engineering</span><span class="tc-tag"><span class="tc-dot"></span>technology</span></div>
          <div class="ticker-card" style="background-image:url('part_3.png')"><span class="tc-num">A2</span><span class="tc-title">Projects</span><span class="tc-tag"><span class="tc-dot"></span>mini & major</span></div>
          <div class="ticker-card" style="background-image:url('part_2.png')"><span class="tc-num">A3</span><span class="tc-title">Events</span><span class="tc-tag"><span class="tc-dot"></span>fests & talks</span></div>
          <div class="ticker-card" style="background-image:url('part_1.png')"><span class="tc-num">A4</span><span class="tc-title">Committees</span><span class="tc-tag"><span class="tc-dot"></span>clubs</span></div>
          <div class="ticker-card" style="background-image:url('p.jpg.png')"><span class="tc-num">A5</span><span class="tc-title">Rekindle</span><span class="tc-tag"><span class="tc-dot"></span>alumni meet</span></div>
          <div class="ticker-card" style="background-image:url('part_3.png')"><span class="tc-num">A6</span><span class="tc-title">Placement</span><span class="tc-tag"><span class="tc-dot"></span>careers</span></div>
          
          <!-- duplicate set -->
          <div class="ticker-card" style="background-image:url('p.jpg.png')"><span class="tc-num">A1</span><span class="tc-title">Engineering</span><span class="tc-tag"><span class="tc-dot"></span>technology</span></div>
          <div class="ticker-card" style="background-image:url('part_3.png')"><span class="tc-num">A2</span><span class="tc-title">Projects</span><span class="tc-tag"><span class="tc-dot"></span>mini & major</span></div>
          <div class="ticker-card" style="background-image:url('part_2.png')"><span class="tc-num">A3</span><span class="tc-title">Events</span><span class="tc-tag"><span class="tc-dot"></span>fests & talks</span></div>
          <div class="ticker-card" style="background-image:url('part_1.png')"><span class="tc-num">A4</span><span class="tc-title">Committees</span><span class="tc-tag"><span class="tc-dot"></span>clubs</span></div>
          <div class="ticker-card" style="background-image:url('p.jpg.png')"><span class="tc-num">A5</span><span class="tc-title">Rekindle</span><span class="tc-tag"><span class="tc-dot"></span>alumni meet</span></div>
          <div class="ticker-card" style="background-image:url('part_3.png')"><span class="tc-num">A6</span><span class="tc-title">Placement</span><span class="tc-tag"><span class="tc-dot"></span>careers</span></div>
          <div class="ticker-card" style="background-image:url('part_2.png')"><span class="tc-num">A7</span><span class="tc-title">Research</span><span class="tc-tag"><span class="tc-dot"></span>labs</span></div>
          <div class="ticker-card" style="background-image:url('part_1.png')"><span class="tc-num">A8</span><span class="tc-title">Community</span><span class="tc-tag"><span class="tc-dot"></span>SFITAA</span></div>
        </div>
      </div>

    </section>
    <!-- ── /Infinity Ticker ─────────────────────────────────── -->

    <footer>
        <div class="foot">
            <div class="foot1">
                <a href="#">Contact</a>
                <a href="#">Portal</a>
                <div class="map">
                    <iframe
                        src=""
                        width="500" height="300" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                    <div class="loc">
                        <h1>Our Location</h1>
                        
                    </div>
                </div>
            </div>
            <div class="foot2">
                <p>Alumni Association</p>
            </div>
        </div>
    </footer>

   
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@studio-freight/lenis/bundled/lenis.min.js"></script>
    <script src="script.js"></script>

</body>
</html>