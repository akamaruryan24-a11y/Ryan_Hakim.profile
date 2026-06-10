@extends('layouts.admin')

@section('title', 'Edit Portfolio')
@section('page-title', 'Edit Portfolio')

@section('content')
<div class="form-container">
    <div class="form-card glass-card">
        <form action="{{ route('portfolios.update', $portfolio) }}" method="POST" enctype="multipart/form-data" id="portfolio-form">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-left">
                    <div class="form-group">
                        <label for="title" class="form-label">Judul Portfolio *</label>
                        <input type="text" name="title" id="title" class="form-input @error('title') input-error @enderror" value="{{ old('title', $portfolio->title) }}" placeholder="Masukkan judul portfolio" required>
                        @error('title')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="category" class="form-label">Kategori *</label>
                        <select name="category" id="category" class="form-input form-select @error('category') input-error @enderror" required>
                            <option value="">Pilih Kategori</option>
                            @php $currentCat = old('category', $portfolio->category); @endphp
                            <option value="Poster" {{ $currentCat == 'Poster' ? 'selected' : '' }}>Poster</option>
                            <option value="Character Design" {{ $currentCat == 'Character Design' ? 'selected' : '' }}>Character Design</option>
                            <option value="Photography" {{ $currentCat == 'Photography' ? 'selected' : '' }}>Photography</option>
                            <option value="3D Modeling" {{ $currentCat == '3D Modeling' ? 'selected' : '' }}>3D Modeling</option>
                            <option value="Branding" {{ $currentCat == 'Branding' ? 'selected' : '' }}>Branding</option>
                            <option value="UI Design" {{ $currentCat == 'UI Design' ? 'selected' : '' }}>UI Design</option>
                            <option value="Other" {{ $currentCat == 'Other' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        @error('category')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea name="description" id="description" class="form-input form-textarea @error('description') input-error @enderror" rows="4" placeholder="Deskripsi singkat tentang portfolio ini">{{ old('description', $portfolio->description) }}</textarea>
                        @error('description')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="sort_order" class="form-label">Urutan</label>
                            <input type="number" name="sort_order" id="sort_order" class="form-input" value="{{ old('sort_order', $portfolio->sort_order) }}" min="0">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Status</label>
                            <label class="checkbox-label">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $portfolio->is_active) ? 'checked' : '' }}>
                                <span class="checkbox-custom"></span>
                                <span>Aktif (tampil di website)</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="form-right">
                    <div class="form-group">
                        <label class="form-label">Gambar Portfolio</label>
                        <div class="current-image glass-card">
                            <p class="current-label">Gambar saat ini:</p>
                            <img src="{{ asset('images/' . $portfolio->image) }}" alt="{{ $portfolio->title }}">
                        </div>
                        <div class="upload-area" id="upload-area" style="margin-top: 16px;">
                            <input type="file" name="image" id="image-input" class="file-input" accept="image/*">
                            <div class="upload-placeholder" id="upload-placeholder">
                                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                                <p>Upload gambar baru (opsional)</p>
                                <span>Biarkan kosong jika tidak ingin mengganti</span>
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
                    Update Portfolio
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
