<style>
    body { overflow-x: hidden; }
    img { max-width: 100%; }
    h1.display-2 { font-size: clamp(2.2rem, 8vw, 4.5rem); }
    h1.display-4 { font-size: clamp(2rem, 7vw, 3.5rem); }
    h2.display-5, h2.display-6 { font-size: clamp(1.6rem, 5.5vw, 2.75rem); }
    .contact-item, .contact-item div { min-width: 0; overflow-wrap: anywhere; }

    @media (max-width: 991.98px) {
        .hero .min-vh-100 { min-height: auto !important; padding: 100px 0 48px; text-align: center; }
        .hero-actions, .social-links { justify-content: center; }
        .social-links { display: flex; gap: 12px; }
        .profile-wrapper { width: min(70vw, 340px) !important; height: auto !important; aspect-ratio: 1; margin: 0 auto; }
        .profile-image { width: 100% !important; height: 100% !important; object-fit: cover; }
        .about-image { width: min(80vw, 380px); height: auto; }
    }

    @media (max-width: 575.98px) {
        .section { padding-top: 48px; padding-bottom: 48px; }
        .hero-actions .btn, .about-actions .btn, #tombol { width: 100%; }
        .contact-card { padding: 20px; }
        .form-control { font-size: 16px; }
    }
</style>