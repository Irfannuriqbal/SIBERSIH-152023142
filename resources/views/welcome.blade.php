@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <section style="background: linear-gradient(135deg, #10B981 0%, #059669 100%); color: white; padding: 100px 0 80px;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <h1 style="font-size: 56px; font-weight: 800; margin-bottom: 20px; line-height: 1.15; color: white;">
                        Ciptakan Kota Bersih
                        <br>
                        Bersama Kami
                    </h1>
                    <p style="font-size: 18px; margin-bottom: 32px; opacity: 0.95; line-height: 1.7; color: rgba(255,255,255,0.95);">
                        Platform pelaporan sampah liar yang aman dan efektif. Bersama-sama kita
                        ciptakan lingkungan yang lebih sehat untuk generasi mendatang.
                    </p>

                    <div class="d-flex gap-3 flex-wrap">
                        @auth
                            <a href="{{ route('reports.create') }}" class="btn btn-light btn-lg" style="font-weight: 600; padding: 12px 28px;">
                                <i class="bi bi-plus-circle"></i> Buat Laporan
                            </a>
                            <a href="{{ route('reports.index') }}" class="btn btn-outline-light btn-lg" style="font-weight: 600; padding: 12px 28px;">
                                <i class="bi bi-file-earmark-text"></i> Laporan Saya
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-light btn-lg" style="font-weight: 600; padding: 12px 28px;">
                                <i class="bi bi-box-arrow-in-right"></i> Masuk
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg" style="font-weight: 600; padding: 12px 28px;">
                                <i class="bi bi-person-plus"></i> Daftar Gratis
                            </a>
                        @endauth
                    </div>

                    <div style="margin-top: 48px; display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 20px;">
                        <div>
                            <p style="font-weight: 700; font-size: 28px; margin-bottom: 6px;">{{ \App\Models\Report::count() ?: 0 }}</p>
                            <p style="opacity: 0.9; font-size: 14px; margin: 0;">Laporan Diterima</p>
                        </div>
                        <div>
                            <p style="font-weight: 700; font-size: 28px; margin-bottom: 6px;">{{ \App\Models\Report::byStatus('selesai')->count() ?: 0 }}</p>
                            <p style="opacity: 0.9; font-size: 14px; margin: 0;">Selesai Ditangani</p>
                        </div>
                        <div>
                            <p style="font-weight: 700; font-size: 28px; margin-bottom: 6px;">{{ \App\Models\User::where('role', 'user')->count() ?: 0 }}</p>
                            <p style="opacity: 0.9; font-size: 14px; margin: 0;">Pengguna Aktif</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 text-center">
                    <svg style="width: 100%; max-width: 420px; height: auto;" viewBox="0 0 400 400" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="200" cy="200" r="170" fill="none" stroke="rgba(255,255,255,0.15)" stroke-width="2"/>
                        <circle cx="200" cy="200" r="140" fill="none" stroke="rgba(255,255,255,0.2)" stroke-width="1.6"/>
                        <circle cx="200" cy="200" r="110" fill="none" stroke="rgba(255,255,255,0.22)" stroke-width="1.2"/>
                        <circle cx="200" cy="200" r="85" fill="rgba(255,255,255,0.12)" stroke="rgba(255,255,255,0.25)" stroke-width="2"/>

                        <g transform="translate(200, 165)">
                            <path d="M-30,0 L-22,-18 L22,-18 L30,0 L25,42 Q25,52 15,52 L-15,52 Q-25,52 -25,42 Z" fill="white" opacity="0.85"/>
                            <rect x="-6" y="-24" width="4" height="8" fill="white" opacity="0.8"/>
                            <rect x="2" y="-24" width="4" height="8" fill="white" opacity="0.8"/>
                        </g>

                        <circle cx="150" cy="285" r="6" fill="rgba(255,255,255,0.35)"/>
                        <circle cx="200" cy="305" r="5" fill="rgba(255,255,255,0.3)"/>
                        <circle cx="250" cy="280" r="6" fill="rgba(255,255,255,0.35)"/>
                    </svg>
                </div>
            </div>
        </div>
    </section>

    <section style="padding: 80px 0; background-color: #FFFFFF;">
        <div class="container">
            <div style="text-align: center; margin-bottom: 56px;">
                <h2 style="font-size: 40px; font-weight: 800; margin-bottom: 14px; color: #1F2937;">Fitur Unggulan</h2>
                <p style="font-size: 16px; color: #6B7280; max-width: 520px; margin: 0 auto;">
                    Solusi lengkap untuk pelaporan dan monitoring kebersihan lingkungan secara modern.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100" style="border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08);">
                        <div class="card-body p-5 text-center">
                            <div style="font-size: 52px; color: #10B981; margin-bottom: 18px;"><i class="bi bi-flag"></i></div>
                            <h4 style="font-weight: 700; font-size: 18px; margin-bottom: 10px; color: #1F2937;">Pelaporan Mudah</h4>
                            <p style="color: #6B7280; font-size: 14px; line-height: 1.6; margin: 0;">Kirim laporan lengkap dengan foto, lokasi, dan detail kejadian.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card h-100" style="border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08);">
                        <div class="card-body p-5 text-center">
                            <div style="font-size: 52px; color: #10B981; margin-bottom: 18px;"><i class="bi bi-diagram-3"></i></div>
                            <h4 style="font-weight: 700; font-size: 18px; margin-bottom: 10px; color: #1F2937;">Pelacakan Real-time</h4>
                            <p style="color: #6B7280; font-size: 14px; line-height: 1.6; margin: 0;">Pantau progres dari status masuk hingga selesai ditangani.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card h-100" style="border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08);">
                        <div class="card-body p-5 text-center">
                            <div style="font-size: 52px; color: #10B981; margin-bottom: 18px;"><i class="bi bi-calendar-event"></i></div>
                            <h4 style="font-weight: 700; font-size: 18px; margin-bottom: 10px; color: #1F2937;">Jadwal Pengangkutan</h4>
                            <p style="color: #6B7280; font-size: 14px; line-height: 1.6; margin: 0;">Akses jadwal pengangkutan sampah langsung dari aplikasi.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section style="padding: 80px 0; background-color: #F3F4F6;">
        <div class="container">
            <div style="text-align: center; margin-bottom: 56px;">
                <h2 style="font-size: 40px; font-weight: 800; margin-bottom: 14px; color: #1F2937;">Dampak SIBERSIH</h2>
                <p style="font-size: 16px; color: #6B7280; max-width: 520px; margin: 0 auto;">Perubahan nyata dari kolaborasi warga dan petugas kebersihan.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100" style="border: none; border-left: 4px solid #10B981; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
                        <div class="card-body p-4">
                            <p style="color: #6B7280; font-size: 12px; text-transform: uppercase; letter-spacing: .5px; margin-bottom: 8px; font-weight: 600;">Total Laporan</p>
                            <h3 style="font-size: 34px; font-weight: 800; color: #10B981; margin: 0;">{{ \App\Models\Report::count() ?: 0 }}</h3>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card h-100" style="border: none; border-left: 4px solid #0EA5E9; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
                        <div class="card-body p-4">
                            <p style="color: #6B7280; font-size: 12px; text-transform: uppercase; letter-spacing: .5px; margin-bottom: 8px; font-weight: 600;">Laporan Selesai</p>
                            <h3 style="font-size: 34px; font-weight: 800; color: #0EA5E9; margin: 0;">{{ \App\Models\Report::byStatus('selesai')->count() ?: 0 }}</h3>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card h-100" style="border: none; border-left: 4px solid #8B5CF6; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
                        <div class="card-body p-4">
                            <p style="color: #6B7280; font-size: 12px; text-transform: uppercase; letter-spacing: .5px; margin-bottom: 8px; font-weight: 600;">Pengguna Aktif</p>
                            <h3 style="font-size: 34px; font-weight: 800; color: #8B5CF6; margin: 0;">{{ \App\Models\User::where('role', 'user')->count() ?: 0 }}</h3>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card h-100" style="border: none; border-left: 4px solid #F59E0B; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
                        <div class="card-body p-4">
                            <p style="color: #6B7280; font-size: 12px; text-transform: uppercase; letter-spacing: .5px; margin-bottom: 8px; font-weight: 600;">Jadwal Terjadwal</p>
                            <h3 style="font-size: 34px; font-weight: 800; color: #F59E0B; margin: 0;">{{ \App\Models\Schedule::count() ?: 0 }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section style="background: linear-gradient(135deg, #10B981 0%, #059669 100%); color: white; padding: 90px 0;">
        <div class="container text-center">
            <h2 style="font-size: 44px; font-weight: 800; margin-bottom: 18px; color: white;">Bergabunglah Sekarang</h2>
            <p style="font-size: 18px; margin-bottom: 36px; opacity: 0.95; max-width: 640px; margin-left: auto; margin-right: auto; line-height: 1.7;">
                Jadilah bagian dari gerakan bersama untuk menciptakan lingkungan yang lebih bersih, sehat, dan nyaman.
            </p>
            <div class="d-flex gap-3 justify-content-center flex-wrap">
                @auth
                    <a href="{{ route('reports.create') }}" class="btn btn-light btn-lg" style="font-weight: 600; padding: 12px 32px; border-radius: 8px;">
                        <i class="bi bi-plus-circle"></i> Buat Laporan
                    </a>
                    <a href="{{ route('reports.index') }}" class="btn btn-outline-light btn-lg" style="font-weight: 600; padding: 12px 32px; border-radius: 8px;">
                        <i class="bi bi-file-earmark-text"></i> Kelola Laporan
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-light btn-lg" style="font-weight: 600; padding: 12px 32px; border-radius: 8px;">
                        <i class="bi bi-box-arrow-in-right"></i> Masuk Sekarang
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg" style="font-weight: 600; padding: 12px 32px; border-radius: 8px;">
                        <i class="bi bi-person-plus"></i> Buat Akun Gratis
                    </a>
                @endauth
            </div>
        </div>
    </section>
@endsection
