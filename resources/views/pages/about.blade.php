@extends('layouts.app')

@section('content')

<!-- Link External CSS File -->
<link rel="stylesheet" href="{{ asset('css/home_css.css') }}">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-white sticky-top">
  <div class="container">
    <a class="navbar-brand" href="{{ url('/') }}">
      <img src="{{ asset('images/logo.png') }}" width="90" alt="Logo">
    </a>

    <!-- Desktop menu -->
    <ul class="navbar-nav mx-auto gap-lg-4 text-center d-none d-lg-flex flex-lg-row">
      <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Home</a></li>
      <li class="nav-item"><a class="nav-link active-link" href="{{ url('/about') }}">About</a></li>
      <li class="nav-item"><a class="nav-link" href="{{ url('/#features') }}">Features</a></li>
      <li class="nav-item"><a class="nav-link" href="{{ url('/#services') }}">Services</a></li>
      <li class="nav-item"><a class="nav-link" href="{{ url('/#testimonials') }}">Testimonials</a></li>
      <li class="nav-item"><a class="nav-link" href="{{ url('/#contact') }}">Contact</a></li>
    </ul>
    <a href="{{ url('/login') }}" class="btn btn-pink d-none d-lg-inline-block">START SALE</a>

    <!-- Toggler for tablet/mobile -->
    <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu" aria-controls="mobileMenu">
      <i class="fa-solid fa-bars"></i>
    </button>
  </div>
</nav>

<!-- OFFCANVAS MENU -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="mobileMenu">
  <div class="offcanvas-header">
    <a class="navbar-brand mb-0" href="{{ url('/') }}">
      <img src="{{ asset('images/logo.png') }}" width="90" alt="Logo">
    </a>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <ul class="navbar-nav">
      <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Home</a></li>
      <li class="nav-item"><a class="nav-link active-link" href="{{ url('/about') }}">About</a></li>
      <li class="nav-item"><a class="nav-link" href="{{ url('/#features') }}">Features</a></li>
      <li class="nav-item"><a class="nav-link" href="{{ url('/#services') }}">Services</a></li>
      <li class="nav-item"><a class="nav-link" href="{{ url('/#testimonials') }}">Testimonials</a></li>
      <li class="nav-item"><a class="nav-link" href="{{ url('/#contact') }}">Contact</a></li>
    </ul>
    <a href="{{ url('/login') }}" class="btn btn-pink">START SALE</a>
  </div>
</div>

<!-- ABOUT HERO HEADER -->
<section class="about-hero text-center">
  <div class="container">
    <span class="badge-pill-custom"><i class="fa-solid fa-heart me-1"></i> Who We Are</span>
    <h1 class="about-hero-title">Empowering Businesses with <br><span class="gradient-text">Next-Gen POS Technology</span></h1>
    <p class="hero-sub mx-auto mt-3">We build smart, reliable, and user-friendly point-of-sale solutions designed to streamline sales, inventory, and operations for modern retailers.</p>
  </div>
</section>

<!-- STORY & OVERVIEW -->
<section class="py-5">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <div class="about-img-box">
          <img src="{{ asset('images/hero.svg') }}" class="img-fluid" alt="About POS System">
        </div>
      </div>
      <div class="col-lg-6">
        <h2 class="section-title">Our Story</h2>
        <p class="text-muted mt-3">Founded with a vision to simplify retail management, our POS platform provides business owners with complete control over their store transactions, stock management, and customer relations.</p>
        <p class="text-muted">Whether running a single retail shop or managing multiple brand outlets, our cloud-ready architecture ensures lightning-fast checkouts and real-time insights from anywhere.</p>
        
        <div class="row g-3 mt-4">
          <div class="col-6">
            <div class="d-flex align-items-center gap-2">
              <i class="fa-solid fa-circle-check text-pink fs-5"></i>
              <span class="fw-semibold">100% Cloud Synced</span>
            </div>
          </div>
          <div class="col-6">
            <div class="d-flex align-items-center gap-2">
              <i class="fa-solid fa-circle-check text-pink fs-5"></i>
              <span class="fw-semibold">Real-time Analytics</span>
            </div>
          </div>
          <div class="col-6">
            <div class="d-flex align-items-center gap-2">
              <i class="fa-solid fa-circle-check text-pink fs-5"></i>
              <span class="fw-semibold">Multi-Device Support</span>
            </div>
          </div>
          <div class="col-6">
            <div class="d-flex align-items-center gap-2">
              <i class="fa-solid fa-circle-check text-pink fs-5"></i>
              <span class="fw-semibold">24/7 Priority Support</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- MISSION & VISION -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-6">
        <div class="mission-vision-card">
          <div class="mv-icon bg-purple-icon"><i class="fa-solid fa-bullseye"></i></div>
          <h4 class="fw-bold text-navy">Our Mission</h4>
          <p class="text-muted mt-3 mb-0">To deliver intuitive, affordable, and cutting-edge software solutions that empower small-to-large business owners to scale effortlessly without technical barriers.</p>
        </div>
      </div>
      <div class="col-md-6">
        <div class="mission-vision-card">
          <div class="mv-icon bg-red-icon"><i class="fa-solid fa-eye"></i></div>
          <h4 class="fw-bold text-navy">Our Vision</h4>
          <p class="text-muted mt-3 mb-0">To become a leading global platform powering millions of retail counters with smart automation, data-driven decisions, and secure cloud operations.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- STATS BAR -->
