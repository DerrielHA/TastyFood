<footer>

  <div class="footer-container">



    <div class="footer-about">

      <h1>{{ $websiteSetting->judul_footer ?? 'Tasty Food' }}</h1>
      <p>{{ $websiteSetting->deskripsi_footer ?? 'Tasty Food menghadirkan beragam informasi kuliner dan hidangan pilihan.' }}</p>
      <a href="https://web.facebook.com/cyberlabsofficial"><img src="{{ asset('assets/001-facebook.png') }}" alt="Facebook"></a>

      <a href="https://x.com/cyber_labs"><img src="{{ asset('assets/002-twitter.png') }}" alt="Twitter"></a>

    </div>



    <div class="footer-link">

      <h1>Useful Links</h1>
      <ul>
        @foreach ($navbarItems as $menu)
        <li><a href="{{ url($menu->url) }}">{{ $menu->nama }}</a></li>
        @endforeach
      </ul>

    </div>



    <div class="footer-privacy">

      <h1>Privacy</h1>
      <ul>

        <li><a href="#">Acceptable Use Policy</a></li>
        <li><a href="#">Terms of Service</a></li>
        <li><a href="#">Privacy Policy</a></li>


      </ul>

    </div>



    <div class="footer-contact">

      <h1>Contact Info</h1>

      <ul>

        <li>

          <img src="{{ asset('assets/ic_markunread_24px@2x.png') }}" alt="Email">

          derrielhaekalaryanto@gmail.com

        </li>

        <li>

          <img src="{{ asset('assets/ic_call_24px@2x.png') }}" alt="Telepon">

          +62 812 2927 4602

        </li>

        <li>

          <img src="{{ asset('assets/ic_place_24px@2x.png') }}" alt="Lokasi">

          Kota Bandung, Jawa Barat

        </li>

      </ul>

    </div>

  </div>

  <p style="text-align: center; "><a href="/admin/login" style="color: #007bff; text-decoration: underline;">Akses Halaman Utama Admin</a></p>



  <p>{{ $websiteSetting->copyright ?? 'Copyright © 2026 Tasty Food. All rights reserved.' }}</p>
</footer>