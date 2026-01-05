<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">
      <li class="nav-heading">Menu</li>
      <li class="nav-item ">
        <a class="nav-link {{ (request()->is('home*')) ? 'active' : '' }}" href="/home">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>


        @role('Administrator')
        <li class="nav-item">
          <a class="nav-link {{ (strpos(Route::currentRouteName(), 'users') === 0) ? 'active' : '' }}" href="{{ route('users.index') }}">
            <i class="bi bi-person-fill"></i><span>Manage Users</span>
          </a>
        </li><!-- End -->
        @endrole

        @role('Grievance-Committee')
        <li class="nav-item">
          <a class="nav-link {{ (strpos(Route::currentRouteName(), 'feedbacks') === 0) ? 'active' : '' }}" href="{{ route('feedbacks.index') }}">
            <i class="bi bi-megaphone-fill"></i><span>Feedbacks</span>
          </a>
        </li><!-- End --> 
        @endrole

      </li><!-- End -->
      @role('President')
    
      <li class="nav-heading">Setup</li>
      
      <li class="nav-item">
        <a class="nav-link {{ (strpos(Route::currentRouteName(), 'students') === 0) ? 'active' : '' }}" href="{{ route('students.index') }}">
          <i class="bi bi-mortarboard"></i><span>Students</span>
        </a>
      </li><!-- End -->

      <li class="nav-item">
        <a class="nav-link {{ (strpos(Route::currentRouteName(), 'points') === 0) ? 'active' : '' }}" href="{{ route('points.index') }}">
          <i class="bi-trophy-fill"></i><span>Points & Fines</span>
        </a>
      </li><!-- End -->

      <li class="nav-item">
        <a class="nav-link {{ (strpos(Route::currentRouteName(), 'events') === 0) ? 'active' : '' }}" href="{{ route('events.index') }}">
          <i class="ri-dribbble-line"></i><span>Events</span>
        </a>
      </li><!-- End -->

      <li class="nav-item">
        <a class="nav-link {{ (strpos(Route::currentRouteName(), 'venues') === 0) ? 'active' : '' }}" href="{{ route('venues.index') }}">
          <i class="bi-pin-map-fill"></i><span>Venues</span>
        </a> 
      </li><!-- End -->

      <li class="nav-heading">Main</li>
      <li class="nav-item">
        <a class="nav-link {{ (strpos(Route::currentRouteName(), 'cesas') === 0 || strpos(Route::currentRouteName(), 'setup-wizard') === 0) ? 'active' : '' }}" href="{{ route('cesas.index') }}"> 
          <i class="ri-flag-fill"></i><span>CeSA Days</span>
        </a>
      </li><!-- End -->
      @endrole

      @role('Sport-Executive')
      <li class="nav-heading">main</li>
      <li class="nav-item">
        <a class="nav-link {{ (strpos(Route::currentRouteName(), 'tournaments') === 0) ? 'active' : '' }}"  href="{{ route('tournaments.index') }}">
          <i class="ri-calendar-event-fill"></i><span>Tournaments</span>
        </a>
      </li><!-- End -->
      @endrole

      
      @role('Vice-President')
      <li class="nav-heading">main</li>
      <li class="nav-item">
        <a class="nav-link {{ (strpos(Route::currentRouteName(), 'team-points') === 0) ? 'active' : '' }}"  href="{{ route('team-points.index') }}">
          <i class="bi bi-award-fill"></i><span>Points</span>
        </a>
      </li><!-- End -->
      @endrole

      @role('Sport-Executive')
      <li class="nav-heading">Account</li>
      <li class="nav-item">
        <a class="nav-link {{ (strpos(Route::currentRouteName(), 'account-sport-executive') === 0) ? 'active' : '' }}" href="{{route('account-sport-executive.index')}}">
          <i class="bi bi-gear"></i>
          <span>Settings</span>
        </a>
      </li><!-- End Profile Page Nav -->
      @endrole
      @role('Vice-President')
      <li class="nav-heading">Account</li>
      <li class="nav-item">
        <a class="nav-link {{ (strpos(Route::currentRouteName(), 'account-vice-president') === 0) ? 'active' : '' }}" href="{{route('account-vice-president.index')}}">
          <i class="bi bi-gear"></i>
          <span>Settings</span>
        </a>
      </li><!-- End Profile Page Nav -->
      @endrole
      @role('President')
      <li class="nav-heading">Account</li>
      <li class="nav-item">
        <a class="nav-link {{ (strpos(Route::currentRouteName(), 'account-president') === 0) ? 'active' : '' }}" href="{{route('account-president.index')}}">
          <i class="bi bi-gear"></i>
          <span>Settings</span>
        </a>
      </li><!-- End Profile Page Nav -->
      @endrole
      @role('Administrator')
      <li class="nav-heading">Account</li>
      <li class="nav-item">
        <a class="nav-link {{ (strpos(Route::currentRouteName(), 'account-administrator') === 0) ? 'active' : '' }}" href="{{route('account-administrator.index')}}">
          <i class="bi bi-gear"></i>
          <span>Settings</span>
        </a>
      </li><!-- End Profile Page Nav -->
      @endrole
      @role('Grievance-Committee')
      <li class="nav-heading">Account</li>
      <li class="nav-item">
        <a class="nav-link {{ (strpos(Route::currentRouteName(), 'account-committee') === 0) ? 'active' : '' }}" href="{{route('account-committee.index')}}">
          <i class="bi bi-gear"></i>
          <span>Settings</span>
        </a>
      </li><!-- End Profile Page Nav -->
      @endrole

    </ul>

  </aside>