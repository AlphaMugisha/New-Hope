<?php include 'header.php'; ?>

<header id="home" class="hero" style="height: 100vh; background: var(--navy); position: relative; display: flex; flex-direction: column; justify-content: center; align-items: center; padding-top: 80px; overflow: hidden;">
    <video autoplay loop muted playsinline style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: 1;">
        <source src="school_video.mp4" type="video/mp4">
    </video>
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(180deg, rgba(17,24,39,0.7) 0%, rgba(17,24,39,0.98) 100%); z-index: 2;"></div>

    <div style="position: relative; z-index: 3; text-align: center; max-width: 1000px; padding: 0 20px;">
        <div class="reveal-base active">
            <span class="badge-yellow">
                <i class="fas fa-cross" style="margin-right: 5px;"></i> Excellence in Bugesera
            </span>
            <h1 style="color: var(--yellow); font-size: clamp(3rem, 7vw, 6rem); font-weight: 900; line-height: 1; margin: 0 0 30px; text-transform: uppercase; font-family: 'Playfair Display', serif;">
                NEW HOPE<br>ADVENTIST ACADEMY
            </h1>
            <p style="color: #cbd5e1; font-size: 1.25rem; line-height: 1.8; max-width: 800px; margin: 0 auto 50px;">
                Where Faith Meets Excellence. We are dedicated to nurturing God-fearing, bilingual, and globally ready leaders for the 21st century.
            </p>
            <div style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">
                <a href="apply.php" class="btn-solid">Start Application</a>
                <a href="#our-story" class="btn-outline">Discover Our Legacy</a>
            </div>
        </div>
    </div>
</header>

<section style="background: var(--navy); padding: 40px 0; border-bottom: 1px solid rgba(255,255,255,0.05);">
    <div class="container">
        <div class="reveal-base active" style="display: flex; justify-content: space-around; flex-wrap: wrap; gap: 30px; text-align: center;">
            <div class="stat-item">
                <h3>350+</h3>
                <p style="color: #9ca3af; letter-spacing: 2px; text-transform: uppercase; font-size: 0.8rem; font-weight: 700; margin: 8px 0 0;">Active Students</p>
            </div>
            <div class="stat-item">
                <h3>28</h3>
                <p style="color: #9ca3af; letter-spacing: 2px; text-transform: uppercase; font-size: 0.8rem; font-weight: 700; margin: 8px 0 0;">Years of Excellence</p>
            </div>
            <div class="stat-item">
                <h3>100%</h3>
                <p style="color: #9ca3af; letter-spacing: 2px; text-transform: uppercase; font-size: 0.8rem; font-weight: 700; margin: 8px 0 0;">PLE Pass Rate</p>
            </div>
            <div class="stat-item">
                <h3>3</h3>
                <p style="color: #9ca3af; letter-spacing: 2px; text-transform: uppercase; font-size: 0.8rem; font-weight: 700; margin: 8px 0 0;">Languages Taught</p>
            </div>
        </div>
    </div>
</section>

<section id="our-story" style="padding: 140px 0; background: var(--light-bg); overflow: hidden;">
    <div class="container">
        <div class="trust-split-layout">
            <div class="reveal-base">
                <span class="badge-yellow">Established 1998</span>
                <h2 class="playfair-title" style="font-size: 3.5rem;">A Legacy of Faith & Learning</h2>
                <p style="color: var(--text-muted); font-size: 1.15rem; line-height: 1.8; margin-bottom: 25px;">
                    Founded by dedicated Adventist parents, NHAPA provides an environment where children grow deeply in character and faith.
                </p>
                <div style="display: grid; grid-template-columns: 1fr; gap: 20px; margin-top: 40px;">
                    <div class="premium-card" style="text-align: left; padding: 30px;">
                        <h3 style="font-family: 'Playfair Display'; color: var(--navy);"><i class="fas fa-eye" style="color: var(--yellow);"></i> Our Vision</h3>
                        <p>To be a leading center of educational excellence where students are restored to the image of God.</p>
                    </div>
                    <div class="premium-card" style="text-align: left; padding: 30px;">
                        <h3 style="font-family: 'Playfair Display'; color: var(--navy);"><i class="fas fa-bullseye" style="color: var(--navy);"></i> Our Mission</h3>
                        <p>To provide a holistic, quality, and Christ-centered education for productive service.</p>
                    </div>
                </div>
            </div>
            <div class="reveal-base" style="position: relative;">
                <div style="position: absolute; width: 100%; height: 100%; border: 4px solid var(--navy); top: -30px; right: -30px; z-index: 1; border-radius: 12px;"></div>
                <img src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=800&q=80" style="width: 100%; position: relative; z-index: 2; border-radius: 12px; box-shadow: var(--shadow-hover);" alt="Campus">
            </div>
        </div>
    </div>
</section>

