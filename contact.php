<?php include 'header.php'; ?>

<style>
/* =========================================
   CONTACT PAGE STYLES
========================================= */

/* Info cards */
.contact-info-card {
    display: flex;
    align-items: flex-start;
    gap: 18px;
    padding: 28px;
    background: white;
    border-radius: 14px;
    border: 1px solid #e8edf3;
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
    transition: var(--transition-elite);
    margin-bottom: 20px;
}
.contact-info-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.09);
    border-color: rgba(245,166,35,0.3);
}
.contact-info-icon {
    width: 52px; height: 52px;
    border-radius: 12px;
    background: rgba(245,166,35,0.1);
    color: var(--yellow);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
    transition: var(--transition-elite);
}
.contact-info-card:hover .contact-info-icon {
    background: var(--yellow);
    color: var(--navy);
    transform: rotate(8deg) scale(1.1);
}
.contact-info-body h4 {
    color: var(--navy);
    font-size: 0.75rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin: 0 0 6px;
}
.contact-info-body a,
.contact-info-body p {
    color: var(--text-muted);
    font-size: 0.95rem;
    font-weight: 600;
    text-decoration: none;
    margin: 0;
    line-height: 1.6;
    transition: color 0.3s ease;
}
.contact-info-body a:hover { color: var(--yellow); }

/* Form card */
.contact-form-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0,0,0,0.08);
    border: 1px solid #e8edf3;
}
.contact-form-header {
    background: var(--navy);
    padding: 30px 40px;
    display: flex;
    align-items: center;
    gap: 15px;
}
.contact-form-header i {
    width: 44px; height: 44px;
    border-radius: 10px;
    background: rgba(245,166,35,0.15);
    color: var(--yellow);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.1rem;
}
.contact-form-header h3 {
    color: white;
    font-family: 'Playfair Display', serif;
    font-size: 1.4rem;
    font-weight: 800;
    margin: 0;
}
.contact-form-header p {
    color: #6b7280;
    font-size: 0.85rem;
    margin: 4px 0 0;
}
.contact-form-body { padding: 40px; }

/* Form inputs */
.cf-group { margin-bottom: 22px; }
.cf-label {
    display: block;
    font-weight: 700;
    font-size: 0.82rem;
    color: var(--navy);
    text-transform: uppercase;
    letter-spacing: 0.8px;
    margin-bottom: 8px;
}
.cf-label .req { color: var(--yellow); margin-left: 3px; }
.cf-input,
.cf-textarea,
.cf-select {
    width: 100%;
    padding: 13px 16px;
    border: 1.5px solid #e2e8f0;
    border-radius: 8px;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 0.95rem;
    color: var(--navy);
    background: #fafbfc;
    transition: all 0.3s ease;
    box-sizing: border-box;
    outline: none;
}
.cf-input:focus,
.cf-textarea:focus,
.cf-select:focus {
    border-color: var(--yellow);
    background: white;
    box-shadow: 0 0 0 4px rgba(245,166,35,0.1);
}
.cf-input::placeholder,
.cf-textarea::placeholder { color: #a0aec0; }
.cf-textarea { resize: vertical; min-height: 130px; }
.cf-select {
    cursor: pointer;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%236b7280' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 16px center;
    background-color: #fafbfc;
}
.cf-grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
}

