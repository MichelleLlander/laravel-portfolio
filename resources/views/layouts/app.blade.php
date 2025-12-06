<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title') – Michelle Llander Portfolio</title>

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

  <!-- Custom Styles -->
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">

  <!-- Enhanced Pink Theme Styles -->
  <style>
    :root {
      scroll-behavior: smooth;
      --transition-speed: 0.3s;
      --pink-primary: #ff69b4;
      --pink-secondary: #ffc0cb;
      --pink-light: #fff0f5;
      --pink-dark: #d63384;
    }

    body {
      background-color: var(--pink-light);
      font-family: 'Poppins', sans-serif;
    }

    /* Navbar */
    .navbar {
      background: linear-gradient(90deg, var(--pink-primary), var(--pink-secondary));
    }
    .navbar-brand, .nav-link {
      color: #fff !important;
      font-weight: 600;
    }
    .nav-link:hover {
      color: var(--pink-dark) !important;
    }

    /* Dropdown menus */
    .dropdown-menu {
      background-color: var(--pink-secondary);
      border: none;
    }
    .dropdown-item {
      color: #6a1b4d;
      transition: background-color var(--transition-speed) ease;
    }
    .dropdown-item:hover {
      background-color: var(--pink-primary);
      color: #fff;
    }

    /* Buttons */
    .btn-primary {
      background-color: var(--pink-primary);
      border-color: var(--pink-primary);
      color: #fff;
      border-radius: 30px;
      font-weight: 600;
    }
    .btn-primary:hover {
      background-color: #ff85c1;
      border-color: #ff85c1;
      transform: translateY(-2px);
      box-shadow: 0 6px 12px rgba(255,105,180,0.4);
    }

    .btn-outline-secondary {
      border-color: var(--pink-primary);
      color: var(--pink-primary);
      border-radius: 30px;
      font-weight: 600;
    }
    .btn-outline-secondary:hover {
      background-color: var(--pink-primary);
      color: #fff;
    }

    /* Links */
    a { color: var(--pink-primary); }
    a:hover { color: var(--pink-dark); }

    /* Footer */
    footer {
      background: var(--pink-primary);
      color: #fff;
      padding: 1rem 0;
      text-align: center;
    }
    footer a {
      color: var(--pink-light);
    }
    footer a:hover {
      color: var(--pink-secondary);
    }

    /* Floating Buttons */
    #back-to-top, #theme-toggle {
      position: fixed;
      z-index: 999;
      width: 44px;
      height: 44px;
      font-size: 1.2rem;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    #back-to-top {
      bottom: 20px;
      right: 20px;
      opacity: 0;
      pointer-events: none;
      transition: opacity var(--transition-speed) ease;
    }
    #back-to-top.show {
      opacity: 1;
      pointer-events: auto;
    }
    #theme-toggle {
      bottom: 74px;
      right: 20px;
    }

    /* Button hover animation */
    .btn {
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 12px rgba(255,105,180,0.3);
    }

    /* Reduced motion preference */
    @media (prefers-reduced-motion: reduce) {
      html { scroll-behavior: auto; }
      .btn, a { transition: none !important; }
    }
  </style>

  @stack('styles')
</head>
<body role="document">

  @include('partials.header')

  <main role="main">
    @yield('content')
  </main>

  @include('partials.footer')

  <!-- Back to Top Button -->
  <button id="back-to-top" class="btn btn-primary shadow" title="Back to top" aria-label="Back to top">
    <i class="fas fa-arrow-up"></i>
  </button>

  <!-- Theme Toggle Button -->
  <button id="theme-toggle" class="btn btn-outline-secondary shadow" title="Switch Theme" aria-label="Toggle theme">
    <i class="fas fa-moon"></i>
  </button>

  <!-- Bootstrap Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Back to Top Script -->
  <script>
    const backToTop = document.getElementById('back-to-top');
    window.addEventListener('scroll', () => {
      if (window.scrollY > 300) {
        backToTop.classList.add('show');
      } else {
        backToTop.classList.remove('show');
      }
    });
    backToTop.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  </script>

  <!-- Dropdown Submenu Fix -->
  <script>
    document.querySelectorAll('.dropdown-submenu > .dropdown-toggle').forEach(el => {
      el.addEventListener('click', e => {
        e.preventDefault();
        e.stopPropagation();
        const submenu = el.nextElementSibling;
        document.querySelectorAll('.dropdown-submenu .dropdown-menu.show').forEach(openMenu => {
          if (openMenu !== submenu) openMenu.classList.remove('show');
        });
        if (submenu && submenu.classList.contains('dropdown-menu')) {
          submenu.classList.toggle('show');
        }
      });
    });

    document.addEventListener('click', e => {
      document.querySelectorAll('.dropdown-submenu .dropdown-menu.show').forEach(submenu => {
        if (!submenu.contains(e.target)) submenu.classList.remove('show');
      });
    });
  </script>

  <!-- Theme Toggle Script -->
  <script>
    const toggleBtn = document.getElementById('theme-toggle');
    const html = document.documentElement;

    function applyTheme(theme) {
      html.setAttribute('data-bs-theme', theme);
      localStorage.setItem('theme', theme);
      toggleBtn.innerHTML = theme === 'dark'
        ? '<i class="fas fa-sun"></i>'
        : '<i class="fas fa-moon"></i>';
      toggleBtn.setAttribute('title', theme === 'dark' ? 'Switch to Light Mode' : 'Switch to Dark Mode');
    }

    const savedTheme = localStorage.getItem('theme');
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    applyTheme(savedTheme || (prefersDark ? 'dark' : 'light'));

    toggleBtn.addEventListener('click', () => {
      const current = html.getAttribute('data-bs-theme');
      applyTheme(current === 'dark' ? 'light' : 'dark');
    });
  </script>

  @stack('scripts')
</body>
</html>
