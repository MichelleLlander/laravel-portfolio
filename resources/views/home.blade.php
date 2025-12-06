@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- Hero Section -->
<section id="hero" class="hero text-center py-5" style="background: linear-gradient(135deg, #ff69b4, #ffc0cb); color:#fff;">
    <div class="container">
        <h1 class="display-1 fw-bold mb-3" style="text-shadow: 2px 2px 6px rgba(255,105,180,0.4);">
            <i class="fas fa-heart me-2"></i> Michelle Llander
        </h1>
        <p class="lead fs-2 mb-4">
            <i class="fas fa-palette me-2"></i> Web Designer • UI/UX Specialist • Portfolio Creator
        </p>
        <p class="mb-4 fs-5">
            🎓 BSIT student at <strong>New Era University</strong>, specializing in responsive web design, prototyping, and user-centered interfaces.
            Skilled in <strong>Laravel, Blade, Bootstrap, Tailwind, Figma</strong>, and advanced CSS.
            Experienced in building accessible, polished, and feminine-themed applications with a strong focus on usability and aesthetics.
        </p>
        <p class="mb-4 fs-5">
            💡 Passionate about crafting delightful user experiences, ensuring dark/light mode compatibility, and showcasing interactive prototypes.
            Dedicated to blending artistry with logic, refactoring code for maintainability, and documenting design systems for future growth.
        </p>
        <div class="d-flex justify-content-center flex-wrap gap-3 mt-4">
            <a href="{{ route('projects') }}" class="btn btn-primary btn-lg rounded-pill shadow-lg px-4">
                <i class="fas fa-laptop-code me-2"></i> View My Work
            </a>
            <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg rounded-pill shadow-lg px-4">
                <i class="fas fa-envelope me-2"></i> Hire Me
            </a>
        </div>
    </div>
</section>

<!-- Featured Project -->
<section id="featured-project" class="py-5 position-relative" style="background: linear-gradient(135deg, #ffe4e1, #ffc0cb);" data-theme-sensitive>
    <div class="container">
        <h2 class="text-center mb-5 fw-bold" style="color:#d63384;">
            <i class="fas fa-music me-2"></i> Featured Project
        </h2>
        <div class="row align-items-center gy-5">
            <!-- Project Image -->
            <div class="col-md-6 text-center">
                <div class="p-3 bg-white rounded-4 shadow-lg border border-light">
                    <img src="{{ asset('images/projects/music.png') }}"
                         class="img-fluid rounded-4 hover-shadow"
                         alt="Global Music UI Design">
                </div>
            </div>

            <!-- Project Details -->
            <div class="col-md-6">
                <h3 class="fw-bold mb-3" style="color:#ff69b4;">
                    Global Music UI – Responsive Interface Design
                </h3>
                <p class="mb-4" style="color:#6a1b4d;">
                    This music platform interface showcases Michelle’s ability to design clean, responsive layouts with intuitive navigation.
                    The UI features a dark-themed dashboard with vibrant green accents, organizing content into “Top 10 Songs,” “Top Artists,” and “Songs Around the World.”
                    It highlights trending tracks like <em>Golden</em>, <em>Soda Pop</em>, and <em>Last Christmas</em>, alongside artists such as YoungBoy Never Broke Again and Fuerza Regida.
                </p>
                <p class="mb-4" style="color:#6a1b4d;">
                    The design balances visual hierarchy with accessibility, ensuring users can explore genres, search music, and enjoy local playback seamlessly.
                    Michelle’s attention to typography, spacing, and iconography reflects her commitment to user-centered design and global appeal.
                </p>

                <!-- Call to Action Buttons -->
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('projects') }}" class="btn btn-primary rounded-pill shadow-lg px-4">
                        <i class="fas fa-folder-open me-2"></i> See All Projects
                    </a>
                    <a href="{{ route('contact') }}" class="btn btn-outline-secondary rounded-pill shadow-lg px-4">
                        <i class="fas fa-envelope me-2"></i> Collaborate With Me
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
