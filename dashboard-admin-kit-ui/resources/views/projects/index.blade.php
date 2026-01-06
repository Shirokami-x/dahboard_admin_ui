@extends('layouts.app')

@section('title', 'Projects - Dashboard')

@section('content')
<div class="dashboard-container">
    <div class="page-header">
        <h1>Projects</h1>
        <button class="btn btn-primary">
            <i class="fas fa-plus"></i> New Project
        </button>
    </div>

    <div class="projects-grid">
        <div class="project-card">
            <div class="project-header">
                <h3>Website Redesign</h3>
                <span class="project-status active">Active</span>
            </div>
            <p class="project-description">Redesigning company website with modern UI/UX</p>
            <div class="project-meta">
                <span><i class="fas fa-tasks"></i> 12/20 tasks</span>
                <span><i class="fas fa-clock"></i> 5 days left</span>
            </div>
            <div class="project-team">
                <img src="https://ui-avatars.com/api/?name=User+1&background=3b82f6&color=fff" alt="User">
                <img src="https://ui-avatars.com/api/?name=User+2&background=10b981&color=fff" alt="User">
                <img src="https://ui-avatars.com/api/?name=User+3&background=f59e0b&color=fff" alt="User">
                <span class="team-more">+3</span>
            </div>
        </div>

        <div class="project-card">
            <div class="project-header">
                <h3>Mobile App Development</h3>
                <span class="project-status progress">In Progress</span>
            </div>
            <p class="project-description">Building iOS and Android mobile application</p>
            <div class="project-meta">
                <span><i class="fas fa-tasks"></i> 8/15 tasks</span>
                <span><i class="fas fa-clock"></i> 10 days left</span>
            </div>
            <div class="project-team">
                <img src="https://ui-avatars.com/api/?name=User+4&background=ec4899&color=fff" alt="User">
                <img src="https://ui-avatars.com/api/?name=User+5&background=8b5cf6&color=fff" alt="User">
            </div>
        </div>

        <div class="project-card">
            <div class="project-header">
                <h3>Marketing Campaign</h3>
                <span class="project-status completed">Completed</span>
            </div>
            <p class="project-description">Q4 2025 marketing campaign planning</p>
            <div class="project-meta">
                <span><i class="fas fa-tasks"></i> 25/25 tasks</span>
                <span><i class="fas fa-check"></i> Completed</span>
            </div>
            <div class="project-team">
                <img src="https://ui-avatars.com/api/?name=User+6&background=ef4444&color=fff" alt="User">
                <img src="https://ui-avatars.com/api/?name=User+7&background=06b6d4&color=fff" alt="User">
                <img src="https://ui-avatars.com/api/?name=User+8&background=f97316&color=fff" alt="User">
            </div>
        </div>
    </div>
</div>
@endsection
