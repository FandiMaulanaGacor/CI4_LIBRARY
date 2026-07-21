<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow">
    <div class="container">
        <a href="." class="navbar-brand fw-bold d-flex align-items-center">
            <img src="<?= base_url('utmj.png') ?>" alt="Logo" class="me-3" style="height: 80px;">

            <span style="font-size: 40px;">perpustakaan</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
            data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a href="." class="nav-link <?= ($title == 'dashboard') ? 'active' : '' ?>">
                        Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url('buku') ?>" 
                       class="nav-link <?= ($title == 'buku') ? 'active' : '' ?>">
                        Data Buku
                
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>