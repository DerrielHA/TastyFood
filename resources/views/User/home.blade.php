@extends('layouts.home-app')
@section('pageTitle', 'GALERY KAMI')
@section('content')

    <div class="content-all">
        <div class="container-home">
            <div class="content-header" data-aos="fade-right">
                <hr class="line-title">
                <h1>{{ $profil->judul ?? 'HEALTHY' }}</h1>
                <h2>INDONESIAN FOOD</h2>
                <p class="home-intro-text">
                    {{ $profil->deskripsi ?? 'Tasty Food menghadirkan hidangan lezat dengan bahan berkualitas dan resep pilihan.' }}
                </p>
                <a href="/tentang">
                    <button class="btn-tentangkami">TENTANG KAMI</button>
                </a>
            </div>
            <div class="foto-kanan-atas">
                <img src="{{ asset('assets/makanan-makanan.png') }}" alt="kanan atas">
            </div>
        </div>

        <div class="tentangkami-home">
            <div class="isi-tentangkami" data-aos="fade-up">
                <h1>TENTANG KAMI</h1>
                <p>{{ $profil->deskripsi ?? 'Informasi tentang Tasty Food akan tampil di sini.' }}</p>
                <hr class="line-tentang">
            </div>
        </div>

        <section class="menu-background">
            <div class="menu-section">
                <div class="carousel-menu">
                    <div class="menu-group">
                        <div class="menu-card">
                            <img src="{{ asset('assets/nasgorgoreng.png') }}" alt="Nasi Goreng">
                            <h2>Nasi Goreng</h2>
                            <p>Nasi goreng adalah hidangan nasi yang digoreng dalam sebuah wajan atau penggorengan, menghasilkan cita rasa gurih yang khas.</p>
                        </div>
                        <div class="menu-card">
                            <img src="{{ asset('assets/makanan 3.png') }}" alt="Bakso">
                            <h2>Bakso</h2>
                            <p>Bakso adalah hidangan sup bola daging khas Indonesia yang umumnya terbuat dari campuran daging sapi giling dan tepung tapioka.</p>
                        </div>
                        <div class="menu-card">
                            <img src="{{ asset('assets/rawon2.png') }}" alt="Rawon">
                            <h2>Rawon</h2>
                            <p>Rawon adalah sup daging sapi khas Jawa Timur yang memiliki ciri khas kuah berwarna hitam pekat.</p>
                        </div>
                        <div class="menu-card">
                            <img src="{{ asset('assets/makanan 4.png') }}" alt="Mie Ayam">
                            <h2>Mie Ayam</h2>
                            <p>Mie ayam adalah hidangan mi khas Indonesia yang dibumbui minyak ayam gurih dan disajikan dengan topping potongan daging ayam masak kecap yang manis gurih.</p>
                        </div>
                        <div class="menu-card">
                            <img src="{{ asset('assets/rendang (2).png') }}" alt="Rendang">
                            <h2>Rendang</h2>
                            <p>Rendang adalah hidangan daging yang dimasak dengan bumbu rempah khas Indonesia dan memiliki tekstur yang lembut dan cita rasa yang kaya.</p>
                        </div>
                    </div>

                    <div class="menu-group" aria-hidden="true">
                        <div class="menu-card">
                            <img src="{{ asset('assets/soto.png') }}" alt="Soto">
                            <h2>Soto</h2>
                            <p>Soto adalah sup daging khas Indonesia yang memiliki kuah bening dan cita rasa yang lezat.</p>
                        </div>
                        <div class="menu-card">
                            <img src="{{ asset('assets/sateaymm.png') }}" alt="Sate Ayam">
                            <h2>Sate Ayam</h2>
                            <p>Sate ayam adalah hidangan daging ayam yang ditusuk dan dimasak dengan bumbu khas Indonesia.</p>
                        </div>
                        <div class="menu-card">
                            <img src="{{ asset('assets/pecel.png') }}" alt="Pecel">
                            <h2>Pecel</h2>
                            <p>Pecel adalah hidangan salad khas Indonesia yang terbuat dari sayuran segar yang disiram dengan bumbu kacang yang gurih.</p>
                        </div>
                        <div class="menu-card">
                            <img src="{{ asset('assets/ayam geprek.png') }}" alt="Ayam Geprek">
                            <h2>Ayam Geprek</h2>
                            <p>Ayam geprek adalah hidangan ayam yang digoreng dan kemudian dihancurkan atau digeprek dengan bumbu pedas yang gurih.</p>
                        </div>
                        <div class="menu-card">
                            <img src="{{ asset('assets/nasi rames.png') }}" alt="Nasi Rames">
                            <h2>Nasi Rames</h2>
                            <p>Nasi rames adalah hidangan nasi yang disajikan dengan lauk pauk dan sambal yang lezat.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="container-berita">
            <h1>BERITA KAMI</h1>
            <div class="berita-home" data-aos="fade-up">
                <div class="left">
                    <div class="card">
                        <div class="card-image">
                            @if ($beritaBesar && $beritaBesar->thumbnail)
                                <img src="{{ asset('storage/' . $beritaBesar->thumbnail) }}"
                                    alt="{{ $beritaBesar->judul }}">
                            @endif
                        </div>
                        <div class="card-content">
                            <h3>{{ $beritaBesar->judul ?? 'Belum ada berita utama' }}</h3>
                            <p class="berita-ringkas">
                                {{ $beritaBesar->isi ?? 'Berita dari admin akan tampil di sini.' }}
                            </p>
                            <div class="card-footer">
                                @if ($beritaBesar)
                                    <a href="{{ route('berita.detail', $beritaBesar->slug) }}">
                                        Baca selengkapnya
                                    </a>
                                @endif
                                <span class="dots" aria-hidden="true">•••</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="right">
                    @forelse ($beritaKecil as $item)
                        <div class="card">
                            <div class="card-image">
                                @if ($item->thumbnail)
                                    <img src="{{ asset('storage/' . $item->thumbnail) }}"
                                        alt="{{ $item->judul }}">
                                @endif
                            </div>
                            <div class="card-content">
                                <h3>{{ $item->judul }}</h3>
                                <p class="berita-ringkas">{{ $item->isi }}</p>
                                <div class="card-footer">
                                    <a href="{{ route('berita.detail', $item->slug) }}">
                                        Baca selengkapnya
                                    </a>
                                    <span class="dots">•••</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p>Belum ada berita lainnya.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="galeri-home">
            <h1>GALERY KAMI</h1>
            <div class="galery2" data-aos="fade-up">
                @forelse ($galeri as $item)
                    <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto galeri">
                @empty
                    <p>Belum ada foto galeri.</p>
                @endforelse
            </div>
            <a href="/galeri" data-aos="fade-up">
                <button class="btn-galeri">LIHAT LEBIH BANYAK</button>
            </a>
        </section>
    </div>
@endsection
