<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Give Forward — Donate</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="donation.css">
</head>
<body>

    <div class="bg-orbs" aria-hidden="true">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
    </div>

    <main class="page-wrap">

        <aside class="hero-col">
            <span class="eyebrow">Alumni Fund 2026</span>
            <h1 class="headline">Your gift funds the<br><em>next generation of scholars.</em><br>Small or large, it changes lives.</h1>
        </aside>

        <section class="form-col">
            <div class="form-card">

                <div class="card-header">
                    <div class="heart-icon">
                        <svg viewBox="0 0 24 24"><path d="M12 21C12 21 3 14.5 3 8.5C3 5.42 5.42 3 8.5 3C10.24 3 11.81 3.85 12 5C12.19 3.85 13.76 3 15.5 3C18.58 3 21 5.42 21 8.5C21 14.5 12 21 12 21Z" fill="currentColor"/></svg>
                    </div>
                    <h2>Make a donation</h2>
                </div>

                <form id="donationForm" method="POST" action="donation.php" novalidate>

                    <div class="field-row">
                        <div class="field-group">
                            <label>First name</label>
                            <input type="text" name="First_name" placeholder="Arjun">
                        </div>
                        <div class="field-group">
                            <label>Last name</label>
                            <input type="text" name="Last_name" placeholder="Sharma">
                        </div>
                    </div>

                    <div class="field-group">
                        <label>Email address</label>
                        <input type="email" name="Email" placeholder="you@example.com">
                    </div>

                    <div class="field-group">
                        <label>Enter an amount</label>
                        <div class="custom-amount-wrap">
                            <span class="rupee-sym">&#8377;</span>
                            <input type="text" name="customAmount" placeholder="Custom Amount">
                        </div>
                    </div>

                    <div class="field-group">
                        <label>Payment method</label>
                        <div class="pay-grid">
                            <label class="pay-option">
                                <input type="radio" name="pay" value="UPI">
                                <span class="pay-icon">&#9889;</span>
                                <span>UPI</span>
                            </label>
                            
                        </div>

                        <div id="upiField" style="display:none; margin-top:10px;">
                            <input type="text" name="upi_id" placeholder="Enter UPI ID (e.g. name@upi)">
                        </div>

                        <div id="cardField" style="display:none; margin-top:10px; flex-direction:column; gap:10px;">
                            
                    </div>

                    <button class="submit-btn" type="submit">
                        <span>Donate <strong>&#8377;<span id="preview">100</span></strong></span>
                        <span>&rarr;</span>
                    </button>

                    <p id="message" role="status"></p>

                </form>
            </div>
        </section>

    </main>

    <script src="donation.js"></script>
    <script>
        // Expiry auto-format
        

        document.querySelectorAll('input[name="pay"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                document.getElementById('upiField').style.display = 'none';
                
                if (this.value === 'UPI') {
                    document.getElementById('upiField').style.display = 'block';
                } 
                document.querySelectorAll('.pay-option').forEach(function(l) { l.classList.remove('active'); });
                this.closest('.pay-option').classList.add('active');
            });
        });
    </script>
</body>
</html>