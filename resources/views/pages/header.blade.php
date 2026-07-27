<nav class="navbar navbar-expand-lg bg-white sticky-top">
  <div class="container">
    <a class="navbar-brand" href="{{ url('/') }}">
      <img src="{{ asset('images/logo.png') }}" width="90" alt="Logo">
    </a>

    <!-- Desktop menu -->
    <ul class="navbar-nav mx-auto gap-lg-4 text-center d-none d-lg-flex flex-lg-row">
      <li class="nav-item"><a class="nav-link active-link" href="#home">Home</a></li>
      <li class="nav-item"><a class="nav-link" href="{{ url('/about') }}">About</a></li>
      <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
      <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
      <li class="nav-item"><a class="nav-link" href="#testimonials">Testimonials</a></li>
      <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
    </ul>
    <a href="{{ url('/login') }}" class="btn btn-pink d-none d-lg-inline-block">START SALE</a>

    <!-- Toggler for tablet/mobile -->
    <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu" aria-controls="mobileMenu">
      <i class="fa-solid fa-bars"></i>
    </button>
  </div>
</nav>


<div class="offcanvas offcanvas-end" tabindex="-1" id="mobileMenu">
  <div class="offcanvas-header">
    <a class="navbar-brand mb-0" href="{{ url('/') }}">
      <img src="{{ asset('images/logo.png') }}" width="90" alt="Logo">
    </a>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <ul class="navbar-nav">
      <li class="nav-item"><a class="nav-link active-link" href="#home" data-bs-dismiss="offcanvas">Home</a></li>
      <li class="nav-item"><a class="nav-link" href="#about" data-bs-dismiss="offcanvas">About</a></li>
      <li class="nav-item"><a class="nav-link" href="#features" data-bs-dismiss="offcanvas">Features</a></li>
      <li class="nav-item"><a class="nav-link" href="#services" data-bs-dismiss="offcanvas">Services</a></li>
      <li class="nav-item"><a class="nav-link" href="#testimonials" data-bs-dismiss="offcanvas">Testimonials</a></li>
      <li class="nav-item"><a class="nav-link" href="#contact" data-bs-dismiss="offcanvas">Contact</a></li>
    </ul>
    <a href="{{ url('/login') }}" class="btn btn-pink">START SALE</a>
  </div>
</div>