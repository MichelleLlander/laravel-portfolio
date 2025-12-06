@extends('layouts.app')
@section('title', 'About Me')

@section('content')
<div class="container py-5">
    <!-- Intro Section -->
    <div class="row align-items-center mb-5">
        <div class="col-md-4 text-center">
            <img src="{{ asset('images/mypicture.png') }}"
                 class="img-fluid rounded-circle shadow-lg mb-3 border border-pink"
                 alt="Portrait of Michelle Llander" width="280">
        </div>
        <div class="col-md-8">
            <h1 class="fw-bold mb-3" style="color:#ff69b4;">About Me</h1>
            <p class="lead">
                Hello! I'm <strong>Michelle Llander</strong>, a Bachelor of Science in Information Technology student at
                <strong>New Era University</strong> in Quezon City.
            </p>
            <p>
                I specialize in <strong>web design</strong>, <strong>UI/UX prototyping</strong>, and <strong>responsive front-end development</strong>.
                My technical skills span <strong>HTML5, CSS3, Bootstrap, Tailwind, JavaScript</strong>, and templating with <strong>Laravel Blade</strong>.
                I’m experienced with design tools like <strong>Figma and Adobe XD</strong>, and I ensure accessibility and dark/light mode compatibility in every project.
            </p>
            <p>
                My academic projects include building a Laravel-based seat reservation system (<strong>GrabASeat</strong>),
                designing a responsive personal portfolio with GitHub integration, and creating interactive prototypes that highlight feminine, pastel-themed aesthetics.
                I’ve also earned certifications in <strong>Cloud Computing</strong>, <strong>Data Science</strong>, and <strong>Oracle Cloud Infrastructure (Foundations, Data, and AI)</strong>.
            </p>
            <p>
                Beyond coding, I value <strong>collaboration</strong>, <strong>creativity</strong>, and <strong>attention to detail</strong>.
                I’m passionate about blending artistry with logic, refining user experiences, and documenting design systems for future growth.
            </p>
        </div>
    </div>

    <!-- Career Timeline -->
    <h2 class="text-center mb-5 fw-bold" style="color:#d63384;">Career Timeline</h2>
    <div class="timeline">
        <!-- Education -->
        <div class="timeline-item left">
            <div class="timeline-content shadow-sm p-4 rounded">
                <h5 class="text-muted">2023 - Present</h5>
                <h4 class="fw-bold">Bachelor of Science in Information Technology</h4>
                <p><i class="fas fa-university text-primary me-2"></i>New Era University, Quezon City</p>
                <p>Currently pursuing my degree with a focus on web design, UI/UX, and responsive development.</p>
            </div>
        </div>

        <!-- GrabASeat -->
        <div class="timeline-item right">
            <div class="timeline-content shadow-sm p-4 rounded">
                <h5 class="text-muted">2025</h5>
                <h4 class="fw-bold">GrabASeat – Online Seat Reservation System</h4>
                <p><i class="fas fa-chair text-pink me-2"></i> UI/UX Designer & Frontend Developer</p>
                <p>
                    Spearheaded the design of responsive Blade templates with a consistent pink-themed interface, ensuring accessibility and polished user experience.
                    Implemented dropdown menus, dark/light mode compatibility, and refined layouts to enhance usability across guest, user, and admin roles.
                </p>
                <p>
                    Collaborated with backend developers on database schema planning for seat availability and schedules, while focusing on frontend aesthetics.
                    This project reflects Michelle’s ability to merge creativity with technical precision, delivering a booking system that is both functional and visually engaging.
                </p>
            </div>
        </div>

        <!-- Portfolio Website -->
        <div class="timeline-item left">
            <div class="timeline-content shadow-sm p-4 rounded">
                <h5 class="text-muted">2025</h5>
                <h4 class="fw-bold">Portfolio Website</h4>
                <p><i class="fas fa-laptop-code text-info me-2"></i> Designer & Developer</p>
                <p>
                    Created a responsive portfolio site showcasing projects, certifications, and Figma prototypes with GitHub integration.
                    Styled with a feminine pink theme to reflect personal branding and ensure cohesive design across all sections.
                </p>
            </div>
        </div>

        <!-- UI/UX Prototype Showcase -->
        <div class="timeline-item right">
            <div class="timeline-content shadow-sm p-4 rounded">
                <h5 class="text-muted">2025</h5>
                <h4 class="fw-bold">UI/UX Prototype Showcase</h4>
                <p><i class="fas fa-pencil-ruler text-pink me-2"></i> Figma Designer</p>
                <p>
                    Developed interactive prototypes with pastel and feminine themes, focusing on accessibility and user delight.
                    Demonstrated expertise in design systems, typography, and playful yet professional aesthetics.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
