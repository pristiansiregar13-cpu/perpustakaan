<label>No. Anggota</label>
<input type="text" name="no_anggota" value="{{ old('no_anggota', $member->no_anggota ?? '') }}">
@error('no_anggota') <div class="error">{{ $message }}</div> @enderror

<label>Nama</label>
<input type="text" name="nama" value="{{ old('nama', $member->nama ?? '') }}">
@error('nama') <div class="error">{{ $message }}</div> @enderror

<label>Telepon</label>
<input type="text" name="telepon" value="{{ old('telepon', $member->telepon ?? '') }}">

<button type="submit">Simpan</button>
<a href="{{ route('members.index') }}">Batal</a>