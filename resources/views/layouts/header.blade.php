<header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="/home" class="logo d-flex align-items-center">
        <img src="/assets/img/new-logo.png" alt="">
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->

  

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

        <li class="nav-item d-block d-lg-none">
          <a class="nav-link nav-icon search-bar-toggle " href="#">
            <i class="bi bi-search"></i>
          </a>
          
        </li><!-- End Search Icon-->
        <li class="nav-item dropdown">

         <a id="introJs" class="nav-link nav-icon" href="#" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Take a quick tour">
          <i class="bi-rocket icon-pulse"></i>
        </a>

      <style>
        .icon-pulse {
          animation: pulse 1.2s ease-in-out infinite;
        }

        @keyframes pulse {
          0% { transform: scale(1); opacity: 1; }
          50% { transform: scale(1.2); opacity: 0.7; }
          100% { transform: scale(1); opacity: 1; }
        }
      </style>

        
        </li>

        <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <img src="{{ asset('storage/' . Auth::user()->image) }}" alt="Profile" class="rounded-circle">
            <span class="d-none d-md-block dropdown-toggle ps-2">{{ Auth::user()->name }}</span>
          </a><!-- End Profile Iamge Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6>{{ Auth::user()->email }}</h6>
              <span>{{ Auth::user()->roles->first()->name }}</span>
            </li>
            

            <li>
              <hr class="dropdown-divider">
            </li>
            <li>
              <a class="dropdown-item d-flex align-items-center" 
                @role('Sport-Executive') href="{{ route('account-sport-executive.index') }}" @endrole
                @role('Vice-President') href="{{ route('account-vice-president.index') }}" @endrole
                @role('President') href="{{ route('account-president.index') }}" @endrole
                @role('Administrator') href="{{ route('account-administrator.index') }}" @endrole
                @role('Grievance-Committee') href="{{ route('account-committee.index') }}" @endrole>
                
                <i class="bi bi-gear"></i>
                <span>Account Settings</span>
              </a>
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" data-toggle="modal" data-target="#logoutModal">
                <i class="bi bi-box-arrow-right"></i>
                <span>Sign Out</span>
              </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                {{ csrf_field() }}
                </form>
            </li>

          </ul><!-- End Profile Dropdown Items -->
        </li><!-- End Profile Nav -->

      </ul>
    </nav><!-- End Icons Navigation -->

  </header><!-- End Header -->

  <script>
  document.addEventListener('DOMContentLoaded', function () {
    // Show only once per session
    if (!sessionStorage.getItem('f11HintShown')) {
      // Random delay between 5 to 15 seconds (in milliseconds)
      const randomDelay = Math.floor(Math.random() * (15000 - 5000 + 1)) + 5000;

      setTimeout(() => {
        const f11Hint = document.createElement('div');
        f11Hint.id = 'f11Hint';
        f11Hint.style = `
          position: fixed;
          top: 10px;
          right: 10px;
          background: #ffc107;
          color: #000;
          padding: 10px 20px;
          border-radius: 5px;
          z-index: 9999;
          font-family: sans-serif;
          box-shadow: 0 0 10px rgba(0,0,0,0.2);
        `;
        f11Hint.innerHTML = `
          🔁 Press <strong>F11</strong> for true fullscreen mode
          <button onclick="this.parentElement.remove()" style="border: none; background: transparent; font-weight: bold; margin-left: 10px;">×</button>
        `;

        document.body.appendChild(f11Hint);
        sessionStorage.setItem('f11HintShown', 'true');
      }, randomDelay);
    }
  });
</script>
