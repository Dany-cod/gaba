<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'GABA LTDA') }}</title>

    <!-- Fonts -->


    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        font-family: 'Inter', sans-serif;
        margin: 0;
        padding: 0;
    }

    .hero-section {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        background: #ffffff;
        padding: 20px;
        position: relative;
        overflow: hidden;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        opacity: 0.3;
    }

    .hero-section::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 100%);
    }

    .hero-container {
        max-width: 1200px;
        width: 100%;
        position: relative;
        z-index: 1;
    }

    .hero-content {
        text-align: center;
        margin-bottom: 40px;
        animation: fadeInUp 0.8s ease-out;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .company-logo {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        color: white;
        font-size: 2rem;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
    }

    .company-title {
        font-size: 3rem;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 10px;
        letter-spacing: -0.02em;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .hero-subtitle {
        font-size: 1.25rem;
        color: #4a5568;
        max-width: 600px;
        margin: 0 auto;
    }

    .hero-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 40px;
        align-items: center;
    }

    @media (min-width: 768px) {
        .hero-grid {
            grid-template-columns: 1fr 1fr;
        }
    }

    .hero-left {
        display: flex;
        flex-direction: column;
        justify-content: center;
        animation: fadeInLeft 0.8s ease-out 0.2s both;
    }

    @keyframes fadeInLeft {
        from {
            opacity: 0;
            transform: translateX(-30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .hero-right {
        animation: fadeInRight 0.8s ease-out 0.4s both;
    }

    @keyframes fadeInRight {
        from {
            opacity: 0;
            transform: translateX(30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .action-buttons .btn-3d {
        display: inline-flex;
        align-items: center;
        margin-right: 10px;
        margin-bottom: 10px;
        padding: 12px 24px;
        font-size: 1rem;
        border-radius: 10px;
        text-decoration: none;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        font-weight: 600;
    }

    .btn-3d-primary {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: #fff;
        border: none;
    }

    .btn-3d-primary:hover {
        background: linear-gradient(135deg, #5a67d8, #6b46c1);
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
    }

    .btn-3d i {
        margin-right: 8px;
        font-size: 1.2rem;
    }

    .btn-3d:active {
        transform: translateY(0);
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .lead {
        font-size: 1.125rem;
        color: #4a5568;
        line-height: 1.6;
    }

    .features-list {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(15px);
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.3);
        animation: slideInRight 1s ease-out 0.6s both;
    }

    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(50px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .list-unstyled li {
        font-size: 1.1rem;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        padding: 10px;
        background: rgba(255, 255, 255, 0.5);
        border-radius: 10px;
        transition: transform 0.3s ease;
    }

    .list-unstyled li:hover {
        transform: translateX(5px);
    }

    .list-unstyled i {
        font-size: 1.5rem;
        margin-right: 15px;
        color: #48bb78;
    }

    @media (max-width: 768px) {
        .company-title {
            font-size: 2.5rem;
        }

        .hero-subtitle {
            font-size: 1.1rem;
        }

        .features-list {
            padding: 20px;
        }
    }
</style>
<body>
    <section class="hero-section">
        <div class="hero-container">
            <div class="hero-content">
                <div class="company-logo">
                    <i class="bi bi-building"> </i>
                </div>
                <h1 class="company-title">{{ $institucionNombre ?? 'GABA LTDA' }}</h1>
                <p class="hero-subtitle">Soluciones integradas para la operación, finanzas y recursos humanos — todo en una sola plataforma.</p>
                <br>
                <div class="action-buttons">
                        <a href="{{ route('login') }}" class="btn-3d btn-3d-primary">
                            <i class="bi bi-box-arrow-in-right"></i>
                            <span>Iniciar Sesión</span>
                        </a>
                    </div>
            </div>
        </div>
    </section>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
