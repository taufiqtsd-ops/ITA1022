@extends('layouts.app')

@section('content')

    {{-- HERO --}}
    <div class="hero" id="beranda">
        <svg class="dd fly hide" style="right:6%;top:10px;color:var(--blue)"><use href="#plane"/></svg>
        <svg class="dd hide" style="left:46%;top:30px;color:var(--red);width:44px;height:44px"><use href="#star"/></svg>
        <svg class="dd hide" style="left:42%;bottom:20px;color:var(--ink);width:80px;height:80px"><use href="#arrow"/></svg>

        <div>
            <h1>Kelas ITA 1022</h1>
            <p>Dua belas siswa dan satu wali kelas, siap bantai UTBK 2027.</p>
            <a class="btn" href="#anggota">Kenalan dengan kami</a>
            <a class="btn w" href="#profil">Tentang kami</a>

            <div class="win" aria-hidden="true">
                <div class="top"><i></i><i></i><i></i><span>halo.html</span></div>
                <div class="bd"><b>Halo, dunia!</b>Ini halaman kelas kami.</div>
            </div>
        </div>

        <figure class="polaroid">
            <div class="im">
                @if ($fotoKelas)
                    <img src="{{ asset('foto/' . $fotoKelas) }}" alt="Foto satu kelas ITA 1022">
                @else
                    <span>Foto satu kelas<br>akan ditempel di sini</span>
                @endif
            </div>
            <figcaption>ITA 1022</figcaption>
        </figure>
    </div>

    {{-- PROFIL KELAS --}}
    <section class="s" id="profil">
        <svg class="dd hide" style="right:8%;top:40px;color:#7aa7e8;width:90px;height:90px"><use href="#cloud"/></svg>
        <h2>Profil kelas</h2>
        <div class="txt">
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris.</p>
            <p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim.</p>
        </div>
    </section>

    {{-- ANGGOTA KELAS --}}
    <section class="s" id="anggota">
        <svg class="dd hide" style="right:6%;top:36px;color:#e0a800;width:72px;height:72px"><use href="#bulb"/></svg>
        <h2>Anggota kelas</h2><br>
        <p class="lead">Arahkan kursor ke kartu untuk melihat data diri. Di HP, ketuk kartunya.</p>

        <div class="guru">
            <x-kartu :anggota="$guru" :guru="true" />
        </div>

        <div class="deck">
            @foreach ($anggota as $a)
                <x-kartu :anggota="$a" />
            @endforeach
        </div>
    </section>

    {{-- PENGUMUMAN --}}
    <section class="s" id="pengumuman">
        <svg class="dd hide" style="right:10%;top:44px;color:var(--red);width:50px;height:50px"><use href="#star"/></svg>
        <h2>Pengumuman</h2>
        <div class="txt">
            <p><b>Kita siap bantai UTBK 2027!</b></p>
        </div>
    </section>

@endsection