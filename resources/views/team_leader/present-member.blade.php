@extends('team_leader.layouts.index')

@section('content-student')
<div class="pagetitle">
    <h1>Dashboard</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.html">Home</a></li>
            <li class="breadcrumb-item active">Present Members</li>
        </ol>
    </nav>
</div><!-- End Page Title -->

<section class="section dashboard">
    <div class="row">
        <div class="col-lg-12">     
            <div class="card">
                <div class="card-body">
                    <h3 class="mt-3">Present Members for <b>{{ \Carbon\Carbon::now('Asia/Manila')->format('F j, Y') }}</b></h3>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Morning Login</th>
                                <th>Morning Logout</th>
                                <th>Afternoon Login</th>
                                <th>Afternoon Logout</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($presentMembers as $attendance)
                                <tr>
                                    <td>{{ $attendance->teamMember->student->name }}</td>
                                    <td>{{ $attendance->morning_login ? \Carbon\Carbon::parse($attendance->morning_login)->format('g:i A') : '-' }}</td>
                                    <td>{{ $attendance->morning_logout ? \Carbon\Carbon::parse($attendance->morning_logout)->format('g:i A') : '-' }}</td>
                                    <td>{{ $attendance->afternoon_login ? \Carbon\Carbon::parse($attendance->afternoon_login)->format('g:i A') : '-' }}</td>
                                    <td>{{ $attendance->afternoon_logout ? \Carbon\Carbon::parse($attendance->afternoon_logout)->format('g:i A') : '-' }}</td>
                                    <td>{{ $attendance->date }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
