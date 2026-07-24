@extends('layouts.app')

@section('title', 'Universitas Terbuka Medan')

@section('content')
<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container navbar-inner align-items-center">
        <a class="navbar-brand d-flex align-items-center gap-3" href="{{ route('home') }}">
            <img src="{{ asset('logo_kampus.png') }}" alt="Logo" height="44" class="rounded-3 bg-white" onerror="this.style.display='none'">
            <div>
                <div class="fw-bold">Universitas Terbuka Medan</div>
                <small class="text-muted">Pusat Pembelajaran Jarak Jauh Sumatera Utara</small>
            </div>
        </a>
        <div class="d-flex align-items-center gap-2">
            @if(session('role') === 'admin')
                <span class="text-muted small">Halo, <strong>{{ session('username') }}</strong></span>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-admin-secondary btn-sm">Dashboard</a>
                <a href="{{ route('logout') }}" class="btn btn-admin-primary btn-sm">Logout</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-admin-primary btn-sm">
                    <i class="bi bi-shield-lock me-1"></i> Mode Admin
                </a>
            @endif
        </div>
    </div>
</nav>

<main>
    <section id="beranda" class="hero-banner text-white mb-5" style="background: linear-gradient(180deg, rgba(29, 78, 216, 0.9) 0%, rgba(15, 23, 42, 0.75) 100%), url('{{ asset('uploads/banner.jpg') }}') no-repeat center center; background-size: cover;">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <span class="badge bg-white text-primary mb-3 py-2 px-3 rounded-pill">Universitas Terbuka Medan</span>
                    <h1 class="display-5 fw-bold">Pusat Pembelajaran Jarak Jauh di Medan</h1>
                    <p class="lead text-white-75 mt-4">Universitas Terbuka Medan adalah pusat pembelajaran jarak jauh yang melayani mahasiswa dari seluruh Sumatera Utara dengan model pendidikan terbuka, fleksibel, dan berorientasi pada akses belajar tanpa batas.</p>
                    <div class="mt-4 d-flex flex-wrap gap-2">
                        <a href="https://medan.ut.ac.id/pendaftaran" target="_blank" rel="noopener" class="btn btn-admin-primary btn-lg">Kunjungi Situs</a>
                        <a href="https://www.google.com/search?q=universitas+terbuka&sca_esv=a45e3a50e3e1080f&sxsrf=APpeQnuHpGguLKiTNr6q_fRKebzRJxM21A%3A1784727714476&ei=oshgaqPNHI3CjuMP56DgiAg&ved=0ahUKEwijpsTrtOaVAxUNoWMGHWcQGIEQ4dUDCBA&uact=5&oq=universitas+terbuka&gs_lp=Egxnd3Mtd2l6LXNlcnAiE3VuaXZlcnNpdGFzIHRlcmJ1a2EyBBAjGCcyCxAuGK8BGMcBGIAEMgUQABiABDIOEC4YgAQYsQMYxwEYrwEyBRAAGIAEMgUQABiABDIFEAAYgAQyBRAAGIAEMg4QABiABBiKBRixAxiDATIFEAAYgARImxxQrAZYzRpwAXgAkAEAmAGoAqABjA6qAQU2LjkuMbgBA8gBAPgBAZgCEKACxg7CAgoQABhHGNYEGLADwgINEAAYgAQYigUYQxiwA8ICDhAAGOQCGNYEGLAD2AEBwgIXEC4Y3AYYuAYY2gYY2AIYyAMYsAPYAQHCAhMQLhiABBiKBRhDGLEDGMcBGK8BwgIFEC4YgATCAiIQLhiABBiKBRhDGLEDGMcBGK8BGJcFGNwEGN4EGOAE2AEBwgIIEC4YsQMYgATCAggQLhiABBixA8ICCxAuGIAEGMcBGK8BwgIQEC4YgAQYigUYQxjHARivAcICFBAuGIAEGIoFGLEDGIMBGMcBGK8BwgILEAAYgAQYsQMYgwHCAh8QLhiABBiKBRhDGMcBGK8BGJcFGNwEGN4EGOAE2AEBwgIIEAAYgAQYsQPCAgsQABiABBiKBRiSA5gDAIgGAZAGE7oGBggBEAEYCZIHBDMuMTOgB_OKArIHBDIuMTO4B_gNwgcIMy0xMS40LjHIB5kCgAgB&sclient=gws-wiz-serp#" target="_blank" rel="noopener" class="btn btn-admin-secondary btn-lg">Lihat Ulasan</a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="p-4 bg-white bg-opacity-10 border border-white border-opacity-10 rounded-4 shadow-sm">
                        <div class="mb-4">
                            <h3 class="fw-bold">Rating & Ulasan</h3>
                            <p class="mb-0 text-white-75">4,6 · 553 ulasan Google</p>
                        </div>
                        <div class="mb-3">
                            <h6 class="text-white-75 mb-2">Alamat</h6>
                            <p class="mb-0">Jl. Bromo No.29, Binjai, Kec. Medan Denai, Kota Medan, Sumatera Utara 20228</p>
                        </div>
                        <div class="mb-3">
                            <h6 class="text-white-75 mb-2">Telepon</h6>
                            <p class="mb-0"><a href="https://www.google.com/search?sca_esv=a45e3a50e3e1080f&sxsrf=APpeQnsyZl-SjlTnh-jFiUXMzVljHXIKLQ:1784729832581&q=universitas+terbuka+medan+telepon&ludocid=10768021344609953461&sa=X&ved=2ahUKEwi0nsPdvOaVAxUHjOEIHWxFFvAQ6BN6BAgsEAI" target="_blank" rel="noopener" class="text-white-75">(061) 7326261</a></p>
                        </div>
                        <div class="mb-3">
                            <h6 class="text-white-75 mb-2">Jam Operasional</h6>
                            <p class="mb-0">Tutup · Buka Kam pukul 08.00</p>
                        </div>
                        <div>
                            <h6 class="text-white-75 mb-2">Provinsi</h6>
                            <p class="mb-0">Sumatera Utara</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="info-kampus" class="py-5 bg-white">
        <div class="container">
            <div class="row align-items-center gy-4">
                <div class="col-lg-6">
                    <h2>Universitas Terbuka Medan</h2>
                    <p class="lead text-muted">Universitas Terbuka Medan adalah cabang UT yang melayani mahasiswa jarak jauh di Sumatera Utara. UT menyediakan akses pendidikan tinggi tanpa hambatan jarak, dengan dukungan pembelajaran daring dan layanan administrasi kampus yang lengkap.</p>
                    <p class="text-muted">Sebagai bagian dari Universitas Terbuka nasional, UT Medan mendukung berbagai program sarjana dan diploma dengan sistem pembelajaran terbuka, fleksibel, dan berorientasi pada peningkatan kualitas sumber daya manusia.</p>
                    <div class="mt-4">
                        <a href="https://medan.ut.ac.id/pendaftaran" class="btn btn-admin-primary me-2" target="_blank" rel="noopener">Pendaftaran Mahasiswa Baru</a>
                        <a href="https://www.google.com/search?sca_esv=a45e3a50e3e1080f&sxsrf=APpeQnsyZl-SjlTnh-jFiUXMzVljHXIKLQ:1784729832581&q=Universitas+Terbuka+Medan+Ulasan&sa=X&ved=2ahUKEwi0nsPdvOaVAxUHjOEIHWxFFvAQ0bkNegQINhAH" class="btn btn-admin-secondary" target="_blank" rel="noopener">Baca Ulasan</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <div class="card rounded-4 shadow-sm h-100 p-4">
                                <h5 class="mb-3">Alamat</h5>
                                <p class="mb-0">Jl. Bromo No.29, Binjai, Kec. Medan Denai, Kota Medan, Sumatera Utara 20228</p>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="card rounded-4 shadow-sm h-100 p-4">
                                <h5 class="mb-3">Telepon</h5>
                                <p class="mb-0">(061) 7326261</p>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="card rounded-4 shadow-sm h-100 p-4">
                                <h5 class="mb-3">Jam Operasional</h5>
                                <p class="mb-0">Tutup · Buka Kam pukul 08.00</p>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="card rounded-4 shadow-sm h-100 p-4">
                                <h5 class="mb-3">Website Resmi</h5>
                                <p class="mb-0"><a href="https://medan.ut.ac.id/pendaftaran" target="_blank" rel="noopener">medan.ut.ac.id/pendaftaran</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="layanan" class="pb-5">
        <div class="container">
            <div class="section-headline d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                <div>
                    <h2>Program dan Layanan UT Medan</h2>
                    <p class="text-muted">Mendukung pembelajaran online, pendaftaran, dan akses informasi kampus setiap saat.</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-xl-4">
                    <div class="card card-kegiatan h-100 shadow-sm">
                        <img src="https://lh3.googleusercontent.com/glsgmb/AMnFcuoB303zgR3Usm83Nah1OtbaRjrqe7fHTXgFkYQo7drP7IRgcIbAmgk41O_whGctLn8ilyOtw-aaAlwaY4obSdYYIg=w178-h120-p-k-no" class="card-img-top" alt="Brosur Pendaftaran" onerror="this.src='https://via.placeholder.com/600x400?text=No+Image';">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Brosur Pendaftaran</h5>
                            <p class="card-text text-muted">Informasi lengkap tentang prosedur dan jadwal pendaftaran mahasiswa baru UT Medan.</p>
                            <button type="button" class="btn btn-admin-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#previewModal1">Preview</button>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="previewModal1" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-xl">
                        <div class="modal-content border-0 overflow-hidden">
                            <div class="modal-header border-0 bg-light px-4 pt-4 pb-2">
                                <h5 class="modal-title fw-bold">Brosur Pendaftaran</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>
                            <div class="modal-body p-4 pt-2">
                                <div class="rounded-4 overflow-hidden border shadow-sm mb-3">
                                    <img src="https://lh3.googleusercontent.com/glsgmb/AMnFcuoB303zgR3Usm83Nah1OtbaRjrqe7fHTXgFkYQo7drP7IRgcIbAmgk41O_whGctLn8ilyOtw-aaAlwaY4obSdYYIg=w178-h120-p-k-no" class="img-fluid w-100" style="max-height: 520px; object-fit: cover;" alt="Brosur Pendaftaran" onerror="this.src='https://via.placeholder.com/900x520?text=No+Image';">
                                </div>
                                <p class="mb-0 text-muted">Informasi lengkap tentang prosedur dan jadwal pendaftaran mahasiswa baru UT Medan.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4">
                    <div class="card card-kegiatan h-100 shadow-sm">
                        <img src="https://lh3.googleusercontent.com/glsgmb/AMnFcuqTVtqgLHZzIWDn9ihugk3Nu08CcWml6Sbyddh_w8fHa2iyiut6OvX0v8_rHMmVRd2zEGxplatxn8Bv7WQommolEQ=w178-h120-p-k-no" class="card-img-top" alt="Program Studi UT Medan" onerror="this.src='https://via.placeholder.com/600x400?text=No+Image';">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Program Studi di UT Medan</h5>
                            <p class="card-text text-muted">Pilihan program studi sarjana dan diploma yang mendukung karir dan pengembangan kompetensi profesional.</p>
                            <button type="button" class="btn btn-admin-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#previewModal2">Preview</button>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="previewModal2" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-xl">
                        <div class="modal-content border-0 overflow-hidden">
                            <div class="modal-header border-0 bg-light px-4 pt-4 pb-2">
                                <h5 class="modal-title fw-bold">Program Studi di UT Medan</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>
                            <div class="modal-body p-4 pt-2">
                                <div class="rounded-4 overflow-hidden border shadow-sm mb-3">
                                    <img src="https://lh3.googleusercontent.com/glsgmb/AMnFcuqTVtqgLHZzIWDn9ihugk3Nu08CcWml6Sbyddh_w8fHa2iyiut6OvX0v8_rHMmVRd2zEGxplatxn8Bv7WQommolEQ=w178-h120-p-k-no" class="img-fluid w-100" style="max-height: 520px; object-fit: cover;" alt="Program Studi UT Medan" onerror="this.src='https://via.placeholder.com/900x520?text=No+Image';">
                                </div>
                                <p class="mb-0 text-muted">Pilihan program studi sarjana dan diploma yang mendukung karir dan pengembangan kompetensi profesional.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4">
                    <div class="card card-kegiatan h-100 shadow-sm">
                        <img src="https://lh3.googleusercontent.com/glsgmb/AMnFcur3V4rvuv-e1RDMd1-fz-_Ml7xLSIbpjxKCt1JT2k9277J3cCNWdKamG89Em183LpSPP5GEmQolzx-ySzxrbLH4dA=w178-h120-p-k-no" class="card-img-top" alt="Kuliah Online" onerror="this.src='https://via.placeholder.com/600x400?text=No+Image';">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Kuliah Online</h5>
                            <p class="card-text text-muted">Pembelajaran jarak jauh dengan materi digital yang dapat diakses kapan saja dari mana saja.</p>
                            <button type="button" class="btn btn-admin-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#previewModal3">Preview</button>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="previewModal3" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-xl">
                        <div class="modal-content border-0 overflow-hidden">
                            <div class="modal-header border-0 bg-light px-4 pt-4 pb-2">
                                <h5 class="modal-title fw-bold">Kuliah Online</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>
                            <div class="modal-body p-4 pt-2">
                                <div class="rounded-4 overflow-hidden border shadow-sm mb-3">
                                    <img src="https://lh3.googleusercontent.com/glsgmb/AMnFcur3V4rvuv-e1RDMd1-fz-_Ml7xLSIbpjxKCt1JT2k9277J3cCNWdKamG89Em183LpSPP5GEmQolzx-ySzxrbLH4dA=w178-h120-p-k-no" class="img-fluid w-100" style="max-height: 520px; object-fit: cover;" alt="Kuliah Online" onerror="this.src='https://via.placeholder.com/900x520?text=No+Image';">
                                </div>
                                <p class="mb-0 text-muted">Pembelajaran jarak jauh dengan materi digital yang dapat diakses kapan saja dari mana saja.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4">
                    <div class="card card-kegiatan h-100 shadow-sm">
                        <img src="https://lh3.googleusercontent.com/glsgmb/AMnFcuoytXI2mL5PQsxJ2EqtSaQUBaWCBfkLgLPl-QB1hdDRK0y1U-_UezSYOyO7nZe_mJlXHv7EbmXFnRpBDIXWWRO6HQ=w178-h120-p-k-no" class="card-img-top" alt="Brosur UT Medan" onerror="this.src='https://via.placeholder.com/600x400?text=No+Image';">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Brosur UT Medan</h5>
                            <p class="card-text text-muted">Materi pengenalan kampus dan informasi layanan mahasiswa untuk calon pendaftar.</p>
                            <button type="button" class="btn btn-admin-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#previewModal4">Preview</button>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="previewModal4" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-xl">
                        <div class="modal-content border-0 overflow-hidden">
                            <div class="modal-header border-0 bg-light px-4 pt-4 pb-2">
                                <h5 class="modal-title fw-bold">Brosur UT Medan</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>
                            <div class="modal-body p-4 pt-2">
                                <div class="rounded-4 overflow-hidden border shadow-sm mb-3">
                                    <img src="https://lh3.googleusercontent.com/glsgmb/AMnFcuoytXI2mL5PQsxJ2EqtSaQUBaWCBfkLgLPl-QB1hdDRK0y1U-_UezSYOyO7nZe_mJlXHv7EbmXFnRpBDIXWWRO6HQ=w178-h120-p-k-no" class="img-fluid w-100" style="max-height: 520px; object-fit: cover;" alt="Brosur UT Medan" onerror="this.src='https://via.placeholder.com/900x520?text=No+Image';">
                                </div>
                                <p class="mb-0 text-muted">Materi pengenalan kampus dan informasi layanan mahasiswa untuk calon pendaftar.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4">
                    <div class="card card-kegiatan h-100 shadow-sm">
                        <img src="https://lh3.googleusercontent.com/glsgmb/AMnFcurbN5RYkwNWpgLAxJMURtfLpPE-fKGZDleXm2AmiZV0oCm23iW75RAWmRqAioYQf-qixtmZiILaYcZZ8u03df7atg=w178-h120-p-k-no" class="card-img-top" alt="Kuliah Negeri" onerror="this.src='https://via.placeholder.com/600x400?text=No+Image';">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Kuliah Negeri</h5>
                            <p class="card-text text-muted">UT Medan menawarkan kesempatan belajar setara perguruan tinggi negeri secara terbuka dan inklusif.</p>
                            <button type="button" class="btn btn-admin-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#previewModal5">Preview</button>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="previewModal5" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-xl">
                        <div class="modal-content border-0 overflow-hidden">
                            <div class="modal-header border-0 bg-light px-4 pt-4 pb-2">
                                <h5 class="modal-title fw-bold">Kuliah Negeri</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>
                            <div class="modal-body p-4 pt-2">
                                <div class="rounded-4 overflow-hidden border shadow-sm mb-3">
                                    <img src="https://lh3.googleusercontent.com/glsgmb/AMnFcurbN5RYkwNWpgLAxJMURtfLpPE-fKGZDleXm2AmiZV0oCm23iW75RAWmRqAioYQf-qixtmZiILaYcZZ8u03df7atg=w178-h120-p-k-no" class="img-fluid w-100" style="max-height: 520px; object-fit: cover;" alt="Kuliah Negeri" onerror="this.src='https://via.placeholder.com/900x520?text=No+Image';">
                                </div>
                                <p class="mb-0 text-muted">UT Medan menawarkan kesempatan belajar setara perguruan tinggi negeri secara terbuka dan inklusif.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-4">
                    <div class="card card-kegiatan h-100 shadow-sm">
                        <img src="https://lh3.googleusercontent.com/glsgmb/AMnFcuoj6vxLzpDfBnf9DHHZKTe_bklXxaTwzM5zvWwShtjdc1NqECbxfIFvNpN1jW_Bxr7DyGUZ8eHPIgiwh8jwSoDaNw=w178-h120-p-k-no" class="card-img-top" alt="Pendaftaran Mahasiswa Baru" onerror="this.src='https://via.placeholder.com/600x400?text=No+Image';">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Pendaftaran Mahasiswa Baru</h5>
                            <p class="card-text text-muted">Informasi pendaftaran semester pendek dan reguler untuk tahun akademik terbaru.</p>
                            <button type="button" class="btn btn-admin-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#previewModal6">Preview</button>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="previewModal6" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-xl">
                        <div class="modal-content border-0 overflow-hidden">
                            <div class="modal-header border-0 bg-light px-4 pt-4 pb-2">
                                <h5 class="modal-title fw-bold">Pendaftaran Mahasiswa Baru</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>
                            <div class="modal-body p-4 pt-2">
                                <div class="rounded-4 overflow-hidden border shadow-sm mb-3">
                                    <img src="https://lh3.googleusercontent.com/glsgmb/AMnFcuoj6vxLzpDfBnf9DHHZKTe_bklXxaTwzM5zvWwShtjdc1NqECbxfIFvNpN1jW_Bxr7DyGUZ8eHPIgiwh8jwSoDaNw=w178-h120-p-k-no" class="img-fluid w-100" style="max-height: 520px; object-fit: cover;" alt="Pendaftaran Mahasiswa Baru" onerror="this.src='https://via.placeholder.com/900x520?text=No+Image';">
                                </div>
                                <p class="mb-0 text-muted">Informasi pendaftaran semester pendek dan reguler untuk tahun akademik terbaru.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="testimoni" class="py-5 bg-light">
        <div class="container">
            <div class="section-headline d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                <div>
                    <h2>Ulasan Google</h2>
                    <p class="text-muted">Temukan pendapat mahasiswa dan alumni tentang layanan pembelajaran UT Medan.</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card rounded-4 shadow-sm p-4 h-100">
                        <div class="mb-3">
                            <span class="badge bg-success">4.6</span>
                            <span class="ms-2 text-muted">553 ulasan</span>
                        </div>
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width:48px;height:48px;font-weight:700;">KR</div>
                            <div>
                                <div class="fw-semibold">Kia Ramadhani</div>
                                <small class="text-muted">Mahasiswa</small>
                            </div>
                        </div>
                        <p class="mb-3">"Bagus bangett, banyak kegiatan edukasi, dan fasilitas nya baguss."</p>
                        <p class="mb-0 small text-muted">– Kia Ramadhani</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card rounded-4 shadow-sm p-4 h-100">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center" style="width:48px;height:48px;font-weight:700;">YC</div>
                            <div>
                                <div class="fw-semibold">Yohana C Saragih</div>
                                <small class="text-muted">Alumni</small>
                            </div>
                        </div>
                        <p class="mb-3">"Dulu sy aktif di grup paduan suara UT utk mengisi acara wisuda.."</p>
                        <p class="mb-0 small text-muted">– Yohana C Saragih</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card rounded-4 shadow-sm p-4 h-100">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="rounded-circle bg-info text-dark d-flex align-items-center justify-content-center" style="width:48px;height:48px;font-weight:700;">IR</div>
                            <div>
                                <div class="fw-semibold">Indra Rahmat</div>
                                <small class="text-muted">Calon Mahasiswa</small>
                            </div>
                        </div>
                        <p class="mb-3">"Selamat siang bapak ibu Apa bisa masuk kuliah tetapi tidk memiliki ijazah SMA."</p>
                        <p class="mb-0 small text-muted">– Indra Rahmat</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<footer id="kontak" class="footer-portal bg-dark text-light py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h5 class="fw-bold">Hubungi UT Medan</h5>
                <p class="mb-2">Jl. Bromo No.29, Binjai, Kec. Medan Denai, Kota Medan, Sumatera Utara 20228</p>
                <p class="mb-0 text-muted">Telepon: (061) 7326261 | Situs: <a href="https://medan.ut.ac.id/pendaftaran" class="text-white">medan.ut.ac.id/pendaftaran</a></p>
            </div>
            <div class="col-md-4 text-md-end mt-4 mt-md-0">
                <a href="#" class="d-inline-block me-3 text-light"><i class="bi bi-twitter fs-4"></i></a>
                <a href="#" class="d-inline-block me-3 text-light"><i class="bi bi-facebook fs-4"></i></a>
                <a href="#" class="d-inline-block text-light"><i class="bi bi-instagram fs-4"></i></a>
            </div>
        </div>
    </div>
</footer>
@endsection
