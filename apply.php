<?php include 'header.php'; ?>

<style>
/* =========================================
   APPLY PAGE STYLES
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
    margin-bottom: 20px;
}

/* Form card */
.apply-card {
    background: white;
    max-width: 820px;
    margin: 0 auto;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.08);
    overflow: hidden;
    border: 1px solid #e8edf3;
}

/* Form section headers */
.form-section-title {
    display: flex;
    align-items: center;
    gap: 12px;
    color: var(--navy);
    font-family: 'Playfair Display', serif;
    font-size: 1.25rem;
    font-weight: 800;
    padding-bottom: 15px;
    border-bottom: 2px solid var(--yellow);
    margin-bottom: 28px;
}
.form-section-title i {
    width: 40px; height: 40px;
    border-radius: 50%;
    background: rgba(245,166,35,0.12);
    color: var(--yellow);
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem;
    flex-shrink: 0;
}

/* Form parts */
.form-part {
    padding: 40px 50px;
    border-bottom: 1px solid #f1f5f9;
}
.form-part:last-child { border-bottom: none; }

/* Progress bar at top of card */
.form-progress {
    display: flex;
    background: var(--navy);
    padding: 0;
}
.form-progress-step {
    flex: 1;
    text-align: center;
    padding: 16px 10px;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: #4b5563;
    border-bottom: 3px solid transparent;
    transition: all 0.3s ease;
    cursor: default;
}
.form-progress-step.active {
    color: var(--yellow);
    border-bottom-color: var(--yellow);
}
.form-progress-step span {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

/* Form grid */
.form-grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 22px;
    margin-bottom: 22px;
}
.form-grid-1 {
    margin-bottom: 22px;
}

/* Labels */
.form-label {
    display: block;
    font-weight: 700;
    font-size: 0.85rem;
    color: var(--navy);
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: 0.8px;
}
.form-label .required { color: var(--yellow); margin-left: 3px; }

