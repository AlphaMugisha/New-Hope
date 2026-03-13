document.addEventListener("DOMContentLoaded", function() {
    // Scroll Animation Observer
    const observerOptions = { 
        threshold: 0.15, 
        rootMargin: "0px 0px -50px 0px" 
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => { 
            if (entry.isIntersecting) { 
                entry.target.classList.add('active'); 
                // Stop observing once animated
                observer.unobserve(entry.target);
            } 
        });
    }, observerOptions);
    
    // Grab everything with the reveal class
    document.querySelectorAll('.reveal-base').forEach(el => observer.observe(el));
});