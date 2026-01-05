<header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="/my-schedules" class="logo d-flex align-items-center">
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
          <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown">
            <i class="bi bi-bell"></i>
            <span class="badge bg-primary badge-number">{{ count($notifications) }}</span>
          </a>

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow notifications">
            <li class="dropdown-header">
              You have {{ count($notifications) }} new notification(s)
              <a href="#"><span class="badge rounded-pill bg-primary p-2 ms-2">View all</span></a>
            </li>
            <li><hr class="dropdown-divider"></li>

            @forelse($notifications as $note)
              <li class="notification-item">
                 <a href="{{ route('facilitators.show', $note['tournament_id']) }}" class="d-flex align-items-start text-dark text-decoration-none">
                    @if($note['type'] == 'warning')
                      <i class="bi bi-exclamation-circle text-warning"></i>
                    @elseif($note['type'] == 'info')
                      <i class="bi bi-info-circle text-primary"></i>
                    @elseif($note['type'] == 'success')
                      <i class="bi bi-check-circle text-success"></i>
                    @else
                      <i class="bi bi-bell text-secondary"></i>
                    @endif

                    <div>
                      <h4>{{ $note['title'] }}</h4>
                      <p>{{ $note['message'] }}</p>
                      <p>{{ $note['time'] }}</p>
                    </div>
                 </a>
              </li>
              <li><hr class="dropdown-divider"></li>
            @empty
              <li class="notification-item text-center">
                <i class="bi bi-bell-slash text-muted"></i>
                <div>
                  <h4>No notifications</h4>
                  <p>You are all caught up!</p>
                </div>
              </li>
            @endforelse

          </ul>
        </li>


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
            <img src="/assets/img/user.png" alt="Profile" class="rounded-circle">
            <span class="d-none d-md-block dropdown-toggle ps-2"> @php
              $team = Auth::guard('facilitator')->user();
              $student = $team->student;
             echo $student->name
         @endphp </span>
          </a><!-- End Profile Iamge Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6>{{ Auth::user('students')->email }}</h6>
              <span>Facilitator</span>
            </li>
            

            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="{{route('facilitator.logout')}}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" data-toggle="modal" data-target="#logoutModal">
                <i class="bi bi-box-arrow-right"></i>
                <span>Sign Out</span>
              </a>
            <form id="logout-form" action="{{route('facilitator.logout')}}" method="POST" class="hidden">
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

  