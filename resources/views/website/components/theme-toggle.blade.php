<button id="theme-toggle" class="btn btn-link nav-link" style="border: none; outline: none; cursor: pointer; color: #6c757d;">
    <i id="theme-icon" class="fas fa-sun"></i>
</button>

<style>
    body.dark-mode {
        background-color: #121212 !important;
        color: #f8f9fa !important;
    }
    
    body.dark-mode .navbar {
        background-color: #1a1a1a !important;
        border-bottom: 1px solid #2d2d2d !important;
    }

    body.dark-mode .navbar .nav-link,
    body.dark-mode .navbar-brand {
        color: #f8f9fa !important;
    }

    body.dark-mode .card,
    body.dark-mode footer,
    body.dark-mode section, 
    body.dark-mode header.hero-section,
    body.dark-mode div.bg-white,
    body.dark-mode div.bg-light,
    body.dark-mode .brand-loop-section {
        background-color: #1a1a1a !important;
        color: #f8f9fa !important;
        border-color: #2d2d2d !important;
    }

    body.dark-mode input.form-control,
    body.dark-mode select.form-select,
    body.dark-mode select.form-control,
    body.dark-mode textarea.form-control,
    body.dark-mode .input-group-text {
        background-color: #121212 !important;
        color: #f8f9fa !important;
        border-color: #3d3d3d !important;
    }

    body.dark-mode input.form-control::placeholder,
    body.dark-mode textarea.form-control::placeholder {
        color: #888888 !important;
    }

    body.dark-mode input.form-control:focus,
    body.dark-mode select.form-select:focus,
    body.dark-mode textarea.form-control:focus {
        background-color: #121212 !important;
        color: #f8f9fa !important;
        border-color: #666666 !important;
        box-shadow: none !important;
    }

    body.dark-mode .brand-slider::before {
        background: linear-gradient(to right, #1a1a1a, rgba(26, 26, 26, 0)) !important;
    }

    body.dark-mode .brand-slider::after {
        background: linear-gradient(to left, #1a1a1a, rgba(26, 26, 26, 0)) !important;
    }

    body.dark-mode .text-dark, 
    body.dark-mode .text-secondary,
    body.dark-mode .text-muted {
        color: #b0b0b0 !important;
    }

    body.dark-mode h1, 
    body.dark-mode h2, 
    body.dark-mode h3, 
    body.dark-mode h4, 
    body.dark-mode h5, 
    body.dark-mode h6,
    body.dark-mode h1.text-dark,
    body.dark-mode h2.text-dark {
        color: #ffffff !important;
    }

    body.dark-mode p,
    body.dark-mode span,
    body.dark-mode label,
    body.dark-mode a:not(.btn) {
        color: #f8f9fa !important;
    }

    body.dark-mode .btn-dark {
        background-color: #f8f9fa !important;
        color: #121212 !important;
        border-color: #f8f9fa !important;
    }

    body.dark-mode .btn-outline-dark {
        color: #f8f9fa !important;
        border-color: #f8f9fa !important;
    }

    body.dark-mode .btn-outline-dark:hover {
        background-color: #f8f9fa !important;
        color: #121212 !important;
    }
</style>

<script>    
    const toggleButton = document.getElementById('theme-toggle');
    const icon = document.getElementById('theme-icon');
    const currentTheme = localStorage.getItem('theme');

    if (currentTheme === 'dark') {
        document.body.classList.add('dark-mode');
        icon.classList.replace('fa-sun', 'fa-moon');
    }

    toggleButton.addEventListener('click', () => {
        document.body.classList.toggle('dark-mode');
        
        if (document.body.classList.contains('dark-mode')) {
            localStorage.setItem('theme', 'dark');
            icon.classList.replace('fa-sun', 'fa-moon');
        } else {
            localStorage.setItem('theme', 'light');
            icon.classList.replace('fa-moon', 'fa-sun');
        }
    });
</script>