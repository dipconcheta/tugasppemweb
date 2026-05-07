@extends('layouts.admin')
@section('title', 'Barber')
@section('page-title', 'Manajemen Barber')

@section('content')
<div class="fade-up">

    <div style="display:flex;justify-content:flex-end;margin-bottom:16px;">
        <button onclick="openModal('modal-add')" class="btn btn-gold" style="display:flex;align-items:center;gap:7px;">
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            Tambah Barber
        </button>
    </div>

    <div class="card">
        <div style="overflow-x:auto;">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Jenis Kelamin</th>
                        <th>No. HP</th>
                        <th>Total Booking</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barbers as $b)
                    <tr>
                        <td style="color:#444;font-size:12px;">{{ $b->Id_Barber }}</td>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px;">
                                <div style="width:32px;height:32px;border-radius:50%;background:rgba(201,168,76,.1);border:1px solid rgba(201,168,76,.2);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                    <svg width="14" height="14" fill="none" stroke="#C9A84C" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                </div>
                                <p style="color:#E5E5E5;font-weight:600;font-size:13.5px;">{{ $b->Nama }}</p>
                            </div>
                        </td>
                        <td style="color:#888;">{{ $b->Jenis_Kelamin }}</td>
                        <td style="color:#888;">{{ $b->No_Hp }}</td>
                        <td style="color:#ccc;">{{ $b->bookings_count ?? 0 }} booking</td>
                        <td>
                            <span class="badge {{ $b->is_active ? 'b-active' : 'b-inactive' }}">
                                {{ $b->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td>
                            <div style="display:flex;gap:6px;">
                                <button onclick='openEdit(@json($b))' class="btn btn-sm btn-ghost">Edit</button>
                                <form method="POST" action="{{ route('admin.barbers.destroy', $b->Id_Barber) }}"
                                      onsubmit="return confirm('Hapus barber ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-red">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" style="text-align:center;color:#444;padding:36px;">Belum ada barber</td></tr>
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
            <p style="font-weight:700;font-size:15px;">Tambah Barber</p>
            <button onclick="closeModal('modal-add')" style="background:none;border:none;color:#555;cursor:pointer;font-size:18px;">✕</button>
        </div>
        <form method="POST" action="{{ route('admin.barbers.store') }}" style="padding:20px;display:flex;flex-direction:column;gap:14px;">
            @csrf
            <div>
                <label class="lbl">Nama Lengkap</label>
                <input type="text" name="Nama" class="inp" placeholder="Nama barber" required>
            </div>
            <div>
                <label class="lbl">Jenis Kelamin</label>
                <select name="Jenis_Kelamin" class="inp" required>
                    <option value="">Pilih</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>
            <div>
                <label class="lbl">No. HP</label>
                <input type="text" name="No_Hp" class="inp" placeholder="08xxxxxxxxxx" required>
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
            <p style="font-weight:700;font-size:15px;">Edit Barber</p>
            <button onclick="closeModal('modal-edit')" style="background:none;border:none;color:#555;cursor:pointer;font-size:18px;">✕</button>
        </div>
        <form method="POST" id="edit-form" style="padding:20px;display:flex;flex-direction:column;gap:14px;">
            @csrf @method('PUT')
            <div>
                <label class="lbl">Nama Lengkap</label>
                <input type="text" name="Nama" id="edit-nama" class="inp" required>
            </div>
            <div>
                <label class="lbl">Jenis Kelamin</label>
                <select name="Jenis_Kelamin" id="edit-jk" class="inp" required>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>
            <div>
                <label class="lbl">No. HP</label>
                <input type="text" name="No_Hp" id="edit-nohp" class="inp" required>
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
document.querySelectorAll('.modal-wrap').forEach(m => m.addEventListener('click', function(e){ if(e.target===this) closeModal(this.id); }));

function openEdit(data) {
    document.getElementById('edit-form').action = '/admin/barbers/' + data.Id_Barber;
    document.getElementById('edit-nama').value   = data.Nama;
    document.getElementById('edit-jk').value     = data.Jenis_Kelamin;
    document.getElementById('edit-nohp').value   = data.No_Hp;
    document.getElementById('edit-status').value = data.is_active ? '1' : '0';
    openModal('modal-edit');
}
</script>
@endpush
@endsection
