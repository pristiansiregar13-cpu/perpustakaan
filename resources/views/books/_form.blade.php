<label>Judul</label>
<input type="text" name="judul" value="{{ old('judul', $book->judul ?? '') }}">
@error('judul') <div class="error">{{ $message }}</div> @enderror

<label>Penulis</label>
<input type="text" name="penulis" value="{{ old('penulis', $book->penulis ?? '') }}">
@error('penulis') <div class="error">{{ $message }}</div> @enderror

<label>Penerbit</label>
<input type="text" name="penerbit" value="{{ old('penerbit', $book->penerbit ?? '') }}">
@error('penerbit') <div class="error">{{ $message }}</div> @enderror

<label>Tahun</label>
<input type="number" name="tahun" value="{{ old('tahun', $book->tahun ?? '') }}">
@error('tahun') <div class="error">{{ $message }}</div> @enderror

<label>Stok</label>
<input type="number" name="stok" value="{{ old('stok', $book->stok ?? 0) }}">
@error('stok') <div class="error">{{ $message }}</div> @enderror

<button type="submit">Simpan</button>
<a href="{{ route('books.index') }}">Batal</a>