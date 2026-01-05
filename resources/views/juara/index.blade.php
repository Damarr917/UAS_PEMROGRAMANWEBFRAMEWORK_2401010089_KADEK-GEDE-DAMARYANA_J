@extends('template.app')
@section('TITLE','Data Juara Mobile Legends')
@section('KONTEN')

<div class="container mt-5 px-4">

    <div class="d-flex justify-content-between align-items-end mb-4 border-bottom border-secondary pb-3">
        <div>
            <h2 class="fw-bold text-uppercase tracking-wider mb-0" style="letter-spacing: 2px; color: #ffffff;">
                🏆 DATA JUARA MLBB
            </h2>
            <p class="text-muted small mb-0">Record of legendary tournament winners</p>
        </div>
        <a href="{{ route('juara.create') }}" class="btn btn-esport-green px-4 fw-bold shadow-sm">
            + TAMBAH DATA
        </a>
    </div>

    <div class="card bg-dark-soft border-0 shadow-lg">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="color: #ffffff;">
                <thead class="thead-esport text-uppercase small fw-bold">
                    <tr>
                        <th width="60" class="text-center py-3">No</th>
                        <th class="py-3">Nama Tim</th>
                        <th class="py-3">Turnamen</th>
                        <th class="py-3 text-center">Tahun</th>
                        <th class="py-3 text-center">Juara</th>
                        <th class="py-3">Hadiah</th>
                        <th width="160" class="text-center py-3">Action</th>
                    </tr>
                </thead>

                <tbody class="border-top-0">
                    @forelse($data as $dt)
                    <tr class="esport-row">
                        <td class="text-center text-muted fw-bold">{{ $loop->iteration }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <span class="fw-bold text-white">{{ $dt->nama_tim }}</span>
                            </div>
                        </td>
                        <td class="text-white">{{ $dt->nama_turnamen }}</td>
                        <td class="text-center">
                            <span class="badge bg-dark-accent text-primary px-3">{{ $dt->tahun }}</span>
                        </td>
                        <td class="text-center">
                            <span class="fw-bold" style="color: #ffd700;">{{ $dt->juara }}</span>
                        </td>
                        <td>
                            <span class="text-success fw-semibold">Rp {{ number_format($dt->hadiah, 0, ',', '.') }}</span>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('juara.edit', $dt->id) }}" class="btn btn-outline-primary btn-sm px-3 rounded-pill">
                                    Edit
                                </a>
                                <form action="{{ route('juara.destroy', $dt->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm px-3 rounded-pill" onclick="return confirm('Hapus sejarah juara ini?')">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted italic">
                            Belum ada sejarah juara yang tercatat.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<style>
    body {
        background-color: #0f1218;
        color: #e0e0e0;
    }
    .bg-dark-soft {
        background-color: #1a1f29;
        border-radius: 12px;
    }
    .thead-esport {
        background-color: #252b38;
        color: #8a94ad;
    }
    .esport-row {
        transition: all 0.3s ease;
        border-bottom: 1px solid #252b38;
    }
    .esport-row:hover {
        background-color: #252b38 !important;
    }
    .btn-esport-green {
        background-color: #00cf81;
        color: #fff;
        border: none;
    }
    .btn-esport-green:hover {
        background-color: #00b36f;
        box-shadow: 0 0 15px rgba(0, 207, 129, 0.4);
        color: white;
    }
    /* Style .team-dot bisa dihapus dari sini jika sudah tidak dipakai */
    .text-primary { color: #3b82f6 !important; }
    .text-success { color: #00cf81 !important; }
</style>

@endsection