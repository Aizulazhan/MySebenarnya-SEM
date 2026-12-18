<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'Login' }}</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
  <script src="https://kit.fontawesome.com/57d8577abb.js" crossorigin="anonymous"></script></head>
  <style>
    header {
      background-color: #b28562;
      box-shadow: 0px 0px 1px 3px rgba(125, 125, 128, 0.08);
    }

    span.topnav-icon {
      cursor: pointer;
      padding: 15px 10px;
    }

    .top-left img {
        width:205px;
        height:55px;
        margin: 5px 0;
        border-radius: 10px;
    }
  </style>
<body>
  <header>
    <div class="container">
      <div class="row">        
        <div class="col-auto me-auto top-left">
          <img src="{{ asset('MySebenarnyaLogo.png') }}" alt="">
        </div>
      </div>
    </div>
  </header>
  <main>
    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel" style="background-color: #008080;">
      <div class="offcanvas-header">
        <h2 class="offcanvas-title" id="offcanvasExampleLabel" style="color:white;">MySebenarnya</h2>
      </div>
      </div>
    </div>
    
    @yield('content')
  </main>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
</body>
</html>