@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="dashboard-grid">
    <div class="stat-card glass-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #00d4ff, #0099cc);">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
        </div>
        <div class="stat-info">
            <span class="stat-number">{{ $totalPortfolios }}</span>
            <span class="stat-label">Total Portfolio</span>
        </div>
    </div>

    <div class="stat-card glass-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #10b981, #059669);">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        </div>
        <div class="stat-info">
            <span class="stat-number">{{ $activePortfolios }}</span>
            <span class="stat-label">Portfolio Aktif</span>
        </div>
    </div>

    <div class="stat-card glass-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed);">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
        </div>
        <div class="stat-info">
            <span class="stat-number">{{ $categories->count() }}</span>
            <span class="stat-label">Kategori</span>
        </div>
    </div>

    <div class="stat-card glass-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <div class="stat-info">
            <span class="stat-number">{{ $totalPortfolios - $activePortfolios }}</span>
            <span class="stat-label">Portfolio Non-Aktif</span>
        </div>
    </div>
</div>

<div class="dashboard-actions">
    <a href="{{ route('portfolios.create') }}" class="btn btn-primary">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Tambah Portfolio Baru
    </a>
    <a href="{{ route('portfolios.index') }}" class="btn btn-outline">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
        Kelola Portfolio
    </a>
</div>

@if($recentPortfolios->count() > 0)
<div class="recent-section">
    <h3 class="section-subtitle">Portfolio Terbaru</h3>
    <div class="recent-grid">
        @foreach($recentPortfolios as $portfolio)
        <div class="recent-card glass-card">
            <div class="recent-img">
                <img src="{{ asset('images/' . $portfolio->image) }}" alt="{{ $portfolio->title }}">
                <span class="status-badge {{ $portfolio->is_active ? 'active' : 'inactive' }}">
                    {{ $portfolio->is_active ? 'Aktif' : 'Non-Aktif' }}
                </span>
            </div>
            <div class="recent-info">
                <h4>{{ $portfolio->title }}</h4>
                <span class="recent-category">{{ $portfolio->category }}</span>
            </div>
            <div class="recent-actions">
                <a href="{{ route('portfolios.edit', $portfolio) }}" class="btn-icon" title="Edit">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                </a>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif
@endsection
