<div class="card bg-dark-soft border-0 shadow-lg mx-auto" style="max-width: 500px; border-radius: 12px;">
    <div class="card-header border-bottom border-secondary py-3" style="background-color: #252b38; border-radius: 12px 12px 0 0;">
        <h6 class="m-0 fw-bold text-uppercase tracking-wider" style="color: #ffffff; letter-spacing: 1px;">
            <i class="fas fa-trophy text-primary me-2"></i>
            {{ isset($data) ? 'Edit Data Juara' : 'Tambah Data Juara' }}
        </h6>
    </div>

    <div class="card-body p-4">
        
        <div class="mb-3">
            <label class="form-label text-secondary fw-bold small text-uppercase">Nama Tim</label>
            <input type="text" name="nama_tim" class="form-control esport-input" 
                   placeholder="Masukkan Nama Tim"
                   value="{{ old('nama_tim', $data->nama_tim ?? '' ) }}">
        </div>

        <div class="mb-3">
            <label class="form-label text-secondary fw-bold small text-uppercase">Nama Turnamen</label>
            <input type="text" name="nama_turnamen" class="form-control esport-input" 
                   placeholder="Masukkan Nama Turnamen"
                   value="{{ old('nama_turnamen', $data->nama_turnamen ?? '' ) }}">
        </div>

        <div class="mb-3">
            <label class="form-label text-secondary fw-bold small text-uppercase">Tahun</label>
            <input type="number" name="tahun" class="form-control esport-input" 
                   placeholder="Masukkan Tahun"
                   value="{{ old('tahun', $data->tahun ?? '' ) }}">
        </div>

        <div class="mb-3">
            <label class="form-label text-secondary fw-bold small text-uppercase">Juara</label>
            <input type="text" name="juara" class="form-control esport-input" 
                   placeholder="Masukkan Peringkat Juara"
                   value="{{ old('juara', $data->juara ?? '' ) }}">
        </div>

        <div class="mb-4">
            <label class="form-label text-secondary fw-bold small text-uppercase">Hadiah (Angka Saja)</label>
            <input type="number" name="hadiah" class="form-control esport-input text-success" 
                   placeholder="Contoh: 1000000"
                   value="{{ old('hadiah', $data->hadiah ?? '' ) }}">
        </div>

        <div class="d-flex gap-2">
            <button class="btn btn-esport-green px-4 fw-bold shadow-sm flex-grow-1" type="submit">
                {{ $submit ?? 'SUBMIT DATA' }}
            </button>
            <a class="btn btn-outline-secondary px-4 fw-bold" href="{{ route('juara.index') }}">BATAL</a>
        </div>

    </div>
</div>

<style>

    body {
        background-color: #0f1218; 
        background-image: radial-gradient(circle at top right, #1a1f29, #0f1218); 
        min-height: 100vh;
        display: flex;
        align-items: center;
    }


    .bg-dark-soft {
        background-color: #1a1f29 !important;
    }

    /* Input Styling Esport */
    .esport-input {
        background-color: #0f1218 !important;
        border: 1px solid #252b38 !important;
        color: #ffffff !important;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
    }

    .esport-input:focus {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 8px rgba(59, 130, 246, 0.3) !important;
        background-color: #1a1f29 !important;
    }

    .esport-input::placeholder {
        color: #4b5563 !important;
        font-size: 0.9rem;
    }

    /* Button Styling */
    .btn-esport-green {
        background-color: #00cf81;
        color: #fff;
        border: none;
        transition: 0.3s;
    }

    .btn-esport-green:hover {
        background-color: #00b36f;
        box-shadow: 0 0 15px rgba(0, 207, 129, 0.4);
        color: white;
    }

    .text-primary { color: #3b82f6 !important; }
    .text-success { color: #00cf81 !important; }
</style>