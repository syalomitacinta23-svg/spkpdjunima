<?php // (jangan ada spasi di atas baris ini) ?>

<style>
    .topbar {
        border-radius: 0 0 0.75rem 0.75rem;
        border-bottom: 3px solid #1e3a8a;
        padding: 0.85rem 1.5rem;
    }

    .topbar-brand {
        display: flex;
        align-items: center;
        gap: 0.7rem;
    }

    .topbar-brand .topbar-icon {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: linear-gradient(135deg, #1e3a8a, #2563eb);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .topbar-brand .topbar-icon i {
        color: #fff;
        font-size: 1.05rem;
    }

    .topbar-brand .topbar-text .title {
        font-weight: 800;
        color: #1e293b;
        font-size: 1rem;
        line-height: 1.2;
        margin: 0;
    }

    .topbar-brand .topbar-text .subtitle {
        font-size: 0.72rem;
        color: #94a3b8;
        letter-spacing: 0.03em;
        text-transform: uppercase;
    }
</style>

<!-- Topbar -->
<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
    <!-- Sidebar Toggle (Topbar) -->
    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
    </button>

    <div class="topbar-brand">
        <div class="topbar-icon">
            <i class="fas fa-university"></i>
        </div>
        <div class="topbar-text">
            <h1 class="title">Universitas Negeri Manado</h1>
            <div class="subtitle">SISTEM KENAIKAN PANGKAT DAN JABATAN</div>
        </div>
    </div>

    <ul class="navbar-nav ml-auto"></ul>
</nav>
<!-- End of Topbar -->