<section class="py-4">
  <div class="container">
    <div class="stats-bar">
      <div class="stat-row">
        <div class="stat">
          <i class="fa-solid fa-users"></i>
          <div>
            <div class="num">10K+</div>
            <div class="lbl">Happy Users</div>
          </div>
        </div>
        <div class="stat">
          <i class="fa-solid fa-shop"></i>
          <div>
            <div class="num">500+</div>
            <div class="lbl">Active Shops</div>
          </div>
        </div>
        <div class="stat">
          <i class="fa-solid fa-globe"></i>
          <div>
            <div class="num">50+</div>
            <div class="lbl">Countries</div>
          </div>
        </div>
        <div class="stat">
          <i class="fa-solid fa-shield-halved"></i>
          <div>
            <div class="num">99%</div>
            <div class="lbl">System Uptime</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- LEADERSHIP / TEAM -->
<section class="py-5">
  <div class="container text-center">
    <h2 class="section-title">Meet Our Leadership</h2>
    <p class="section-sub mb-5">The passionate minds behind our POS innovations</p>
    
    <div class="row g-4">
      <div class="col-md-3 col-sm-6">
        <div class="team-card">
          <div class="team-img">
            <img src="{{ asset('images/man.jpg') }}" alt="Team Member">
          </div>
          <div class="team-body text-center">
            <h6>Danny Bailey</h6>
            <span>Founder & CEO</span>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="team-card">
          <div class="team-img">
            <img src="{{ asset('images/woman.png') }}" alt="Team Member">
          </div>
          <div class="team-body text-center">
            <h6>Sarah Jenkins</h6>
            <span>Head of Product</span>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="team-card">
          <div class="team-img">
            <img src="{{ asset('images/man2.png') }}" alt="Team Member">
          </div>
          <div class="team-body text-center">
            <h6>Michael Chen</h6>
            <span>Lead Engineer</span>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="team-card">
          <div class="team-img">
            <img src="{{ asset('images/man.jpg') }}" alt="Team Member">
          </div>
          <div class="team-body text-center">
            <h6>Alex Turner</h6>
            <span>Operations Manager</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <img src="{{ asset('images/logo.png') }}" width="90" class="mb-3" alt="Logo">
        <p>Powerful POS Solution for Modern Business</p>
        <div class="mt-3">
          <span class="social-icon"><i class="fa-brands fa-facebook-f"></i></span>
          <span class="social-icon"><i class="fa-brands fa-twitter"></i></span>
          <span class="social-icon"><i class="fa-brands fa-linkedin-in"></i></span>
          <span class="social-icon"><i class="fa-brands fa-instagram"></i></span>
        </div>
      </div>
      <div class="col-lg-2 col-6">
        <h6>Quick Links</h6>
        <div class="d-flex flex-column">
          <a href="{{ url('/about') }}">About</a>
          <a href="{{ url('/#services') }}">Services</a>
          <a href="{{ url('/#contact') }}">Contact</a>
        </div>
      </div>
      <div class="col-lg-3 col-6">
        <h6>Resources</h6>
        <div class="d-flex flex-column">
          <a href="#">Documentation</a>
          <a href="#">Help Center</a>
          <a href="#">Privacy Policy</a>
        </div>
      </div>
      <div class="col-lg-3">
        <h6>Newsletter</h6>
        <p>Subscribe to get updates</p>
        <div class="d-flex">
          <input type="email" class="form-control newsletter-input" placeholder="Your email">
          <button class="newsletter-btn"><i class="fa-solid fa-paper-plane"></i></button>
        </div>
      </div>
    </div>
    <div class="footer-bottom">© 2024 Learn with Rabbil. All rights reserved.</div>
  </div>
</footer>

@endsection