/* Submit */
.cf-submit {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    width: 100%;
    padding: 16px;
    background: linear-gradient(90deg, #F5A623 0%, #ffc85c 50%, #F5A623 100%);
    background-size: 200% auto;
    color: var(--navy);
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-weight: 900;
    font-size: 1rem;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    animation: shimmerBtn 2.5s linear infinite;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    margin-top: 10px;
}
.cf-submit:hover {
    transform: translateY(-4px);
    box-shadow: 0 15px 40px rgba(245,166,35,0.4);
}

/* Map embed */
.map-wrap {
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    border: 1px solid #e8edf3;
    margin-top: 20px;
}

/* Social row */
.contact-socials {
    display: flex;
    gap: 10px;
    margin-top: 10px;
}
.contact-socials a {
    width: 38px; height: 38px;
    border-radius: 50%;
    background: rgba(245,166,35,0.08);
    border: 1px solid rgba(245,166,35,0.2);
    color: var(--yellow);
    display: flex; align-items: center; justify-content: center;
    font-size: 0.9rem;
    text-decoration: none;
    transition: var(--transition-elite);
}
.contact-socials a:hover {
    background: var(--yellow);
    color: var(--navy);
    transform: translateY(-4px);
}

/* Success message (hidden by default) */
.cf-success {
    display: none;
    text-align: center;
    padding: 40px;
}
.cf-success i {
    font-size: 3.5rem;
    color: var(--yellow);
    margin-bottom: 20px;
    display: block;
}

/* Responsive */
.contact-layout {
    display: grid;
    grid-template-columns: 1fr 1.6fr;
    gap: 60px;
    align-items: start;
}
@media (max-width: 900px) {
    .contact-layout { grid-template-columns: 1fr; gap: 40px; }
    .cf-grid-2 { grid-template-columns: 1fr; }
    .contact-form-body { padding: 28px; }
    .contact-form-header { padding: 24px 28px; }
}
</style>

<!-- =========================================
   HERO
========================================= -->
<section style="padding: 180px 0 100px; background: var(--navy); color: white; text-align: center; position: relative; overflow: hidden;">
    <div style="position:absolute;top:-80px;left:50%;transform:translateX(-50%);width:700px;height:500px;border-radius:50%;background:radial-gradient(circle,rgba(245,166,35,0.07) 0%,transparent 70%);pointer-events:none;"></div>

    <div class="container" style="position:relative;z-index:1;">
        <span style="display:inline-flex;align-items:center;gap:8px;border:1px solid rgba(245,166,35,0.4);color:var(--yellow);padding:8px 22px;border-radius:50px;font-size:0.78rem;letter-spacing:2.5px;text-transform:uppercase;font-weight:800;background:rgba(245,166,35,0.08);margin-bottom:20px;">
            <i class="fas fa-headset"></i> We're Here to Help
        </span>
        <h1 class="playfair-title" style="color: var(--yellow); font-size: clamp(2.5rem, 5vw, 4rem); margin: 10px 0 20px;">Contact Us</h1>
        <p style="color: #9ca3af; max-width: 550px; margin: 0 auto; font-size: 1.1rem; line-height: 1.8;">
            Have a question? We're here to help you navigate your child's future at New Hope Adventist Academy.
        </p>
    </div>
</section>

<!-- =========================================
   MAIN CONTENT
========================================= -->
<section style="padding: 100px 0 120px; background: var(--light-bg);">
    <div class="container">
        <div class="contact-layout">

            <!-- LEFT: Info -->
            <div class="reveal-base">
                <span style="background:rgba(245,166,35,0.1);color:#d98e16;padding:6px 14px;border-radius:4px;font-weight:800;text-transform:uppercase;letter-spacing:2px;font-size:0.75rem;display:inline-block;margin-bottom:15px;">Get In Touch</span>
                <h2 class="playfair-title" style="font-size: 2.5rem; font-weight: 900; margin-bottom: 10px;">Let's Talk</h2>
                <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 35px;">
                    Whether you're enquiring about admissions, academics, or general school information — our team is ready to assist you.
                </p>

                <!-- Info cards -->
                <div class="contact-info-card">
                    <div class="contact-info-icon"><i class="fas fa-envelope"></i></div>
                    <div class="contact-info-body">
                        <h4>General Inquiries</h4>
                        <a href="mailto:info@newhopeacademy.rw">info@newhopeacademy.rw</a>
                    </div>
                </div>

                <div class="contact-info-card">
                    <div class="contact-info-icon"><i class="fas fa-phone-alt"></i></div>
                    <div class="contact-info-body">
                        <h4>Admissions Office</h4>
                        <a href="tel:+250788000000">+250 788 000 000</a>
                    </div>
                </div>

                <div class="contact-info-card">
                    <div class="contact-info-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="contact-info-body">
                        <h4>Our Location</h4>
                        <p>Nyamata, Bugesera District<br>Eastern Province, Rwanda</p>
                    </div>
                </div>

                <div class="contact-info-card">
                    <div class="contact-info-icon"><i class="fas fa-clock"></i></div>
                    <div class="contact-info-body">
                        <h4>Office Hours</h4>
                        <p>Mon – Fri: 7:30am – 5:00pm<br>Saturday: 8:00am – 12:00pm</p>
                    </div>
                </div>

                <!-- Socials -->
                <p style="font-weight:700;font-size:0.82rem;text-transform:uppercase;letter-spacing:1.5px;color:var(--navy);margin:25px 0 12px;">Follow Us</p>
                <div class="contact-socials">
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    <a href="#" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                </div>

                <!-- Map -->
                <div class="map-wrap" style="margin-top:30px;">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63799.41!2d30.1!3d-2.0!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMsKwMDAnMDAuMCJTIDMwwrAwNicwMC4wIkU!5e0!3m2!1sen!2srw!4v1"
                        width="100%" height="220" style="border:0;display:block;" allowfullscreen="" loading="lazy">
                    </iframe>
                </div>
            </div>

            <!-- RIGHT: Contact Form -->
            <div class="contact-form-card reveal-base" style="transition-delay: 0.2s;">

                <div class="contact-form-header">
                    <i class="fas fa-paper-plane"></i>
                    <div>
                        <h3>Send Us a Message</h3>
                        <p>We'll get back to you within 24 hours</p>
                    </div>
                </div>

                <div class="contact-form-body">
                    <form action="#" method="POST" id="contactForm">

                        <div class="cf-grid-2">
                            <div class="cf-group">
                                <label class="cf-label">Full Name <span class="req">*</span></label>
                                <input type="text" name="name" class="cf-input" placeholder="Your full name" required>
                            </div>
                            <div class="cf-group">
                                <label class="cf-label">Phone Number</label>
                                <input type="tel" name="phone" class="cf-input" placeholder="+250 7XX XXX XXX">
                            </div>
                        </div>

                        <div class="cf-group">
                            <label class="cf-label">Email Address <span class="req">*</span></label>
                            <input type="email" name="email" class="cf-input" placeholder="your@email.com" required>
                        </div>

                        <div class="cf-group">
                            <label class="cf-label">Subject <span class="req">*</span></label>
                            <select name="subject" class="cf-select" required>
                                <option value="">Select a topic...</option>
                                <option value="admissions">Admissions Enquiry</option>
                                <option value="academics">Academic Information</option>
                                <option value="fees">School Fees & Payments</option>
                                <option value="transport">Transport Services</option>
                                <option value="general">General Question</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div class="cf-group">
                            <label class="cf-label">Your Message <span class="req">*</span></label>
                            <textarea name="message" class="cf-textarea" placeholder="Tell us how we can help you..." required></textarea>
                        </div>

                        <button type="submit" class="cf-submit">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>

                        <p style="text-align:center;margin-top:16px;color:var(--text-muted);font-size:0.83rem;display:flex;align-items:center;justify-content:center;gap:7px;">
                            <i class="fas fa-shield-alt" style="color:var(--yellow);"></i>
                            Your information is kept private and never shared.
                        </p>

                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

<script>
    /* Simple form feedback */
    document.getElementById('contactForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const btn = this.querySelector('.cf-submit');
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
        btn.disabled = true;
        setTimeout(() => {
            btn.innerHTML = '<i class="fas fa-check"></i> Message Sent!';
            btn.style.background = 'linear-gradient(90deg, #22c55e, #16a34a)';
            btn.style.animation = 'none';
            setTimeout(() => {
                btn.innerHTML = '<i class="fas fa-paper-plane"></i> Send Message';
                btn.style.background = '';
                btn.style.animation = '';
                btn.disabled = false;
                this.reset();
            }, 3000);
        }, 1500);
    });
</script>

<?php include 'footer.php'; ?>