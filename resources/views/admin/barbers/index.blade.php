@extends('layouts.admin')
@section('title', 'Barber')
@section('page-title', 'Manajemen Barber')

@section('content')
<div class="fade-up">

    @if(session('success'))
        <div style="padding: 15px; background: rgba(34, 197, 94, 0.1); border: 1px solid #22c55e; color: #22c55e; border-radius: 8px; margin-bottom: 20px; font-size: 14px; display: flex; align-items: center; gap: 10px;">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            {{ session('success') }}
        </div>
    @endif

  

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
                        <th>Foto</th>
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
                            <div style="width:40px;height:40px;border-radius:8px;background:#1a1a1a;border:1px solid #333;overflow:hidden;">
                                <img src="{{ $b->foto ? asset('storage/'.$b->foto) : 'https://ui-avatars.com/api/?name='.urlencode($b->Nama).'&background=random' }}" 
                                     style="width:100%;height:100%;object-fit:cover;">
                            </div>
                        </td>
                        <td>
                            <p style="color:#E5E5E5;font-weight:600;font-size:13.5px;">{{ $b->Nama }}</p>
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
                                <button type="button" onclick="confirmDelete('{{ route('admin.barbers.destroy', $b->Id_Barber) }}', '{{ $b->Nama }}')" class="btn btn-sm btn-red">Hapus</button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" style="text-align:center;color:#444;padding:36px;">Belum ada barber</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal-wrap {{ $errors->any() && !session('edit_mode') ? 'open' : '' }}" id="modal-add">
    <div class="modal-box">
        <div style="display:flex;align-items:center;justify-content:space-between;padding:18px 20px;border-bottom:1px solid #1e1e1e;">
            <p style="font-weight:700;font-size:15px;">Tambah Barber</p>
            <button onclick="closeModal('modal-add')" style="background:none;border:none;color:#555;cursor:pointer;font-size:18px;">✕</button>
        </div>
        <form method="POST" action="{{ route('admin.barbers.store') }}" enctype="multipart/form-data" style="padding:20px;display:flex;flex-direction:column;gap:14px;">
            @csrf
            <div>
                <label class="lbl">Nama Lengkap</label>
                <input type="text" name="Nama" value="{{ old('Nama') }}" class="inp @error('Nama') is-invalid @enderror" placeholder="Nama barber">
                @error('Nama') <small style="color: #ef4444; font-size: 11px;">{{ $message }}</small> @enderror
            </div>
            <div>
                <label class="lbl">Jenis Kelamin</label>
                <select name="Jenis_Kelamin" class="inp @error('Jenis_Kelamin') is-invalid @enderror">
                    <option value="">Pilih</option>
                    <option value="Laki-laki" {{ old('Jenis_Kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ old('Jenis_Kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
                @error('Jenis_Kelamin') <small style="color: #ef4444; font-size: 11px;">{{ $message }}</small> @enderror
            </div>
            <div>
                <label class="lbl">No. HP</label>
                <input type="text" name="No_Hp" value="{{ old('No_Hp') }}" class="inp @error('No_Hp') is-invalid @enderror" placeholder="08xxxxxxxxxx">
                @error('No_Hp') <small style="color: #ef4444; font-size: 11px;">{{ $message }}</small> @enderror
            </div>
            <div>
                <label class="lbl">Status</label>
                <select name="is_active" class="inp">
                    <option value="1" {{ old('is_active') == '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <div style="border-top: 1px solid #222; padding-top: 14px;">
                <label class="lbl">Foto Profile</label>
                <input type="file" name="foto" class="inp" accept="image/*">
                @error('foto') <small style="color: #ef4444; font-size: 11px;">{{ $message }}</small> @enderror
                <small style="color:#555;font-size:11px; display:block;">Format: JPG, PNG, JPEG (Maks. 2MB)</small>
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:4px;">
                <button type="button" onclick="closeModal('modal-add')" class="btn btn-ghost">Batal</button>
                <button type="submit" class="btn btn-gold">Simpan</button>
            </div>
        </form>
    </div>
</div>

<div class="modal-wrap {{ $errors->any() && session('edit_mode') ? 'open' : '' }}" id="modal-edit">
    <div class="modal-box">
        <div style="display:flex;align-items:center;justify-content:space-between;padding:18px 20px;border-bottom:1px solid #1e1e1e;">
            <p style="font-weight:700;font-size:15px;">Edit Barber</p>
            <button onclick="closeModal('modal-edit')" style="background:none;border:none;color:#555;cursor:pointer;font-size:18px;">✕</button>
        </div>
        <form method="POST" id="edit-form" enctype="multipart/form-data" style="padding:20px;display:flex;flex-direction:column;gap:14px;">
            @csrf @method('PUT')
            <div>
                <label class="lbl">Nama Lengkap</label>
                <input type="text" name="Nama" id="edit-nama" value="{{ old('Nama') }}" class="inp @error('Nama') is-invalid @enderror">
                @error('Nama') <small style="color: #ef4444; font-size: 11px;">{{ $message }}</small> @enderror
            </div>
            <div>
                <label class="lbl">Jenis Kelamin</label>
                <select name="Jenis_Kelamin" id="edit-jk" class="inp @error('Jenis_Kelamin') is-invalid @enderror">
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
                @error('Jenis_Kelamin') <small style="color: #ef4444; font-size: 11px;">{{ $message }}</small> @enderror
            </div>
            <div>
                <label class="lbl">No. HP</label>
                <input type="text" name="No_Hp" id="edit-nohp" value="{{ old('No_Hp') }}" class="inp @error('No_Hp') is-invalid @enderror">
                @error('No_Hp') <small style="color: #ef4444; font-size: 11px;">{{ $message }}</small> @enderror
            </div>
            <div>
                <label class="lbl">Status</label>
                <select name="is_active" id="edit-status" class="inp">
                    <option value="1">Aktif</option>
                    <option value="0">Nonaktif</option>
                </select>
            </div>
            <div style="border-top: 1px solid #222; padding-top: 14px; display:flex; align-items:center; gap:15px;">
                <img id="edit-preview" src="" style="width:50px;height:50px;border-radius:8px;object-fit:cover;background:#1a1a1a;border:1px solid #333;">
                <div style="flex:1;">
                    <label class="lbl" style="margin:0;">Ganti Foto (Opsional)</label>
                    <input type="file" name="foto" class="inp" style="margin-top:5px;font-size:12px;" accept="image/*">
                    @error('foto') <small style="color: #ef4444; font-size: 11px;">{{ $message }}</small> @enderror
                </div>
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:4px;">
                <button type="button" onclick="closeModal('modal-edit')" class="btn btn-ghost">Batal</button>
                <button type="submit" class="btn btn-gold">Update</button>
            </div>
        </form>
    </div>
</div>

<div class="modal-wrap" id="modal-delete">
    <div class="modal-box" style="max-width: 400px;">
        <div style="padding: 24px; text-align: center;">
            <div style="width: 60px; height: 60px; background: rgba(239, 68, 68, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                <svg width="30" height="30" fill="none" stroke="#ef4444" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <h3 style="font-size: 18px; font-weight: 700; margin-bottom: 8px; color: #fff;">Hapus Barber?</h3>
            <p style="color: #888; font-size: 14px; margin-bottom: 24px;">Anda yakin ingin menghapus <strong id="delete-item-name"></strong>? Tindakan ini tidak dapat dibatalkan.</p>
            
            <form id="delete-form" method="POST">
                @csrf @method('DELETE')
                <div style="display: flex; gap: 12px; justify-content: center;">
                    <button type="button" onclick="closeModal('modal-delete')" class="btn btn-ghost" style="flex: 1;">Batal</button>
                    <button type="submit" class="btn btn-red" style="flex: 1;">Ya, Hapus</button>
                </div>
            </form>
        </div>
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

    const previewImg = document.getElementById('edit-preview');
    if(data.foto) {
        previewImg.src = '/storage/' + data.foto;
    } else {
        previewImg.src = 'https://ui-avatars.com/api/?name=' + encodeURIComponent(data.Nama) + '&background=random';
    }

    openModal('modal-edit');
}

function confirmDelete(url, name) {
    document.getElementById('delete-form').action = url;
    document.getElementById('delete-item-name').innerText = name;
    openModal('modal-delete');
}
</script>
@endpush
@endsection