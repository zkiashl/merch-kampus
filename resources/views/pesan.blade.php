@extends('layouts.app')

@section('title', 'Form Pesanan Souvenir | Merch Kampus')

@section('content')
<div class="py-5" style="background: var(--bs-tertiary-bg, #faf5f7); min-height: 75vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 p-md-5">
                        <h1 class="h3 fw-bold mb-4">Form Pesanan Souvenir</h1>

                        <form method="POST" action="#">
                            @csrf
                            <div class="mb-3">
                                <label for="nama" class="form-label fw-medium">Nama penerima</label>
                                <input
                                    type="text"
                                    id="nama"
                                    name="nama"
                                    class="form-control form-control-lg rounded-3"
                                    placeholder="Masukkan nama penerima"
                                >
                            </div>

                            <div class="mb-3">
                                <label for="provinsi" class="form-label fw-medium">Provinsi</label>
                                <select id="provinsi" name="provinsi" class="form-select form-select-lg rounded-3">
                                    <option value="">Pilih provinsi</option>
                                    @foreach ($provinsi as $p)
                                        <option value="{{ $p['id'] }}">{{ $p['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-0">
                                <label for="kota" class="form-label fw-medium">Kota / Kabupaten</label>
                                <select id="kota" name="kota" class="form-select form-select-lg rounded-3">
                                    <option value="">Pilih kota</option>
                                </select>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('provinsi')
  .addEventListener('change', async function () {
    const kota = document.getElementById('kota');
    if (!this.value) {
      kota.innerHTML = '<option value="">Pilih kota</option>';
      return;
    }
    kota.innerHTML = '<option value="">Memuat...</option>';
    const res = await fetch('/pesan/kota/' + this.value);
    const data = await res.json();
    kota.innerHTML = '<option value="">Pilih kota</option>';
    data.forEach(k => {
      kota.innerHTML += `<option value="${k.id}">${k.name}</option>`;
    });
  });
</script>
@endpush