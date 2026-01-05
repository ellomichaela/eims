<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">
      <li class="nav-heading">Main</li>
      <li class="nav-item">
        <a class="nav-link {{ (strpos(Route::currentRouteName(), 'my.schedules') === 0) ? 'active' : '' }}" href="{{route('my.schedules')}}">
          <i class="ri-calendar-2-fill"></i><span>My Tournaments</span>
        </a>
      </li><!-- End -->
      
      <li class="nav-heading">Account</li>
      <li class="nav-item">
        <a class="nav-link {{ (strpos(Route::currentRouteName(), 'account-facilitator') === 0) ? 'active' : '' }}" href="{{route('account-facilitator.index')}}">
          <i class="bi bi-gear"></i><span>Settings</span>
        </a>
      </li><!-- End -->
    </ul>

  </aside>