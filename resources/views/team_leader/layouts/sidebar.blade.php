<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">
      <li class="nav-heading">Menu</li>
      <li class="nav-item ">
        <a class="nav-link {{ (strpos(Route::currentRouteName(), 'teamLeader.dashboard') === 0) ? 'active' : '' }}" href="{{route('teamLeader.dashboard')}}">
          <i class="bi bi-grid"></i>
          <span>Team Rank</span>
        </a>
          
      </li><!-- End -->
      <li class="nav-heading">Main</li>
          <li class="nav-item">
            <a class="nav-link {{ (strpos(Route::currentRouteName(), 'attendances.index') === 0 || strpos(Route::currentRouteName(), 'getAttendancerecords.members') === 0 || strpos(Route::currentRouteName(), 'team.members') === 0 ) ? 'active' : '' }}" href="{{route('attendances.index')}}">
              <i class="bi bi-people"></i>
              <span>Attendances</span>
            </a>
        </li><!-- End Profile Page Nav -->
        <li class="nav-item">
          <a class="nav-link {{ (strpos(Route::currentRouteName(), 'grievance-messages.index') === 0) ? 'active' : '' }}" href="{{route('grievance-messages.index')}}">
            <i class="bi-newspaper"></i><span>Grievances</span>
          </a>
        </li><!-- End -->

      <li class="nav-heading">Account</li>
      <li class="nav-item">
        <a class="nav-link {{ (strpos(Route::currentRouteName(), 'account-team-leader') === 0) ? 'active' : '' }}" href="{{route('account-team-leader.index')}}">
          <i class="bi bi-gear"></i>
          <span>Settings</span>
        </a>
      </li><!-- End -->
    </ul>

  </aside>