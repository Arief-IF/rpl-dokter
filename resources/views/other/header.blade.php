<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <meta name="copyright" content="MACode ID, https://macodeid.com/">

  <title>Healthy Life</title>

  <!-- Updated CSS paths -->
  <link rel="stylesheet" href="assets/dist/css/maicons.css">
  <link rel="stylesheet" href="assets/dist/css/bootstrap.css">
  <link rel="stylesheet" href="assets/dist/vendor/owl-carousel/css/owl.carousel.css">
  <link rel="stylesheet" href="assets/dist/vendor/animate/animate.css">
  <link rel="stylesheet" href="assets/dist/css/theme.css">
</head>
<body>

<!-- Back to top button -->
<div class="back-to-top"></div>

<header>

<nav class="navbar navbar-expand-lg navbar-light shadow-sm">
<div class="container">
  <a class="navbar-brand" href="#"><span class="text-primary">One</span>-Health</a>


  <div class="collapse navbar-collapse" id="navbarSupport">
    <ul class="navbar-nav ml-auto">
      <li class="nav-item active">
        <a class="nav-link" href="{{ url('/') }}">Home</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ url('/about') }}">About Us</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ url('/doctors') }}">Doctors</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ url('/news') }}">News</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="{{ url('/contact') }}">Contact</a>
      </li>
      @if (Route::has('login'))
      <nav class="-mx-3 flex flex-1 justify-end">
          @auth
              <a
                  href="{{ url('/dashboard') }}"
                  class="rounded-md px-3 py-2 text-black ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#FF2D20] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white"
              >
                  Dashboard
              </a>
          @else
              <a
                  href="{{ route('login') }}"
                  class="rounded-md px-3 py-2 text-black ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#FF2D20] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white"
              >
                  Log in
              </a>

              @if (Route::has('register'))
                  <a
                      href="{{ route('register') }}"
                      class="rounded-md px-3 py-2 text-black ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#FF2D20] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white"
                  >
                      Register
                  </a>
              @endif
          @endauth
      </nav>
  @endif
    </ul>
  </div> <!-- .navbar-collapse -->
</div> <!-- .container -->
</nav>
</header>