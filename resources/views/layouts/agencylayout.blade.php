<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'MySebenarnya' }}</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
  <script src="https://kit.fontawesome.com/57d8577abb.js" crossorigin="anonymous"></script></head>
  <style>
    header {
      background-color: #8f99fb;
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
          <span class="fa-duotone fa-solid fa-bars fa-xl border border-black border-opacity-25 border-3 rounded topnav-icon" style="color: #ffffff" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample" aria-controls="offcanvasExample"></span>
          <img src="{{ asset('MySebenarnyaLogo.png') }}" alt="">
        </div>
        <a href="{{ route('agencyProfile') }}" class="col-auto d-flex justify-center align-items-center my-auto" style="text-decoration: none; color: #ffffff; cursor: default;">
          <span class="fa-regular fa-user fa-lg" style="color: #ffffff"></span>
            <span style="color: #ffffff">
                &nbspHi, {{ optional(Auth::guard('agency')->user())->username }}
            </span>
        </a>
      </div>
    </div>
  </header>
  <main>
    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel" style="background-color: #8f99fb;">
      <div class="offcanvas-header">
        <h2 class="offcanvas-title" id="offcanvasExampleLabel" style="color:white;">MySebenarnya</h2>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body">
        <div class="side-navitem">
          <a href="{{ route('agencyDashboard') }}" class="nav-link text-white">
            <span class="fa-solid fa-house fa-lg"></span> Dashboard
          </a>
        </div>
        <div class="side-navitem my-4">
          <a href="" class="nav-link text-white">
            <span class="fa-solid fa-list fa-lg" style="color: #ffffff;"></span> News Category
          </a>
        </div>
        <div class="side-navitem my-4">
          <a href="{{ route('submissions.agencyInquiryHistory', ['submission' => $submission->id ?? 1]) }}" class="nav-link text-white">
            <span class="fa-solid fa-file-import fa-lg" style="color: #ffffff;"></span> Submission List
          </a>
        </div>
        <div class="side-navitem my-4">
          <a href="{{ route('agencyViewInquiry') }}" class="nav-link text-white">
            <span class="fa-solid fa-table-list fa-lg" style="color: #ffffff;"></span> Assigned Inquiries List
          </a>
        </div>
        <div class="side-navitem my-4">
          <a href="" class="nav-link text-white">
            <span class="fa-solid fa-chart-simple fa-lg" style="color: #ffffff;"></span> Reports and Analytics
          </a>
        </div>
          <div class="side-navitem my-4">
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
            <a href="#" class="nav-link text-white" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <span class="fa-solid fa-right-from-bracket fa-lg"></span> Logout
            </a>
          </div>
      </div>
    </div>
    
    @yield('content')
  </main>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
</body>
</html>