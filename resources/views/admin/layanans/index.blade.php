@extends('layouts.admin')
@section('title', 'Layanan')
@section('page-title', 'Manajemen Layanan')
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
            Tambah Layanan
        </button>
    </div>

    <div class="card">
        <div style="overflow-x:auto;">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Foto</th>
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
                        <td>
                            <div style="width:50px;height:40px;border-radius:6px;background:#1a1a1a;border:1px solid #333;overflow:hidden;">
                                <img src="{{ $l->gambar ? asset('storage/'.$l->gambar) : 'https://ui-avatars.com/api/?name='.urlencode($l->Nama_Layanan).'&background=random' }}" 
                                     style="width:100%;height:100%;object-fit:cover;">
                            </div>
                        </td>
                        <td style="color:#E5E5E5;font-weight:600;">{{ $l->Nama_Layanan }}</td>
                        <td style="color:#C9A84C;">Rp {{ number_format($l->Harga, 0, ',', '.') }}</td>
                        <td style="color:#888;font-size:12.5px;">{{ Str::limit($l->deskripsi, 40) }}</td>
                        <td>
                            <span class="badge {{ $l->is_active ? 'b-active' : 'b-inactive' }}">
                                {{ $l->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td>
                            <div style="display:flex;gap:6px;">
                                <button onclick='openEdit(@json($l))' class="btn btn-sm btn-ghost">Edit</button>
                                <button type="button" onclick="confirmDelete('{{ route('admin.layanans.destroy', $l->Id_Layanan) }}', '{{ $l->Nama_Layanan }}')" class="btn btn-sm btn-red">Hapus</button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" style="text-align:center;color:#444;padding:36px;">Belum ada layanan</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal-wrap {{ $errors->any() && !session('edit_mode') ? 'open' : '' }}" id="modal-add">
    <div class="modal-box">
        <div style="display:flex;align-items:center;justify-content:space-between;padding:18px 20px;border-bottom:1px solid #1e1e1e;">
            <p style="font-weight:700;font-size:15px;">Tambah Layanan</p>
            <button onclick="closeModal('modal-add')" style="background:none;border:none;color:#555;cursor:pointer;font-size:18px;">✕</button>
        </div>
        <form method="POST" action="{{ route('admin.layanans.store') }}" enctype="multipart/form-data" style="padding:20px;display:flex;flex-direction:column;gap:14px;">
            @csrf
            <div>
                <label class="lbl">Nama Layanan</label>
                <input type="text" name="Nama_Layanan" value="{{ old('Nama_Layanan') }}" class="inp @error('Nama_Layanan') is-invalid @enderror">
                @error('Nama_Layanan') <small style="color: #ef4444; font-size: 11px;">{{ $message }}</small> @enderror
            </div>
            <div>
                <label class="lbl">Harga</label>
                <input type="number" name="Harga" value="{{ old('Harga') }}" class="inp @error('Harga') is-invalid @enderror">
                @error('Harga') <small style="color: #ef4444; font-size: 11px;">{{ $message }}</small> @enderror
            </div>
            <div>
                <label class="lbl">Deskripsi</label>
                <textarea name="deskripsi" class="inp" style="height:80px;">{{ old('deskripsi') }}</textarea>
                @error('deskripsi') <small style="color: #ef4444; font-size: 11px;">{{ $message }}</small> @enderror
            </div>
            <div>
                <label class="lbl">Status</label>
                <select name="is_active" class="inp">
                    <option value="1" {{ old('is_active') == '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <div style="border-top:1px solid #222; padding-top:14px;">
                <label class="lbl">Foto Layanan</label>
                <input type="file" name="gambar" class="inp" accept="image/*">
                @error('gambar') <small style="color: #ef4444; font-size: 11px;">{{ $message }}</small> @enderror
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
            <p style="font-weight:700;font-size:15px;">Edit Layanan</p>
            <button onclick="closeModal('modal-edit')" style="background:none;border:none;color:#555;cursor:pointer;font-size:18px;">✕</button>
        </div>
        <form method="POST" id="edit-form" action="{{ session('edit_url') ?? '#' }}" enctype="multipart/form-data" style="padding:20px;display:flex;flex-direction:column;gap:14px;">
            @csrf @method('PUT')
            <div>
                <label class="lbl">Nama Layanan</label>
                <input type="text" name="Nama_Layanan" id="edit-nama" value="{{ old('Nama_Layanan') }}" class="inp @error('Nama_Layanan') is-invalid @enderror">
                @error('Nama_Layanan') <small style="color: #ef4444; font-size: 11px;">{{ $message }}</small> @enderror
            </div>
            <div>
                <label class="lbl">Harga</label>
                <input type="number" name="Harga" id="edit-harga" value="{{ old('Harga') }}" class="inp @error('Harga') is-invalid @enderror">
                @error('Harga') <small style="color: #ef4444; font-size: 11px;">{{ $message }}</small> @enderror
            </div>
            <div>
                <label class="lbl">Deskripsi</label>
                <textarea name="deskripsi" id="edit-deskripsi" class="inp" style="height:80px;">{{ old('deskripsi') }}</textarea>
                @error('deskripsi') <small style="color: #ef4444; font-size: 11px;">{{ $message }}</small> @enderror
            </div>
            <div>
                <label class="lbl">Status</label>
                <select name="is_active" id="edit-status" class="inp">
                    <option value="1">Aktif</option>
                    <option value="0">Nonaktif</option>
                </select>
            </div>
            <div style="border-top:1px solid #222; padding-top:14px; display:flex; align-items:center; gap:15px;">
                <img id="edit-preview" src="" style="width:50px;height:50px;border-radius:6px;object-fit:cover;border:1px solid #333;background:#1a1a1a;">
                <div style="flex:1;">
                    <label class="lbl" style="margin:0;">Ganti Foto (Opsional)</label>
                    <input type="file" name="gambar" class="inp" style="margin-top:5px;font-size:12px;" accept="image/*">
                    @error('gambar') <small style="color: #ef4444; font-size: 11px;">{{ $message }}</small> @enderror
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
            <h3 style="font-size: 18px; font-weight: 700; margin-bottom: 8px; color: #fff;">Hapus Layanan?</h3>
            <p style="color: #888; font-size: 14px; margin-bottom: 24px;">Anda yakin ingin menghapus layanan <strong id="delete-item-name"></strong>? Data ini tidak bisa dikembalikan.</p>
            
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
function closeModal(id) { 
    document.getElementById(id).classList.remove('open'); 
    document.body.style.overflow=''; 
}
document.querySelectorAll('.modal-wrap').forEach(m => m.addEventListener('click', function(e){ if(e.target===this) closeModal(this.id); }));

function openEdit(data) {
    document.getElementById('edit-form').action = '/admin/layanans/' + data.Id_Layanan;
    document.getElementById('edit-nama').value     = data.Nama_Layanan;
    document.getElementById('edit-harga').value    = data.Harga;
    document.getElementById('edit-deskripsi').value= data.deskripsi ?? '';
    document.getElementById('edit-status').value   = data.is_active ? '1' : '0';

    const previewImg = document.getElementById('edit-preview');
    previewImg.src = data.gambar ? '/storage/' + data.gambar : 'https://ui-avatars.com/api/?name=' + encodeURIComponent(data.Nama_Layanan) + '&background=random';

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