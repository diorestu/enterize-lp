<!-- ======= Google Font =======-->
<link rel="preconnect" href="https://fonts.googleapis.com/">
<link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin="">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&amp;display=swap" rel="stylesheet">
<!-- End Google Font-->

<!-- ======= Styles =======-->
<link href="assets/vendors/bootstrap/bootstrap.min.css" rel="stylesheet">
<link href="assets/vendors/bootstrap-icons/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="assets/vendors/glightbox/glightbox.min.css" rel="stylesheet">
<link href="assets/vendors/swiper/swiper-bundle.min.css" rel="stylesheet">
<link href="assets/vendors/aos/aos.css" rel="stylesheet">
<!-- End Styles-->

<!-- ======= Theme Style =======-->
<link href="assets/css/style.css" rel="stylesheet">
<!-- End Theme Style-->

<!-- ======= Apply theme =======-->
<script>
    // Apply the theme as early as possible to avoid flicker
    (function() {
        const storedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-bs-theme', storedTheme);
    })();
</script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lipis/flag-icons@6.6.6/css/flag-icons.min.css" />
<script type="application/ld+json">
    {
    "@context": "https://schema.org",
    "@type": "ProfessionalService",
    "name": "Enterize Consulting",
    "url": "{{ url('/') }}",
    "logo": "{{ asset('assets/img/logo.png') }}",
    "description": "{{ $seo->description }}",
    "address": {
        "@type": "PostalAddress",
        "addressLocality": "Denpasar",
        "addressRegion": "Bali",
        "addressCountry": "ID"
    },
    "priceRange": "$$$"
    }
</script>
