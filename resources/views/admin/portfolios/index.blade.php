@extends('layouts.admin')

@section('title', 'Kelola Portfolio')
@section('page-title', 'Kelola Portfolio')

@section('content')
<div class="content-header">
    <h3>Daftar Portfolio ({{ $portfolios->count() }})</h3>
    <a href="{{ route('portfolios.create') }}" class="btn btn-primary">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Tambah Baru
    </a>
</div>

@if($portfolios->count() > 0)
<div class="table-wrapper glass-card">
    <table class="data-table">
        <thead>
            <tr>
                <th width="60">#</th>
                <th width="80">Gambar</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th width="100">Status</th>
                <th width="80">Urutan</th>
                <th width="140">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($portfolios as $index => $portfolio)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>
                    <div class="table-img">
                        <img src="{{ asset('images/' . $portfolio->image) }}" alt="{{ $portfolio->title }}">
                    </div>
                </td>
                <td>
                    <span class="table-title">{{ $portfolio->title }}</span>
                    @if($portfolio->description)
                        <span class="table-desc">{{ Str::limit($portfolio->description, 50) }}</span>
                    @endif
                </td>
                <td><span class="category-tag">{{ $portfolio->category }}</span></td>
                <td>
                    <button class="status-toggle {{ $portfolio->is_active ? 'active' : '' }}" 
                            data-id="{{ $portfolio->id }}" 
                            data-url="{{ route('portfolios.toggle', $portfolio) }}"
                            title="{{ $portfolio->is_active ? 'Klik untuk nonaktifkan' : 'Klik untuk aktifkan' }}">
                        <span class="toggle-slider"></span>
                    </button>
                </td>
                <td class="text-center">{{ $portfolio->sort_order }}</td>
                <td>
                    <div class="action-buttons">
                        <a href="{{ route('portfolios.edit', $portfolio) }}" class="btn-icon btn-edit" title="Edit">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        </a>
                        <form action="{{ route('portfolios.destroy', $portfolio) }}" method="POST" class="delete-form" data-name="{{ $portfolio->title }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-icon btn-delete" title="Hapus">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@else
<div class="empty-state glass-card">
    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
    <h3>Belum ada portfolio</h3>
    <p>Mulai tambahkan portfolio pertama kamu!</p>
    <a href="{{ route('portfolios.create') }}" class="btn btn-primary">Tambah Portfolio</a>
</div>
@endif

<!-- Delete Confirmation Modal -->
<div class="modal-overlay" id="delete-modal">
    <div class="modal glass-card">
        <div class="modal-icon">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
        </div>
        <h3>Hapus Portfolio?</h3>
        <p>Apakah kamu yakin ingin menghapus "<span id="delete-name"></span>"? Tindakan ini tidak bisa dibatalkan.</p>
        <div class="modal-actions">
            <button class="btn btn-outline" id="cancel-delete">Batal</button>
            <button class="btn btn-danger" id="confirm-delete">Ya, Hapus</button>
        </div>
    </div>
</div>
@endsection
