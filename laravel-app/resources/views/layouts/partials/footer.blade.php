<footer class="portal-footer">
    <div class="page-container footer-content">
        <div>
            <a class="footer-brand" href="{{ route('home') }}">UCC Information Technology</a>
            <p>University of the Commonwealth Caribbean</p>
        </div>
        <div class="footer-links">
            <a href="{{ route('social') }}">Follow UCC</a>
            <a href="{{ route('contact.create') }}">Contact the HOD</a>
            <a href="https://ucc.edu.jm" target="_blank" rel="noopener noreferrer">UCC website</a>
        </div>
        <p class="copyright">&copy; {{ date('Y') }} University of the Commonwealth Caribbean</p>
    </div>
</footer>
