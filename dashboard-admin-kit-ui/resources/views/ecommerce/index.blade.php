@extends('layouts.app')

@section('title', 'eCommerce - Dashboard')

@section('content')
<div class="dashboard-container">
    <div class="page-header">
        <h1>eCommerce</h1>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-header">
                <h3>Total Sales</h3>
            </div>
            <div class="stat-value">$45,231</div>
            <div class="stat-change positive">
                <i class="fas fa-arrow-up"></i>
                <span>+20.1%</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <h3>Orders</h3>
            </div>
            <div class="stat-value">1,254</div>
            <div class="stat-change positive">
                <i class="fas fa-arrow-up"></i>
                <span>+12.5%</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <h3>Customers</h3>
            </div>
            <div class="stat-value">842</div>
            <div class="stat-change positive">
                <i class="fas fa-arrow-up"></i>
                <span>+8.3%</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <h3>Revenue</h3>
            </div>
            <div class="stat-value">$38,500</div>
            <div class="stat-change positive">
                <i class="fas fa-arrow-up"></i>
                <span>+15.7%</span>
            </div>
        </div>
    </div>
</div>
@endsection
