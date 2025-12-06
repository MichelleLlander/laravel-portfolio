@extends('layouts.app')
@section('title', 'Skills')

@section('content')
<div class="container py-5">
    <h1 class="text-center mb-5 fw-bold" style="color:#ff69b4;">
        <i class="fas fa-lightbulb me-2"></i> Technical & Design Skills
    </h1>

    <!-- Skills Grid -->
    <div class="row">
        <!-- Frontend / Web Design -->
        <div class="col-lg-4 mb-5">
            <h3 class="text-center mb-4" style="color:#d63384;">
                <i class="fas fa-paint-brush me-2"></i> Web Design & Frontend
            </h3>
            <div class="px-4">
                @foreach([
                    ['HTML5 / Semantic Markup', 95, 'bg-danger'],
                    ['CSS3 / Bootstrap / Tailwind', 92, 'bg-info'],
                    ['Responsive Web Design', 90, 'bg-warning'],
                    ['JavaScript / Vue.js', 85, 'bg-secondary'],
                    ['Accessibility & Dark Mode', 88, 'bg-pink']
                ] as [$skill, $percent, $color])
                <div class="mb-4">
                    <div class="d-flex justify-content-between fw-semibold"><span>{{ $skill }}</span><span>{{ $percent }}%</span></div>
                    <div class="progress rounded-pill" style="height: 14px;">
                        <div class="progress-bar {{ $color }}" style="width:{{ $percent }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Backend -->
        <div class="col-lg-4 mb-5">
            <h3 class="text-center mb-4" style="color:#28a745;">
                <i class="fas fa-server me-2"></i> Backend
            </h3>
            <div class="px-4">
                @foreach([
                    ['Laravel / PHP', 92, 'bg-success'],
                    ['MySQL / PostgreSQL / SQLite', 88, 'bg-primary'],
                    ['Node.js / Express.js', 78, 'bg-dark'],
                    ['Python (Backend Scripts)', 80, 'bg-info']
                ] as [$skill, $percent, $color])
                <div class="mb-4">
                    <div class="d-flex justify-content-between fw-semibold"><span>{{ $skill }}</span><span>{{ $percent }}%</span></div>
                    <div class="progress rounded-pill" style="height: 14px;">
                        <div class="progress-bar {{ $color }}" style="width:{{ $percent }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Tools & Design -->
        <div class="col-lg-4 mb-5">
            <h3 class="text-center mb-4" style="color:#6a1b4d;">
                <i class="fas fa-pencil-ruler me-2"></i> Design Tools & Others
            </h3>
            <div class="px-4">
                @foreach([
                    ['Figma / Adobe XD', 95, 'bg-warning'],
                    ['UI/UX Prototyping', 90, 'bg-pink'],
                    ['Git / GitHub', 92, 'bg-secondary'],
                    ['VS Code / PyCharm', 85, 'bg-info'],
                    ['Docker / Composer / Postman', 80, 'bg-primary']
                ] as [$skill, $percent, $color])
                <div class="mb-4">
                    <div class="d-flex justify-content-between fw-semibold"><span>{{ $skill }}</span><span>{{ $percent }}%</span></div>
                    <div class="progress rounded-pill" style="height: 14px;">
                        <div class="progress-bar {{ $color }}" style="width:{{ $percent }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Certificates -->
    <div class="mt-5">
        <h2 class="text-center mb-4 fw-bold" style="color:#ff69b4;">
            <i class="fas fa-certificate me-2"></i> Certificates
        </h2>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <ul class="list-group shadow-sm">
                    @foreach([
                        ['Cognitive Class Certificate – Data Analysis & Visualization', 'https://courses.cognitiveclass.ai/certificates/31e5bb7c62044b1aa86b984ae1ec501d#', 'fas fa-chart-line text-warning'],
                        ['Oracle Cloud Infrastructure 2024 Certified Security Associate', 'https://catalog-education.oracle.com/ords/certview/sharebadge?id=7DFDF3188B8EE057ABACCE8F33E94C879799F9B6203E944EB82B363236D38025', 'fas fa-shield-alt text-danger'],
                        ['Oracle Cloud Infrastructure 2024 Certified Networking Associate', 'https://catalog-education.oracle.com/ords/certview/sharebadge?id=7DFDF3188B8EE057ABACCE8F33E94C87C890A8DC4690A1BA1B226569AD1741BB', 'fas fa-network-wired text-info'],
                        ['Oracle Cloud Infrastructure 2024 Certified Observability & Management Associate', 'https://catalog-education.oracle.com/ords/certview/sharebadge?id=C0A982455ADEA233EAA278CB496E3B2268F0C48EA08B5B1C88A9741DFE340FCA', 'fas fa-tasks text-success']
                    ] as [$title, $link, $icon])
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="{{ $icon }} me-2"></i>{{ $title }}</span>
                        <a href="{{ $link }}" target="_blank" class="badge bg-pink text-decoration-none">View</a>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <!-- Skills Summary Cards -->
    <div class="row justify-content-center mt-5">
        <div class="col-md-10">
            <h2 class="text-center mb-4 fw-bold" style="color:#d63384;">Skills Summary</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0 hover-shadow">
                        <div class="card-body text-center">
                            <i class="fas fa-laptop-code fa-2x text-primary mb-3"></i>
                            <h5 class="card-title">Frontend & Web Design</h5>
                            <p class="text-muted">Expertise in HTML5, CSS3, Bootstrap, Tailwind, JavaScript, Vue.js, and responsive UI/UX design.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0 hover-shadow">
                        <div class="card-body text-center">
                            <i class="fas fa-database fa-2x text-success mb-3"></i>
                            <h5 class="card-title">Backend & Databases</h5>
                            <p class="text-muted">Proficient in Laravel, PHP, Node.js, Python scripts, and relational databases like MySQL, PostgreSQL, and SQLite.</p>
                        </div>
                    </div>
                </div>
                                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0 hover-shadow">
                        <div class="card-body text-center">
                            <i class="fas fa-pencil-ruler fa-2x text-pink mb-3"></i>
                            <h5 class="card-title">Design & Prototyping</h5>
                            <p class="text-muted">
                                Skilled with Figma and Adobe XD for creating interactive prototypes and polished UI/UX designs.
                                Focused on feminine, pastel-themed aesthetics, accessibility, and cohesive branding across projects.
                                Experienced in documenting design systems and refining layouts for usability and delight.
                            </p>
                        </div>
                    </div>
                </div>
            </div> <!-- end row g-4 -->
        </div>
    </div>
</div>
@endsection
