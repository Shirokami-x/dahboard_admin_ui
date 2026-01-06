@extends('layouts.app')

@section('title', 'User Profile - Dashboard')

@section('content')
<div class="dashboard-container">
    <div class="page-header">
        <h1>User Profile</h1>
    </div>

    <div class="profile-container">
        <div class="profile-card">
            <div class="profile-header">
                <img src="https://ui-avatars.com/api/?name=John+Doe&background=3b82f6&color=fff&size=120" alt="Profile" class="profile-avatar-large">
                <h2>John Doe</h2>
                <p>Software Developer</p>
            </div>

            <div class="profile-info">
                <div class="info-item">
                    <label>Email</label>
                    <span>john.doe@example.com</span>
                </div>
                <div class="info-item">
                    <label>Phone</label>
                    <span>+1 234 567 8900</span>
                </div>
                <div class="info-item">
                    <label>Location</label>
                    <span>San Francisco, CA</span>
                </div>
                <div class="info-item">
                    <label>Joined</label>
                    <span>January 2024</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
