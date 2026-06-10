@extends('layouts.admin')

@section('title', 'Tambah Portfolio')
@section('page-title', 'Tambah Portfolio Baru')

@section('content')
<div class="form-container">
    <div class="form-card glass-card">
        <form action="{{ route('portfolios.store') }}" method="POST" enctype="multipart/form-data" id="portfolio-form">
            @csrf

            <div class="form-grid">
                <div class="form-left">
                    <div class="form-group">
                        <label for="title" class="form-label">Judul Portfolio *</label>
                        <input type="text" name="title" id="title" class="form-input @error('title') input-error @enderror" value="{{ old('title') }}" placeholder="Masukkan judul portfolio" required>
                        @error('title')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="category" class="form-label">Kategori *</label>
                        <select name="category" id="category" class="form-input form-select @error('category') input-error @enderror" required>
                            <option value="">Pilih Kategori</option>
                            <option value="Poster" {{ old('category') == 'Poster' ? 'selected' : '' }}>Poster</option>
                            <option value="Character Design" {{ old('category') == 'Character Design' ? 'selected' : '' }}>Character Design</option>
                            <option value="Photography" {{ old('category') == 'Photography' ? 'selected' : '' }}>Photography</option>
                            <option value="3D Modeling" {{ old('category') == '3D Modeling' ? 'selected' : '' }}>3D Modeling</option>
                            <option value="Branding" {{ old('category') == 'Branding' ? 'selected' : '' }}>Branding</option>
                            <option value="UI Design" {{ old('category') == 'UI Design' ? 'selected' : '' }}>UI Design</option>
                            <option value="Other" {{ old('category') == 'Other' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        @error('category')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea name="description" id="description" class="form-input form-textarea @error('description') input-error @enderror" rows="4" placeholder="Deskripsi singkat tentang portfolio ini">{{ old('description') }}</textarea>
                        @error('description')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="sort_order" class="form-label">Urutan</label>
                            <input type="number" name="sort_order" id="sort_order" class="form-input" value="{{ old('sort_order', 0) }}" min="0">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Status</label>
                            <label class="checkbox-label">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                <span class="checkbox-custom"></span>
                                <span>Aktif (tampil di website)</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="form-right">
                    <div class="form-group">
                        <label class="form-label">Gambar Portfolio *</label>
                        <div class="upload-area" id="upload-area">
                            <input type="file" name="image" id="image-input" class="file-input" accept="image/*" required>
                            <div class="upload-placeholder" id="upload-placeholder">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                                <p>Klik atau drag gambar ke sini</p>
                                <span>PNG, JPG, JPEG, GIF, WEBP (Maks. 10MB)</span>
                            </div>
                            <div class="upload-preview" id="upload-preview" style="display:none;">
                                <img id="preview-img" alt="Preview">
                                <button type="button" class="remove-preview" id="remove-preview">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                </button>
                            </div>
                        </div>
                        @error('image')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('portfolios.index') }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    Simpan Portfolio
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
