@extends('layouts.admin')
@section('title', 'Layanan')
@section('page-title', 'Manajemen Layanan')
@section('page-subtitle', 'Tambah, edit, dan hapus layanan')

@section('content')
<div class="fade-up">

    <div style="display:flex;justify-content:flex-end;margin-bottom:16px;">
        <button onclick="openModal('modal-add')" class="btn btn-gold" style="display:flex;align-items:center;gap:7px;">
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            Tambah Layanan
        </button>
    </div>

    <div class="card">
        <div style="overflow-x:auto;">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Layanan</th>
                        <th>Harga</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($layanans as $l)
                    <tr>
                        <td style="color:#444;font-size:12px;">{{ $l->Id_Layanan }}</td>
                        <td style="color:#E5E5E5;font-weight:600;">{{ $l->Nama_Layanan }}</td>
                        <td style="color:#C9A84C;font-weight:700;">Rp {{ number_format($l->Harga,0,',','.') }}</td>
                        <td style="color:#666;font-size:12.5px;">{{ $l->deskripsi ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $l->is_active ? 'b-active' : 'b-inactive' }}">
                                {{ $l->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td>
                            <div style="display:flex;gap:6px;">
                                <button onclick='openEdit(@json($l))' class="btn btn-sm btn-ghost">Edit</button>
                                <form method="POST" action="{{ route('admin.layanans.destroy', $l->Id_Layanan) }}"
                                      onsubmit="return confirm('Hapus layanan ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-red">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" style="text-align:center;color:#444;padding:36px;">Belum ada layanan</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- ── MODAL TAMBAH ── --}}
<div class="modal-wrap" id="modal-add">
    <div class="modal-box">
        <div style="display:flex;align-items:center;justify-content:space-between;padding:18px 20px;border-bottom:1px solid #1e1e1e;">
            <p style="font-weight:700;font-size:15px;">Tambah Layanan</p>
            <button onclick="closeModal('modal-add')" style="background:none;border:none;color:#555;cursor:pointer;font-size:18px;">✕</button>
        </div>
        <form method="POST" action="{{ route('admin.layanans.store') }}" style="padding:20px;display:flex;flex-direction:column;gap:14px;">
            @csrf
            <div>
                <label class="lbl">Nama Layanan</label>
                <input type="text" name="Nama_Layanan" class="inp" placeholder="Haircut Classic" required>
            </div>
            <div>
                <label class="lbl">Harga (Rp)</label>
                <input type="number" name="Harga" class="inp" placeholder="35000" required>
            </div>
            <div>
                <label class="lbl">Deskripsi</label>
                <textarea name="deskripsi" class="inp" rows="2" placeholder="Deskripsi singkat layanan..." style="resize:vertical;"></textarea>
            </div>
            <div>
                <label class="lbl">Status</label>
                <select name="is_active" class="inp">
                    <option value="1">Aktif</option>
                    <option value="0">Nonaktif</option>
                </select>
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:4px;">
                <button type="button" onclick="closeModal('modal-add')" class="btn btn-ghost">Batal</button>
                <button type="submit" class="btn btn-gold">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- ── MODAL EDIT ── --}}
<div class="modal-wrap" id="modal-edit">
    <div class="modal-box">
        <div style="display:flex;align-items:center;justify-content:space-between;padding:18px 20px;border-bottom:1px solid #1e1e1e;">
            <p style="font-weight:700;font-size:15px;">Edit Layanan</p>
            <button onclick="closeModal('modal-edit')" style="background:none;border:none;color:#555;cursor:pointer;font-size:18px;">✕</button>
        </div>
        <form method="POST" id="edit-form" style="padding:20px;display:flex;flex-direction:column;gap:14px;">
            @csrf @method('PUT')
            <div>
                <label class="lbl">Nama Layanan</label>
                <input type="text" name="Nama_Layanan" id="edit-nama" class="inp" required>
            </div>
            <div>
                <label class="lbl">Harga (Rp)</label>
                <input type="number" name="Harga" id="edit-harga" class="inp" required>
            </div>
            <div>
                <label class="lbl">Deskripsi</label>
                <textarea name="deskripsi" id="edit-deskripsi" class="inp" rows="2" style="resize:vertical;"></textarea>
            </div>
            <div>
                <label class="lbl">Status</label>
                <select name="is_active" id="edit-status" class="inp">
                    <option value="1">Aktif</option>
                    <option value="0">Nonaktif</option>
                </select>
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:4px;">
                <button type="button" onclick="closeModal('modal-edit')" class="btn btn-ghost">Batal</button>
                <button type="submit" class="btn btn-gold">Update</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openModal(id) { document.getElementById(id).classList.add('open'); document.body.style.overflow='hidden'; }
function closeModal(id) { document.getElementById(id).classList.remove('open'); document.body.style.overflow=''; }
// Close on backdrop click
document.querySelectorAll('.modal-wrap').forEach(m => m.addEventListener('click', function(e){ if(e.target===this) closeModal(this.id); }));

function openEdit(data) {
    document.getElementById('edit-form').action = '/admin/layanans/' + data.Id_Layanan;
    document.getElementById('edit-nama').value     = data.Nama_Layanan;
    document.getElementById('edit-harga').value    = data.Harga;
    document.getElementById('edit-deskripsi').value= data.deskripsi ?? '';
    document.getElementById('edit-status').value   = data.is_active ? '1' : '0';
    openModal('modal-edit');
}
</script>
@endpush
@endsection
