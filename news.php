<?php include 'header.php'; ?>

<style>
/* =========================================
   NEWS PAGE STYLES
========================================= */

/* Hero badge */
.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    border: 1px solid rgba(245,166,35,0.4);
    color: var(--yellow);
    padding: 8px 22px;
    border-radius: 50px;
    font-size: 0.78rem;
    letter-spacing: 2.5px;
    text-transform: uppercase;
    font-weight: 800;
    background: rgba(245,166,35,0.08);
    backdrop-filter: blur(8px);
}

/* Filter tabs */
.news-filters {
    display: flex;
    justify-content: center;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 50px;
}
.news-filter-btn {
    padding: 9px 22px;
    border-radius: 50px;
    border: 1.5px solid #e2e8f0;
    background: white;
    color: var(--text-muted);
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-weight: 700;
    font-size: 0.85rem;
    cursor: pointer;
    transition: all 0.3s ease;
}
.news-filter-btn:hover,
.news-filter-btn.active {
    background: var(--navy);
    border-color: var(--navy);
    color: var(--yellow);
}

/* News card */
.news-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    border: 1px solid #e8edf3;
    transition: var(--transition-elite);
    display: flex;
    flex-direction: column;
    height: 100%;
}
.news-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 25px 50px rgba(17,24,39,0.12);
    border-color: rgba(245,166,35,0.3);
}
.news-card-img {
    position: relative;
    overflow: hidden;
}
.news-card-img img {
    width: 100%;
    height: 230px;
    object-fit: cover;
    transition: transform 0.8s cubic-bezier(0.165,0.84,0.44,1);
    display: block;
}
.news-card:hover .news-card-img img { transform: scale(1.08); }

.news-card-img-overlay {
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(17,24,39,0.15);
    opacity: 0;
    transition: var(--transition-elite);
}
.news-card:hover .news-card-img-overlay { opacity: 1; }

.news-category-tag {
    position: absolute;
    top: 16px; left: 16px;
    background: var(--yellow);
    color: var(--navy);
    font-size: 0.7rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    padding: 5px 12px;
    border-radius: 50px;
    z-index: 2;
}

.news-card-body {
    padding: 28px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}
.news-date {
    display: flex;
    align-items: center;
    gap: 7px;
    color: var(--yellow);
    font-weight: 700;
    font-size: 0.78rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 12px;
}
.news-date i { font-size: 0.75rem; }
.news-card-body h3 {
    font-family: 'Playfair Display', serif;
    color: var(--navy);
    font-size: 1.25rem;
    font-weight: 800;
    margin: 0 0 12px;
    line-height: 1.35;
    transition: color 0.3s ease;
}
.news-card:hover .news-card-body h3 { color: var(--yellow-hover); }
.news-card-body p {
    color: var(--text-muted);
    font-size: 0.92rem;
    line-height: 1.7;
    margin: 0 0 20px;
    flex-grow: 1;
}
.news-read-more {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--navy);
    font-weight: 800;
    font-size: 0.82rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    text-decoration: none;
    transition: all 0.3s ease;
    margin-top: auto;
}
.news-read-more i { transition: transform 0.3s ease; }
.news-card:hover .news-read-more {
    color: var(--yellow);
    gap: 12px;
}
.news-card:hover .news-read-more i { transform: translateX(4px); }

/* Featured card (large) */
.news-card-featured {
    grid-column: 1 / -1;
    display: grid;
    grid-template-columns: 1.4fr 1fr;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.06);
    border: 1px solid #e8edf3;
    background: white;
    transition: var(--transition-elite);
    margin-bottom: 10px;
}
.news-card-featured:hover {
    transform: translateY(-8px);
    box-shadow: 0 25px 50px rgba(17,24,39,0.12);
    border-color: rgba(245,166,35,0.3);
}
.news-card-featured .news-card-img { height: 100%; min-height: 360px; }
.news-card-featured .news-card-img img { height: 100%; min-height: 360px; }
.news-card-featured .news-card-body { padding: 50px 45px; justify-content: center; }
.news-card-featured h3 { font-size: 1.9rem; margin-bottom: 16px; }
.news-card-featured p { font-size: 1rem; margin-bottom: 25px; }

