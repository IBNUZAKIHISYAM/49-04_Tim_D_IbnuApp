<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Supplier Gudang</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, Helvetica, sans-serif; background: #f3f6fa; color: #1f2937; }
        .container { width: min(1400px, 94%); margin: 30px auto; }
        .header { background: #17365d; color: #fff; padding: 24px 28px; border-radius: 12px 12px 0 0; }
        .header h1 { margin: 0 0 6px; font-size: 28px; }
        .content { background: #fff; padding: 24px; border-radius: 0 0 12px 12px; box-shadow: 0 4px 18px rgba(0,0,0,.08); }
        .toolbar { display: flex; justify-content: space-between; gap: 12px; align-items: center; margin-bottom: 18px; flex-wrap: wrap; }
        .toolbar-left { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
        .toolbar h2 { margin: 0; font-size: 22px; }
        .btn { border: 0; border-radius: 7px; padding: 10px 15px; cursor: pointer; font-weight: 700; text-decoration: none; display: inline-block; }
        .btn-primary { background: #1769aa; color: #fff; }
        .btn-success { background: #198754; color: #fff; }
        .btn-warning { background: #f0ad4e; color: #fff; }
        .btn-danger { background: #dc3545; color: #fff; }
        .btn-secondary { background: #6c757d; color: #fff; }
        .search { display: flex; gap: 8px; margin-bottom: 18px; }
        .search input { flex: 1; min-width: 220px; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 7px; }
        .alert { padding: 12px 15px; border-radius: 7px; margin-bottom: 18px; }
        .alert-success { background: #d1e7dd; color: #0f5132; }
        .alert-error { background: #f8d7da; color: #842029; }
        .table-wrap { overflow-x: auto; border: 1px solid #dee2e6; border-radius: 8px; }
        table { width: 100%; border-collapse: collapse; min-width: 1200px; }
        th, td { padding: 11px 10px; border-bottom: 1px solid #e5e7eb; vertical-align: top; text-align: left; }
        th { background: #17365d; color: #fff; white-space: nowrap; }
        tr:nth-child(even) td { background: #f8fafc; }
        .actions { display: flex; gap: 6px; flex-wrap: wrap; }
        .actions .btn { padding: 7px 10px; font-size: 13px; }
        .empty { text-align: center; padding: 35px; color: #64748b; }
        .modal { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.5); padding: 30px 15px; overflow-y: auto; z-index: 1000; }
        .modal.show { display: block; }
        .modal-box { width: min(850px, 100%); margin: auto; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,.25); }
        .modal-header { background: #17365d; color: #fff; padding: 17px 22px; display: flex; justify-content: space-between; align-items: center; }
        .modal-header h3 { margin: 0; }
        .close { background: transparent; color: #fff; border: 0; font-size: 26px; cursor: pointer; }
        .form { padding: 22px; display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .field { display: flex; flex-direction: column; gap: 6px; }
        .field.full { grid-column: 1 / -1; }
        label { font-weight: 700; font-size: 14px; }
        input, select, textarea { width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 7px; font: inherit; }
        textarea { min-height: 90px; resize: vertical; }
        .modal-footer { grid-column: 1 / -1; display: flex; justify-content: flex-end; gap: 10px; padding-top: 5px; }
        .required { color: #dc3545; }
        .count { color: #64748b; font-size: 14px; }
        .status-badge { display: inline-flex; align-items: center; padding: 5px 9px; border-radius: 999px; background: #eff6ff; color: #1d4ed8; font-size: 12px; font-weight: 700; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>Manajemen Supplier Gudang</h1>
    </div>

    <div class="content">
        {{-- Menampilkan Flash Message Success / Error --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                <ul style="margin:0; padding-left:20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="toolbar">
            <div class="toolbar-left">
                <h2>Data Supplier</h2>
                <span class="count">{{ $totalData }} data</span>
            </div>
            <button type="button" class="btn btn-primary" onclick="openTambah()">+ Tambah Supplier</button>
        </div>

        {{-- Form Pencarian --}}
        <form method="get" action="{{ route('suppliers.index') }}" class="search">
            <input type="text" name="q" value="{{ $keyword }}" placeholder="Cari kode, nama, PIC, legalitas, telepon, email...">
            <button class="btn btn-secondary" type="submit">Cari</button>
            @if ($keyword !== "")
                <a class="btn btn-warning" href="{{ route('suppliers.index') }}">Reset</a>
            @endif
        </form>

        {{-- Tabel Data Supplier --}}
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Supplier</th>
                        <th>Nama Supplier</th>
                        <th>Alamat Kantor</th>
                        <th>Legalitas</th>
                        <th>No. Legalitas</th>
                        <th>PIC</th>
                        <th>Jabatan</th>
                        <th>Telepon</th>
                        <th>Email</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($suppliers as $index => $row)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $row->kode_supplier }}</td>
                        <td>{{ $row->nama_supplier }}</td>
                        <td>{!! nl2br(e($row->alamat)) !!}</td>
                        <td><span class="status-badge">{{ $row->legalitas }}</span></td>
                        <td>{{ $row->nomor_legalitas }}</td>
                        <td>{{ $row->pic }}</td>
                        <td>{{ $row->jabatan }}</td>
                        <td>{{ $row->telepon }}</td>
                        <td>{{ $row->email }}</td>
                        <td>
                            <div class="actions">
                                <a class="btn btn-warning" href="{{ route('suppliers.index', ['edit' => $row->id]) }}">Edit</a>
                                <form action="{{ route('suppliers.destroy', $row->id) }}" method="post" onsubmit="return confirm('Yakin ingin menghapus supplier ini?');" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" class="empty">Belum ada data supplier.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Form Tambah / Edit --}}
<div id="modalPemasok" class="modal {{ $dataEdit ? 'show' : '' }}">
    <div class="modal-box">
        <div class="modal-header">
            <h3>{{ $dataEdit ? 'Edit Supplier' : 'Tambah Supplier' }}</h3>
            <button type="button" class="close" onclick="closeModal()">&times;</button>
        </div>

        <form action="{{ $dataEdit ? route('suppliers.update', $dataEdit->id) : route('suppliers.store') }}" method="post" class="form">
            @csrf
            @if($dataEdit)
                @method('PUT')
            @endif

            <div class="field">
                <label>Kode Supplier <span class="required">*</span></label>
                <input type="text" name="kode_supplier" maxlength="20" required value="{{ old('kode_supplier', $dataEdit->kode_supplier ?? '') }}">
            </div>

            <div class="field">
                <label>Nama Supplier <span class="required">*</span></label>
                <input type="text" name="nama_supplier" maxlength="100" required value="{{ old('nama_supplier', $dataEdit->nama_supplier ?? '') }}">
            </div>

            <div class="field full">
                <label>Alamat Kantor <span class="required">*</span></label>
                <textarea name="alamat" required>{{ old('alamat', $dataEdit->alamat ?? '') }}</textarea>
            </div>

            <div class="field">
                <label>Legalitas <span class="required">*</span></label>
                <select name="legalitas" required>
                    <option value="">-- Pilih --</option>
                    @php $opsiLegalitas = ["PT", "CV", "UD", "Koperasi", "Firma", "Lainnya"]; @endphp
                    @foreach ($opsiLegalitas as $opsi)
                        <option value="{{ $opsi }}" {{ (old('legalitas', $dataEdit->legalitas ?? '') === $opsi) ? 'selected' : '' }}>
                            {{ $opsi }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label>Nomor Legalitas</label>
                <input type="text" name="nomor_legalitas" maxlength="50" value="{{ old('nomor_legalitas', $dataEdit->nomor_legalitas ?? '') }}">
            </div>

            <div class="field">
                <label>PIC Supplier <span class="required">*</span></label>
                <input type="text" name="pic" maxlength="100" required value="{{ old('pic', $dataEdit->pic ?? '') }}">
            </div>

            <div class="field">
                <label>Jabatan PIC</label>
                <input type="text" name="jabatan" maxlength="100" value="{{ old('jabatan', $dataEdit->jabatan ?? '') }}">
            </div>

            <div class="field">
                <label>Telepon <span class="required">*</span></label>
                <input type="text" name="telepon" maxlength="20" required value="{{ old('telepon', $dataEdit->telepon ?? '') }}">
            </div>

            <div class="field">
                <label>Email <span class="required">*</span></label>
                <input type="email" name="email" maxlength="100" required value="{{ old('email', $dataEdit->email ?? '') }}">
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn btn-success">{{ $dataEdit ? 'Simpan Perubahan' : 'Simpan Supplier' }}</button>
            </div>
        </form>
    </div>
</div>

<script>
function openTambah() {
    window.location.href = "{{ route('suppliers.index', ['baru' => 1]) }}";
}

function closeModal() {
    window.location.href = "{{ route('suppliers.index') }}";
}

@if (request()->has('baru'))
document.getElementById("modalPemasok").classList.add("show");
@endif
</script>
</body>
</html>