<section style="padding: 140px 0; background: white;">
    <div class="container" style="display: grid; grid-template-columns: 1fr 1.2fr; gap: 80px; align-items: center;">
        <div class="reveal-base" style="position: relative;">
            <div style="position: absolute; width: 100%; height: 100%; border: 4px solid var(--yellow); top: 30px; left: -30px; z-index: 1; border-radius: 12px;"></div>
            <img src="https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=800&q=80" style="width: 100%; position: relative; z-index: 2; border-radius: 12px; box-shadow: var(--shadow-hover);" alt="Headteacher">
        </div>
        <div class="reveal-base">
            <span class="badge-yellow">Leadership</span>
            <h2 class="playfair-title" style="font-size: 3rem;">A Message From The Desk</h2>
            <p style="color: var(--text-muted); font-size: 1.15rem; line-height: 1.8; border-left: 4px solid var(--yellow); padding-left: 20px;">
                "Education is not merely about preparing for national exams; it is about restoring the image of God in our youth."
            </p>
            <div style="display: flex; align-items: center; gap: 20px; margin-top: 40px;">
                <img src="https://upload.wikimedia.org/wikipedia/commons/f/fa/Signature_of_John_Hancock.svg" style="height: 60px; opacity: 0.8; filter: contrast(1.2);">
                <div>
                    <h4 style="color: var(--navy); font-weight: 800; margin: 0;">Dr. Sarah Mutoni</h4>
                    <p style="color: #9ca3af; text-transform: uppercase; font-size: 0.8rem; font-weight: 700;">Head of School</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section style="padding: 140px 0; background: var(--light-bg); overflow: hidden;">
    <div class="container">
        <div class="trust-split-layout">
            <div style="position: sticky; top: 120px;" class="reveal-base">
                <span class="badge-yellow">The NHA Advantage</span>
                <h2 class="playfair-title" style="font-size: 3.5rem;">Why Parents Trust Us</h2>
                <p style="color: var(--text-muted); font-size: 1.15rem; line-height: 1.8;">Choosing NHAPA guarantees peace of mind while fostering excellence.</p>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px;">
                <div class="trust-card reveal-base">
                    <div class="trust-icon"><i class="fas fa-bible"></i></div>
                    <h3>Spiritual Growth</h3>
                    <p>Daily devotions and strong moral character development.</p>
                </div>
                <div class="trust-card offset-down reveal-base">
                    <div class="trust-icon"><i class="fas fa-language"></i></div>
                    <h3>Bilingual Mastery</h3>
                    <p>Absolute fluency in both English and French.</p>
                </div>
                <div class="trust-card reveal-base">
                    <div class="trust-icon"><i class="fas fa-laptop-code"></i></div>
                    <h3>ICT Integration</h3>
                    <p>Modern computer labs preparing students for a digital economy.</p>
                </div>
                <div class="trust-card offset-down reveal-base">
                    <div class="trust-icon"><i class="fas fa-bus"></i></div>
                    <h3>Safe Transport</h3>
                    <p>Highly reliable and monitored school bus services.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section style="padding: 140px 0; background: white;">
    <div class="container">
        <h2 class="section-title reveal-base">Our Premium Facilities</h2>
        <div class="grid-4">
            <div class="premium-card reveal-base"><i class="fas fa-book-reader"></i><h3>Modern Library</h3><p>Vast academic & spiritual resources.</p></div>
            <div class="premium-card reveal-base" style="transition-delay: 0.1s;"><i class="fas fa-microscope"></i><h3>Science Lab</h3><p>Practical learning environments.</p></div>
            <div class="premium-card reveal-base" style="transition-delay: 0.2s;"><i class="fas fa-running"></i><h3>Sports Arena</h3><p>Professional football & track fields.</p></div>
            <div class="premium-card reveal-base" style="transition-delay: 0.3s;"><i class="fas fa-keyboard"></i><h3>Computer Lab</h3><p>High-speed internet & coding tools.</p></div>
        </div>
    </div>
</section>

<section id="admissions" class="cta-section-upgraded" style="padding: 160px 0; color: white; text-align: center; position: relative; background: linear-gradient(160deg, rgba(10,15,28,0.96) 0%, rgba(17,24,39,0.92) 60%, rgba(30,20,5,0.97) 100%), url('image.jpg'); background-size: cover; background-position: center; background-attachment: fixed; overflow: hidden;">
    <div class="container" style="position:relative;z-index:2;">
        <div class="cta-slots">
            <span class="slot-counter"><span class="slot-dot"></span> Enrolment Open — 2026 Academic Year</span>
        </div>
        <h2 class="cta-title" style="font-family:'Playfair Display'; font-size:4rem; font-weight:900;">Secure Your Child's<br><span style="color:#F5A623;font-style:italic;">Future Today.</span></h2>
        <div class="cta-actions" style="display:flex; gap:18px; justify-content:center; margin-top: 40px;">
            <a href="apply.php" class="cta-btn-primary">Start Application Form</a>
            <a href="contact.php" class="cta-btn-secondary">Talk to Admissions</a>
        </div>
    </div>
</section>

<script>
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
                if (entry.target.classList.contains('cta-section-upgraded')) {
                    entry.target.classList.add('cta-visible');
                }
            }
        });
    }, { threshold: 0.15 });
    document.querySelectorAll('.reveal-base, .cta-section-upgraded').forEach(el => revealObserver.observe(el));
</script>

<?php include 'footer.php'; ?>