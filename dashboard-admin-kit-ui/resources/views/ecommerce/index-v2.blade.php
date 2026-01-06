@extends('layouts.app-v2')

@section('title', 'eCommerce - Dashboard')

@section('content')
<div class="stats-row">
    <div class="stat-card-v2 colored blue">
        <div class="stat-label">Total Sales</div>
        <div class="stat-value-large">$45,231</div>
        <div class="stat-change-v2 positive">
            <i class="fas fa-arrow-up"></i>
            <span>+20.1%</span>
        </div>
    </div>

    <div class="stat-card-v2 colored dark">
        <div class="stat-label">Orders</div>
        <div class="stat-value-large">1,254</div>
        <div class="stat-change-v2 positive">
            <i class="fas fa-arrow-up"></i>
            <span>+12.5%</span>
        </div>
    </div>

    <div class="stat-card-v2 colored blue">
        <div class="stat-label">Customers</div>
        <div class="stat-value-large">842</div>
        <div class="stat-change-v2 positive">
            <i class="fas fa-arrow-up"></i>
            <span>+8.3%</span>
        </div>
    </div>

    <div class="stat-card-v2 colored dark">
        <div class="stat-label">Revenue</div>
        <div class="stat-value-large">$38,500</div>
        <div class="stat-change-v2 positive">
            <i class="fas fa-arrow-up"></i>
            <span>+15.7%</span>
        </div>
    </div>
</div>
@endsection