/* Newsletter strip */
.newsletter-strip {
    background: var(--navy);
    border-radius: 16px;
    padding: 50px 60px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 40px;
    margin-top: 80px;
    flex-wrap: wrap;
}
.newsletter-strip h3 {
    font-family: 'Playfair Display', serif;
    color: white;
    font-size: 1.8rem;
    font-weight: 900;
    margin: 0 0 8px;
}
.newsletter-strip p { color: #6b7280; margin: 0; font-size: 0.95rem; }
.newsletter-form {
    display: flex;
    gap: 12px;
    flex-shrink: 0;
}
.newsletter-input {
    padding: 13px 20px;
    border-radius: 8px;
    border: 1.5px solid rgba(255,255,255,0.1);
    background: rgba(255,255,255,0.06);
    color: white;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 0.95rem;
    width: 260px;
    outline: none;
    transition: all 0.3s ease;
}
.newsletter-input::placeholder { color: #6b7280; }
.newsletter-input:focus {
    border-color: var(--yellow);
    background: rgba(245,166,35,0.06);
}
.newsletter-btn {
    padding: 13px 28px;
    background: var(--yellow);
    color: var(--navy);
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-weight: 900;
    font-size: 0.9rem;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: var(--transition-elite);
    white-space: nowrap;
}
.newsletter-btn:hover {
    background: var(--yellow-hover);
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(245,166,35,0.3);
}

/* Grid */
.news-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 28px;
}

@media (max-width: 960px) {
    .news-grid { grid-template-columns: 1fr 1fr; }
    .news-card-featured { grid-template-columns: 1fr; }
    .news-card-featured .news-card-img,
    .news-card-featured .news-card-img img { min-height: 260px; height: 260px; }
    .news-card-featured .news-card-body { padding: 35px; }
    .news-card-featured h3 { font-size: 1.5rem; }
    .newsletter-strip { flex-direction: column; padding: 40px; text-align: center; }
    .newsletter-form { flex-direction: column; width: 100%; }
    .newsletter-input { width: 100%; }
}
@media (max-width: 600px) {
    .news-grid { grid-template-columns: 1fr; }
    .news-card-featured { grid-column: 1; }
}
</style>

<!-- =========================================
   HERO
========================================= -->
<section style="padding: 180px 0 100px; background: var(--navy); color: white; text-align: center; position: relative; overflow: hidden;">
    <div style="position:absolute;top:-80px;left:50%;transform:translateX(-50%);width:700px;height:500px;border-radius:50%;background:radial-gradient(circle,rgba(245,166,35,0.07) 0%,transparent 70%);pointer-events:none;"></div>

    <div class="container" style="position:relative;z-index:1;">
        <span class="hero-badge">
            <i class="fas fa-newspaper"></i> Stay Updated
        </span>
        <h1 class="playfair-title" style="color: var(--yellow); font-size: clamp(2.5rem,5vw,4rem); margin: 15px 0 20px;">News & Events</h1>
        <p style="color: #9ca3af; max-width: 550px; margin: 0 auto; font-size: 1.1rem; line-height: 1.8;">
            Stay connected with the latest happenings, achievements, and upcoming events at New Hope Adventist Academy.
        </p>
    </div>
</section>

<!-- =========================================
   NEWS SECTION
========================================= -->
<section style="padding: 90px 0 120px; background: var(--light-bg);">
    <div class="container">

        <!-- Filter tabs -->
        <div class="news-filters reveal-base">
            <button class="news-filter-btn active" onclick="filterNews(this, 'all')">All</button>
            <button class="news-filter-btn" onclick="filterNews(this, 'events')">Events</button>
            <button class="news-filter-btn" onclick="filterNews(this, 'academic')">Academic</button>
            <button class="news-filter-btn" onclick="filterNews(this, 'community')">Community</button>
            <button class="news-filter-btn" onclick="filterNews(this, 'sports')">Sports</button>
        </div>

        <!-- News grid -->
        <div class="news-grid" id="newsGrid">

            <!-- FEATURED card -->
            <div class="news-card-featured reveal-base" data-category="events">
                <div class="news-card-img">
                    <img src="https://images.unsplash.com/photo-1544928147-79723bec4d3d?auto=format&fit=crop&w=900&q=80" alt="Graduation">
                    <div class="news-card-img-overlay"></div>
                    <span class="news-category-tag">Featured</span>
                </div>
                <div class="news-card-body">
                    <div class="news-date"><i class="fas fa-calendar-alt"></i> March 10, 2026</div>
                    <h3>Annual Graduation Ceremony 2026</h3>
                    <p>A landmark moment for our school community — celebrating the remarkable achievements of our P6 candidates as they transition to secondary school with faith, resilience, and academic excellence.</p>
                    <a href="#" class="news-read-more">Read Full Story <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="news-card reveal-base" style="transition-delay:0.1s;" data-category="sports">
                <div class="news-card-img">
                    <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=600&q=80" alt="Sports">
                    <div class="news-card-img-overlay"></div>
                    <span class="news-category-tag">Sports</span>
                </div>
                <div class="news-card-body">
                    <div class="news-date"><i class="fas fa-calendar-alt"></i> April 5, 2026</div>
                    <h3>Inter-School Sports Day</h3>
                    <p>Join us for a spirited day of teamwork and physical excellence at the Bugesera Stadium — competing with schools across the district.</p>
                    <a href="#" class="news-read-more">Read Full Story <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="news-card reveal-base" style="transition-delay:0.2s;" data-category="community">
                <div class="news-card-img">
                    <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=600&q=80" alt="Charity">
                    <div class="news-card-img-overlay"></div>
                    <span class="news-category-tag">Community</span>
                </div>
                <div class="news-card-body">
                    <div class="news-date"><i class="fas fa-calendar-alt"></i> May 12, 2026</div>
                    <h3>Community Outreach Program</h3>
                    <p>Our students practice the value of service by visiting and supporting local families in Bugesera — living out the Adventist mission of love.</p>
                    <a href="#" class="news-read-more">Read Full Story <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <!-- Card 4 -->
            <div class="news-card reveal-base" style="transition-delay:0.1s;" data-category="academic">
                <div class="news-card-img">
                    <img src="https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?auto=format&fit=crop&w=600&q=80" alt="Exams">
                    <div class="news-card-img-overlay"></div>
                    <span class="news-category-tag">Academic</span>
                </div>
                <div class="news-card-body">
                    <div class="news-date"><i class="fas fa-calendar-alt"></i> June 3, 2026</div>
                    <h3>PLE Results — 100% Pass Rate</h3>
                    <p>New Hope Adventist Academy celebrates another year of academic excellence with a perfect national examination pass rate.</p>
                    <a href="#" class="news-read-more">Read Full Story <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <!-- Card 5 -->
            <div class="news-card reveal-base" style="transition-delay:0.2s;" data-category="events">
                <div class="news-card-img">
                    <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=600&q=80" alt="Open Day">
                    <div class="news-card-img-overlay"></div>
                    <span class="news-category-tag">Events</span>
                </div>
                <div class="news-card-body">
                    <div class="news-date"><i class="fas fa-calendar-alt"></i> July 19, 2026</div>
                    <h3>Open Day & Parent Expo</h3>
                    <p>Parents and prospective families are invited to tour our campus, meet our staff, and discover what makes NHAPA exceptional.</p>
                    <a href="#" class="news-read-more">Read Full Story <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <!-- Card 6 -->
            <div class="news-card reveal-base" style="transition-delay:0.3s;" data-category="academic">
                <div class="news-card-img">
                    <img src="https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=600&q=80" alt="ICT">
                    <div class="news-card-img-overlay"></div>
                    <span class="news-category-tag">Academic</span>
                </div>
                <div class="news-card-body">
                    <div class="news-date"><i class="fas fa-calendar-alt"></i> August 8, 2026</div>
                    <h3>New ICT Lab Inauguration</h3>
                    <p>We proudly unveil our state-of-the-art computer lab, equipping students with the digital skills needed for tomorrow's economy.</p>
                    <a href="#" class="news-read-more">Read Full Story <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

        </div>

        <!-- Newsletter strip -->
        <div class="newsletter-strip reveal-base">
            <div>
                <h3>Never Miss an Update</h3>
                <p>Subscribe to get school news, event reminders, and important announcements straight to your inbox.</p>
            </div>
            <form class="newsletter-form" onsubmit="handleNewsletter(event)">
                <input type="email" class="newsletter-input" placeholder="Enter your email address" required>
                <button type="submit" class="newsletter-btn">
                    <i class="fas fa-bell"></i> Subscribe
                </button>
            </form>
        </div>

    </div>
</section>

<script>
    /* Filter tabs */
    function filterNews(btn, category) {
        document.querySelectorAll('.news-filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        document.querySelectorAll('#newsGrid [data-category]').forEach(card => {
            if (category === 'all' || card.dataset.category === category) {
                card.style.display = '';
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    card.style.transition = 'all 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 50);
            } else {
                card.style.display = 'none';
            }
        });
    }

    /* Newsletter feedback */
    function handleNewsletter(e) {
        e.preventDefault();
        const btn = e.target.querySelector('.newsletter-btn');
        btn.innerHTML = '<i class="fas fa-check"></i> Subscribed!';
        btn.style.background = '#22c55e';
        setTimeout(() => {
            btn.innerHTML = '<i class="fas fa-bell"></i> Subscribe';
            btn.style.background = '';
            e.target.reset();
        }, 3000);
    }
</script>

<?php include 'footer.php'; ?>