/* Inputs, selects, textareas */
.form-input,
.form-select,
.form-textarea {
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
.form-input:focus,
.form-select:focus,
.form-textarea:focus {
    border-color: var(--yellow);
    background: white;
    box-shadow: 0 0 0 4px rgba(245,166,35,0.1);
}
.form-input::placeholder,
.form-textarea::placeholder { color: #a0aec0; }
.form-select { cursor: pointer; appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%236b7280' d='M6 8L1 3h10z'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 16px center; }
.form-textarea { resize: vertical; min-height: 100px; }

/* Radio / gender */
.radio-group {
    display: flex;
    gap: 16px;
    padding: 6px 0;
}
.radio-option {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 22px;
    border: 1.5px solid #e2e8f0;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-weight: 600;
    font-size: 0.9rem;
    color: var(--navy);
    flex: 1;
    justify-content: center;
    background: #fafbfc;
}
.radio-option:hover {
    border-color: var(--yellow);
    background: rgba(245,166,35,0.05);
}
.radio-option input[type="radio"] { accent-color: var(--yellow); width: 16px; height: 16px; }
.radio-option.selected {
    border-color: var(--yellow);
    background: rgba(245,166,35,0.08);
    color: var(--yellow-hover);
}

/* Submit area */
.form-submit-area {
    padding: 40px 50px;
    background: #f8fafc;
    border-top: 1px solid #e8edf3;
    text-align: center;
}
.btn-submit {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    width: 100%;
    max-width: 400px;
    padding: 18px 40px;
    background: linear-gradient(90deg, #F5A623 0%, #ffc85c 50%, #F5A623 100%);
    background-size: 200% auto;
    color: var(--navy);
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-weight: 900;
    font-size: 1.05rem;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    animation: shimmerBtn 2.5s linear infinite;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    letter-spacing: 0.3px;
}
.btn-submit:hover {
    transform: translateY(-4px);
    box-shadow: 0 15px 40px rgba(245,166,35,0.4);
}
.submit-note {
    margin-top: 16px;
    color: var(--text-muted);
    font-size: 0.85rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
}
.submit-note i { color: var(--yellow); }

/* Responsive */
@media (max-width: 640px) {
    .form-part { padding: 30px 22px; }
    .form-submit-area { padding: 30px 22px; }
    .form-grid-2 { grid-template-columns: 1fr; }
    .radio-group { flex-direction: column; }
    .form-progress-step span { flex-direction: column; gap: 4px; }
}
</style>

<!-- =========================================
   HERO
========================================= -->
<section style="padding: 180px 0 80px; background: var(--navy); color: white; text-align: center; position: relative; overflow: hidden;">
    <!-- Subtle background glow -->
    <div style="position:absolute;top:-100px;left:50%;transform:translateX(-50%);width:600px;height:600px;border-radius:50%;background:radial-gradient(circle,rgba(245,166,35,0.07) 0%,transparent 70%);pointer-events:none;"></div>

    <div class="container" style="position:relative;z-index:1;">
        <span class="hero-badge">
            <i class="fas fa-graduation-cap"></i> Enrollment 2026
        </span>
        <h1 class="playfair-title" style="color: var(--yellow); font-size: clamp(2.5rem, 5vw, 4rem); margin: 10px 0 20px;">Online Application</h1>
        <p style="color: #9ca3af; max-width: 550px; margin: 0 auto; font-size: 1.1rem; line-height: 1.8;">
            Take the first step toward a bright future. Fill out the form below to register your child at NHAPA.
        </p>

        <!-- Step indicators -->
        <div style="display:flex;justify-content:center;align-items:center;gap:8px;margin-top:40px;flex-wrap:wrap;">
            <div style="display:flex;align-items:center;gap:8px;background:rgba(245,166,35,0.1);border:1px solid rgba(245,166,35,0.3);border-radius:50px;padding:8px 18px;">
                <span style="width:22px;height:22px;border-radius:50%;background:var(--yellow);color:var(--navy);font-weight:900;font-size:0.75rem;display:flex;align-items:center;justify-content:center;">1</span>
                <span style="color:var(--yellow);font-size:0.8rem;font-weight:700;">Student Info</span>
            </div>
            <i class="fas fa-chevron-right" style="color:#4b5563;font-size:0.7rem;"></i>
            <div style="display:flex;align-items:center;gap:8px;background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:50px;padding:8px 18px;">
                <span style="width:22px;height:22px;border-radius:50%;background:rgba(255,255,255,0.1);color:#6b7280;font-weight:900;font-size:0.75rem;display:flex;align-items:center;justify-content:center;">2</span>
                <span style="color:#6b7280;font-size:0.8rem;font-weight:700;">Parent Info</span>
            </div>
            <i class="fas fa-chevron-right" style="color:#4b5563;font-size:0.7rem;"></i>
            <div style="display:flex;align-items:center;gap:8px;background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:50px;padding:8px 18px;">
                <span style="width:22px;height:22px;border-radius:50%;background:rgba(255,255,255,0.1);color:#6b7280;font-weight:900;font-size:0.75rem;display:flex;align-items:center;justify-content:center;">3</span>
                <span style="color:#6b7280;font-size:0.8rem;font-weight:700;">Submit</span>
            </div>
        </div>
    </div>
</section>

<!-- =========================================
   FORM SECTION
========================================= -->
<section style="padding: 80px 0 100px; background: var(--light-bg);">
    <div class="container">
        <div class="apply-card reveal-base">

            <form action="process_application.php" method="POST">

                <!-- PART 1: Student Info -->
                <div class="form-part">
                    <div class="form-section-title">
                        <i class="fas fa-child"></i>
                        Student Information
                    </div>

                    <div class="form-grid-2">
                        <div>
                            <label class="form-label">Child's Full Name <span class="required">*</span></label>
                            <input type="text" name="student_name" class="form-input" placeholder="e.g. Amani Uwase" required>
                        </div>
                        <div>
                            <label class="form-label">Date of Birth <span class="required">*</span></label>
                            <input type="date" name="dob" class="form-input" required>
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div>
                            <label class="form-label">Applying for Level <span class="required">*</span></label>
                            <select name="level" class="form-select" required>
                                <option value="">Select Level...</option>
                                <option value="nursery">Nursery</option>
                                <option value="p1">Primary 1 (P1)</option>
                                <option value="p2">Primary 2 (P2)</option>
                                <option value="p3">Primary 3 (P3)</option>
                                <option value="p4">Primary 4 (P4)</option>
                                <option value="p5">Primary 5 (P5)</option>
                                <option value="p6">Primary 6 (P6)</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Gender <span class="required">*</span></label>
                            <div class="radio-group">
                                <label class="radio-option" id="label-male">
                                    <input type="radio" name="gender" value="male"> Male
                                </label>
                                <label class="radio-option" id="label-female">
                                    <input type="radio" name="gender" value="female"> Female
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- PART 2: Parent Info -->
                <div class="form-part">
                    <div class="form-section-title">
                        <i class="fas fa-user-friends"></i>
                        Parent / Guardian Information
                    </div>

                    <div class="form-grid-1">
                        <label class="form-label">Parent's Full Name <span class="required">*</span></label>
                        <input type="text" name="parent_name" class="form-input" placeholder="e.g. Jean Pierre Hakizimana" required>
                    </div>

                    <div class="form-grid-2">
                        <div>
                            <label class="form-label">Phone Number <span class="required">*</span></label>
                            <input type="tel" name="phone" class="form-input" placeholder="+250 7XX XXX XXX" required>
                        </div>
                        <div>
                            <label class="form-label">Email Address <span class="required">*</span></label>
                            <input type="email" name="email" class="form-input" placeholder="parent@email.com" required>
                        </div>
                    </div>

                    <div class="form-grid-1">
                        <label class="form-label">Residential Address (Cell / Village)</label>
                        <textarea name="address" class="form-textarea" placeholder="e.g. Nyamata Sector, Bugesera District"></textarea>
                    </div>
                </div>

                <!-- PART 3: Submit -->
                <div class="form-submit-area">
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-paper-plane"></i>
                        Submit Registration Application
                    </button>
                    <p class="submit-note">
                        <i class="fas fa-shield-alt"></i>
                        Your information is secure. Our admissions office will contact you within 48 hours.
                    </p>
                </div>

            </form>
        </div>
    </div>
</section>

<script>
    /* Radio button visual selection */
    document.querySelectorAll('.radio-option input[type="radio"]').forEach(radio => {
        radio.addEventListener('change', () => {
            document.querySelectorAll('.radio-option').forEach(l => l.classList.remove('selected'));
            radio.closest('.radio-option').classList.add('selected');
        });
    });
</script>

<?php include 'footer.php'; ?>