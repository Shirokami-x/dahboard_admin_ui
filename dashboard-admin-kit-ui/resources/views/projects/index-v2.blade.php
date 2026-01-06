@extends('layouts.app-v2')

@section('title', 'Projects - Dashboard')

@section('content')
<div class="chart-section">
    <div class="section-header">
        <h3 class="section-title">All Projects</h3>
        <button class="btn btn-primary" style="padding: 0.625rem 1.25rem; border-radius: 8px; background: var(--blue); color: white; border: none; cursor: pointer;">
            <i class="fas fa-plus"></i> New Project
        </button>
    </div>
    
    <table class="projects-table">
        <thead>
            <tr>
                <th>Project Name</th>
                <th>Manager</th>
                <th>Start Date</th>
                <th>Budget</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="font-weight: 600;">Website Redesign</td>
                <td>
                    <div class="project-user">
                        <img src="https://ui-avatars.com/api/?name=John+Doe&background=3b82f6&color=fff" alt="John Doe" class="project-avatar">
                        <span>John Doe</span>
                    </div>
                </td>
                <td style="color: var(--text-secondary);">Jan 15, 2025</td>
                <td style="font-weight: 600;">$15,000</td>
                <td><span class="status-badge progress">In Progress</span></td>
            </tr>
            <tr>
                <td style="font-weight: 600;">Mobile App</td>
                <td>
                    <div class="project-user">
                        <img src="https://ui-avatars.com/api/?name=Jane+Smith&background=10b981&color=fff" alt="Jane Smith" class="project-avatar">
                        <span>Jane Smith</span>
                    </div>
                </td>
                <td style="color: var(--text-secondary);">Feb 20, 2025</td>
                <td style="font-weight: 600;">$25,000</td>
                <td><span class="status-badge complete">Complete</span></td>
            </tr>
            <tr>
                <td style="font-weight: 600;">Marketing Campaign</td>
                <td>
                    <div class="project-user">
                        <img src="https://ui-avatars.com/api/?name=Mike+Wilson&background=f59e0b&color=fff" alt="Mike Wilson" class="project-avatar">
                        <span>Mike Wilson</span>
                    </div>
                </td>
                <td style="color: var(--text-secondary);">Mar 05, 2025</td>
                <td style="font-weight: 600;">$8,500</td>
                <td><span class="status-badge approved">Approved</span></td>
            </tr>
        </tbody>
    </table>
</div>
@endsection
