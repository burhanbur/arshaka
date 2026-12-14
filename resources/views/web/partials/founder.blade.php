{{-- ============================================================
     FOUNDER SECTION
     Props:
       - $sectionClass (string, default 'section')
       - $reverse (bool, default false) -> true puts photo on right on desktop
       - $showAboutLink (bool, default false)
============================================================ --}}
@php
    $sectionClass  = $sectionClass  ?? 'section';
    $reverse       = $reverse       ?? false;
    $showAboutLink = $showAboutLink ?? false;
@endphp

<section id="founder" class="{{ $sectionClass }}">
    <div class="container">
        <div class="row align-items-center justify-content-center g-5">

            {{-- Portrait Photo Column --}}
            <div class="col-md-8 col-lg-5 {{ $reverse ? 'order-lg-2' : '' }}"
                 data-aos="{{ $reverse ? 'fade-left' : 'fade-right' }}">
                <div class="founder-photo-wrap">
                    <div class="founder-photo-accent" aria-hidden="true"></div>
                    <div class="founder-photo-frame">
                        <img src="{{ asset('assets/images/founder.jpeg') }}"
                             alt="Arief Dwi Cahya – Founder PT Arshaka Logistik Indonesia"
                             loading="lazy">
                    </div>
                </div>
            </div>

            {{-- Editorial Profile Column --}}
            <div class="col-lg-7 {{ $reverse ? 'order-lg-1' : '' }}"
                 data-aos="{{ $reverse ? 'fade-right' : 'fade-left' }}">
                <span class="founder-badge">Founder</span>
                <h2 class="section-title mb-1">Arief Dwi Cahya</h2>
                <p class="founder-role">Founder &bull; PT Arshaka Logistik Indonesia</p>
                <span class="divider-accent" style="margin: 0 0 1.6rem;"></span>

                <blockquote class="founder-quote">
                    <i class="fas fa-quote-left founder-quote-icon" aria-hidden="true"></i>
                    <p>
                        &ldquo;Bagi kami, setiap pengiriman bukan sekadar memindahkan barang dari satu titik
                        ke titik lain &mdash; melainkan menjaga amanah, kelancaran operasional, dan
                        pertumbuhan bisnis para mitra di seluruh Indonesia.&rdquo;
                    </p>
                </blockquote>

                <p class="founder-bio">
                    Berawal dari komitmen menghadirkan layanan transportasi darat yang aman, tepat waktu,
                    dan transparan, <strong>Arief Dwi Cahya</strong> mendirikan
                    <strong>PT Arshaka Logistik Indonesia</strong> sebagai mitra logistik strategis yang
                    mengutamakan armada terawat, pengemudi bersertifikasi, serta sistem pelacakan digital
                    di setiap perjalanan.
                </p>

                <div class="founder-footer">
                    <div class="founder-signature">
                        <div class="founder-signature-name">Arief Dwi Cahya</div>
                        <div class="founder-signature-title">Founder, PT Arshaka Logistik Indonesia</div>
                    </div>

                    @if($showAboutLink)
                    <a href="{{ route('web.about') }}" class="btn-primary-custom">
                        Tentang Kami <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                    @endif
                </div>
            </div>

        </div>
    </div>
</section>
