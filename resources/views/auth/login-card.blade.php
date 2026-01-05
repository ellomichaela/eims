
@extends('layouts.app')

@section('content')


<div class="container">
    <div class="card-title">
        <h1>Select Your Login Type</h1>
        
    </div>
   
    <div class="cards">
        <div class="card" onclick="redirectTo('officer')">
            <i class="fas fa-user-tie"></i>
            <h2 class="card-title">Login as CeSA Officer</h2>
            <p>Access officer-specific functions and dashboards.</p>
        </div>
        <div class="card" onclick="redirectTo('team-leader')">
            <i class="fas fa-users"></i>
            <h2 class="card-title">Login as Team Leader</h2>
            <p>Manage your team and view team member attendance data.</p>
        </div>
        <div class="card" onclick="redirectTo('facilitator')">
            <i class="fas fa-chalkboard-teacher"></i>
            <h2 class="card-title">Login as Facilitator</h2>
            <p>Oversee facilitation processes and manage points tournament.</p>
        </div>
    </div>
</div>

<style>
    body {
    font-family: Arial, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
    }

    .container {
    text-align: center;
    }

    h1 {
    margin-bottom: 40px;
    font-size: 2em;
    color: #333;
    }

    .cards {
    display: flex;
    justify-content: center;
    gap: 30px;
    }

    .card {
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    padding: 40px;
    width: 250px;
    cursor: pointer;
    transition: transform 0.3s, box-shadow 0.3s;
    text-align: center;
    }

    .card:hover {
    transform: translateY(-10px);
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.2);
    }

    .card i {
    font-size: 3em;
    margin-bottom: 15px;
    color: #007BFF;
    }

    .card h2 {
    margin-top: 0;
    font-size: 1.5em;
    color: #333;
    }

    .card p {
    color: #666;
    font-size: 1em;
    }
</style>
<script>
  function redirectTo(role) {
let url = '';
switch(role) {
  case 'officer':
      url = '/login';
      break;
  case 'team-leader':
      url = 'team-leader/login';
      break;
  case 'facilitator':
      url = 'facilitator/login';
      break;
}
window.location.href = url;
}

</script>
@endsection