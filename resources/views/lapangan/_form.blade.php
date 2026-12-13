@if ($errors->any())
    <div class="alert">
        @foreach ($errors->all() as $pesan)
            <div>{{ $pesan }}</div>
        @endforeach
    </div>
@endif

<label>Nama Lapangan</label>
<input type="text" name="nama_lapangan" value="{{ old('nama_lapangan', $lapangan->nama_lapangan) }}" required>

<label>Jenis Olahraga</label>
<input type="text" name="jenis_olahraga" placeholder="Futsal, Badminton, Basket..."
       value="{{ old('jenis_olahraga', $lapangan->jenis_olahraga) }}" required>

<label>Jenis Rumput / Lantai</label>
<select name="jenis_permukaan">
    @foreach (\App\Models\Lapangan::PERMUKAAN as $o)
        <option value="{{ $o }}" @selected(old('jenis_permukaan', $lapangan->jenis_permukaan) == $o)>{{ $o }}</option>
    @endforeach
</select>

<div class="baris">
    <div>
        <label>Panjang (m)</label>
        <input type="number" step="0.01" min="0" name="panjang" value="{{ old('panjang', $lapangan->panjang) }}" required>
    </div>
    <div>
        <label>Lebar (m)</label>
        <input type="number" step="0.01" min="0" name="lebar" value="{{ old('lebar', $lapangan->lebar) }}" required>
    </div>
</div>

<label>Status Fisik</label>
<select name="status_fisik">
    @foreach (\App\Models\Lapangan::STATUS as $o)
        <option value="{{ $o }}" @selected(old('status_fisik', $lapangan->status_fisik) == $o)>{{ $o }}</option>
    @endforeach
</select>

<label>Keterangan</label>
<textarea name="keterangan" rows="3">{{ old('keterangan', $lapangan->keterangan) }}</textarea>

<button type="submit" class="btn btn-hijau">Simpan</button>
<a href="{{ route('lapangan.index') }}" class="btn">Batal</a>