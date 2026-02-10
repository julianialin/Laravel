<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>From Ubah Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>

    <div class="container mt-4">
        <h3 class="mb-4">Form Ubah Siswa</h3>

        <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
        @csrf
         @method('PUT')


            <div class="mb-3">
                <label class="form-label">NIS</label>
                <input type="text" class="form-control" name="nis" value="{{ $siswa->nis}}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kelas</label>
                <select name="kelas_id" class="form-control" required>
                    <option value="">-- pilih kelas --</option>
                 @foreach ($kelas as $k)
                    <option value="{{ $k->id }}"
                     {{ $siswa->kelas_id == $k->id ? 'selected' : '' }}>
                   {{ $k->nama_kelas }}
                    </option>

                @endforeach
             </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Siswa</label>
                <input type="text" class="form-control" name="nama_siswa"
                  value="{{ $siswa->nama_siswa }}">
            </div>

            <div class="mb-3">
                <label class="form-label">jenis kelamin</label>
                <select class="form-control" name="jenis_kelamin" required>
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="L" {{ $siswa->jenis_kelamin == 'L' ? 'selected' :'' }}>
                        Laki-laki
                    </option>
                    <option value="P" {{ $siswa->jenis_kelamin == 'P' ? 'selected' :'' }}>
                        Perempuan
                    </option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Lahir</label>
                <input type="date" class="form-control" name="tanggal_lahir"
                   value="{{ $siswa->tanggal_lahir }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea class="form-control" name="alamat" rows="3" required>{{ $siswa->alamat }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" name="email"
                    value="{{ $siswa->email }} " required>
            </div>

            <div class="mb-3">
                <label class="form-label">No telepon</label>
                <input type="text" class="form-control" name="no_telepon"
                  value="{{ $siswa->no_telepon }}" required>
            </div>
            <button type="submit" class="btn btn-primary">simpan</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>