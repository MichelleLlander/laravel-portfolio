<footer class="py-5 mt-5" style="background: linear-gradient(135deg, #ff69b4, #ffc0cb); color:#fff;">
    <div class="container">
        <div class="row">
            <!-- Branding -->
            <div class="col-md-4">
                <h5 class="fw-bold">Michelle Llander</h5>
                <p>Web Designer • UI/UX Specialist</p>
            </div>

            <!-- Quick Links -->
            <div class="col-md-4">
                <h5 class="fw-bold">Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ route('home') }}" class="text-white text-decoration-none">Home</a></li>
                    <li><a href="{{ route('notes.index') }}" class="text-white text-decoration-none">Notes</a></li>
                    <li><a href="{{ route('skills') }}" class="text-white text-decoration-none">Skills</a></li>
                    <li><a href="{{ route('projects') }}" class="text-white text-decoration-none">Projects</a></li>
                    <li><a href="{{ route('about') }}" class="text-white text-decoration-none">About</a></li>
                    <li><a href="{{ route('contact') }}" class="text-white text-decoration-none">Contact</a></li>
                </ul>
            </div>

            <!-- Connect -->
            <div class="col-md-4">
                <h5 class="fw-bold">Connect</h5>
                <a href="https://github.com/MichelleLlander" class="text-white me-4 hover-pink">
                    <i class="fab fa-github fa-2x"></i>
                </a>
                <a href="mailto:michelle.llander@neu.edu.ph" class="text-white me-4 hover-pink">
                    <i class="fas fa-envelope fa-2x"></i>
                </a>
                <a href="https://www.facebook.com/michelle.llander.2025" class="text-white hover-pink">
                    <i class="fab fa-facebook fa-2x"></i>
                </a>
            </div>
        </div>
        <hr class="my-4 border-light">
        <p class="text-center mb-0">&copy; {{ date('Y') }} Michelle Llander. All rights reserved.</p>
    </div>
</footer>

<style>
    /* Hover effect for icons and links */
    .hover-pink:hover {
        color: #ffe4e1 !important;
        transition: color 0.3s ease;
    }
</style>
