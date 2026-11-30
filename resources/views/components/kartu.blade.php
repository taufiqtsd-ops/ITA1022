@props(['anggota', 'guru' => false])

<button class="card {{ $guru ? 'g' : '' }}" type="button" aria-label="Kartu {{ $anggota['nama'] }}">
    <div class="fl">
        <div class="f">
            <div class="ph">
                @if ($anggota['foto'])
                    <img src="{{ asset('foto/' . $anggota['foto']) }}" alt="Foto {{ $anggota['nama'] }}">
                @else
                    <span>{{ mb_strtoupper(mb_substr($anggota['nama'], 0, 1)) }}</span>
                @endif
            </div>
            <h3>{{ $anggota['nama'] }}</h3>
            <small>{{ $anggota['julukan'] ?: ($guru ? 'Wali kelas' : 'Siswa') }}</small>
        </div>
        <div class="b">
            <h3>{{ $anggota['nama'] }}</h3>
            <dl>
                @unless ($guru)
                    <dt>Asal sekolah</dt><dd>{{ $anggota['sekolah'] }}</dd>
                @endunless
                <dt>{{ $guru ? 'Jabatan' : 'PTN tujuan' }}</dt><dd>{{ $anggota['ptn'] }}</dd>
            </dl>
        </div>
    </div>
</button>