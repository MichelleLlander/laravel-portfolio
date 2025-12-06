@extends('layouts.app')
@section('title', 'Projects')

@section('content')
<div class="container py-5">
    <h1 class="text-center mb-5 fw-bold" style="color:#ff69b4;">My Projects</h1>

    <div class="row g-4 justify-content-center">
        <!-- Project: Global Music UI -->
        <div class="col-md-6 col-lg-4">
            <div class="card project-card h-100 shadow-lg border-0" data-bs-toggle="modal" data-bs-target="#projectGlobalMusic">
                <img src="{{ asset('images/projects/music.png') }}" class="card-img-top" alt="Global Music UI">
                <div class="card-body">
                    <h5 class="card-title">Global Music UI</h5>
                    <p class="card-text">Responsive music platform interface showcasing top songs, artists, and global playlists.</p>
                    <span class="badge bg-warning">Figma</span>
                    <span class="badge bg-secondary">UI/UX</span>
                    <span class="badge bg-dark">Web Design</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Global Music UI -->
<div class="modal fade" id="projectGlobalMusic" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-pink text-white">
                <h5 class="modal-title">Global Music UI – Responsive Interface Design</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <img src="{{ asset('images/projects/music.png') }}" class="card-img-top mb-3" alt="Global Music UI">
                <p>
                    This project showcases Michelle’s ability to design clean, responsive layouts with intuitive navigation.
                    The UI features a dark-themed dashboard with vibrant accents, organizing content into “Top 10 Songs,” “Top Artists,” and “Songs Around the World.”
                    It highlights trending tracks and international artists, reflecting diversity and global reach.
                </p>
                <p>
                    The design balances visual hierarchy with accessibility, ensuring users can explore genres, search music, and enjoy local playback seamlessly.
                    Michelle’s attention to typography, spacing, and iconography reflects her commitment to user-centered design and global appeal.
                </p>
                <p><strong>Tech & Tools:</strong> Figma, Adobe XD, UI/UX Design, Responsive Web Design</p>
                <a href="#" class="btn btn-primary me-2">Live Demo</a>
                <a href="https://github.com/MichelleLlander" target="_blank" class="btn btn-secondary">GitHub</a>
            </div>
        </div>
    </div>
</div>

@endsection
