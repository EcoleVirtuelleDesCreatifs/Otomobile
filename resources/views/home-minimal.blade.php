<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Otomobile - Location de Véhicules</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@200;300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #000000;
            --accent: #c0a062;
            --bg: #ffffff;
            --text: #000000;
            --text-muted: #666666;
            --border: #e5e5e5;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
            font-weight: 300;
            overflow-x: hidden;
        }

        /* Header */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 30px 60px;
            z-index: 1000;
            border-bottom: 1px solid transparent;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .header.scrolled {
            padding: 20px 60px;
            border-bottom-color: var(--border);
        }

        .nav-container {
            max-width: 1600px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 18px;
            font-weight: 600;
            letter-spacing: -0.5px;
            color: var(--primary);
        }

        .nav-links {
            display: flex;
            gap: 50px;
            list-style: none;
        }

        .nav-links a {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 13px;
            font-weight: 400;
            letter-spacing: 0.5px;
            transition: color 0.3s;
            position: relative;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 1px;
            background: var(--accent);
            transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        /* Hero */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 100px 60px 60px;
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            max-width: 900px;
            text-align: center;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 1s ease forwards;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-title {
            font-size: 72px;
            font-weight: 200;
            line-height: 1.1;
            margin-bottom: 30px;
            letter-spacing: -2px;
        }

        .hero-subtitle {
            font-size: 18px;
            color: var(--text-muted);
            font-weight: 300;
            margin-bottom: 50px;
            line-height: 1.8;
        }

        .hero-cta {
            display: inline-flex;
            align-items: center;
            gap: 15px;
            padding: 18px 40px;
            background: var(--primary);
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 1px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 50px;
        }

        .hero-cta:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }

        .arrow {
            transition: transform 0.3s;
        }

        .hero-cta:hover .arrow {
            transform: translateX(5px);
        }

        /* Section */
        .section {
            padding: 120px 60px;
            max-width: 1600px;
            margin: 0 auto;
        }

        .section-header {
            margin-bottom: 80px;
            opacity: 0;
            transform: translateY(20px);
        }

        .section-header.visible {
            animation: fadeInUp 0.8s ease forwards;
        }

        .section-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--accent);
            font-weight: 500;
            margin-bottom: 15px;
        }

        .section-title {
            font-size: 48px;
            font-weight: 300;
            letter-spacing: -1px;
            margin-bottom: 20px;
        }

        .section-description {
            font-size: 16px;
            color: var(--text-muted);
            max-width: 600px;
            line-height: 1.8;
        }

        /* Vehicles Grid */
        .vehicles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
            gap: 40px;
        }

        .vehicle-card {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .vehicle-card.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .vehicle-card:hover {
            transform: translateY(-10px);
        }

        .vehicle-image-wrapper {
            position: relative;
            overflow: hidden;
            border-radius: 2px;
            margin-bottom: 25px;
            background: #f8f8f8;
            aspect-ratio: 16/10;
        }

        .vehicle-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .vehicle-card:hover .vehicle-image {
            transform: scale(1.05);
        }

        .vehicle-badge {
            position: absolute;
            top: 20px;
            left: 20px;
            background: white;
            color: var(--primary);
            padding: 8px 18px;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-weight: 600;
        }

        .vehicle-info {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 20px;
        }

        .vehicle-name {
            font-size: 24px;
            font-weight: 400;
            letter-spacing: -0.5px;
        }

        .vehicle-category {
            font-size: 11px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 5px;
        }

        .vehicle-price {
            text-align: right;
        }

        .price {
            font-size: 28px;
            font-weight: 500;
            letter-spacing: -0.5px;
        }

        .price-period {
            font-size: 12px;
            color: var(--text-muted);
        }

        .vehicle-specs {
            display: flex;
            gap: 25px;
            padding: 20px 0;
            border-top: 1px solid var(--border);
            margin-bottom: 20px;
            font-size: 13px;
            color: var(--text-muted);
        }

        .spec {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .vehicle-description {
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .vehicle-actions {
            display: flex;
            gap: 15px;
        }

        .btn {
            flex: 1;
            padding: 14px 30px;
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 1px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: #1a1a1a;
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .btn-outline {
            background: transparent;
            color: var(--primary);
            border: 1px solid var(--border);
        }

        .btn-outline:hover {
            border-color: var(--primary);
            transform: translateY(-2px);
        }

        /* Reservation Form */
        .reservation-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            padding: 80px;
            background: #fafafa;
            border-radius: 2px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
            margin-bottom: 30px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 12px;
            font-weight: 500;
            color: var(--text);
        }

        .form-input,
        .form-select,
        .form-textarea {
            padding: 16px 20px;
            border: 1px solid var(--border);
            background: white;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            transition: all 0.3s;
            font-weight: 300;
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            outline: none;
            border-color: var(--primary);
        }

        .form-textarea {
            min-height: 150px;
            resize: vertical;
        }

        .submit-btn {
            width: 100%;
            padding: 20px;
            background: var(--primary);
            color: white;
            border: none;
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .submit-btn:hover {
            background: #1a1a1a;
            transform: translateY(-2px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
        }

        /* Alert */
        .alert {
            padding: 20px 30px;
            margin-bottom: 40px;
            border-left: 3px solid var(--accent);
            background: #fffbf5;
            color: var(--text);
            font-size: 14px;
        }

        /* Footer */
        .footer {
            padding: 80px 60px 40px;
            border-top: 1px solid var(--border);
            text-align: center;
        }

        .footer-logo {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 30px;
        }

        .footer-links {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-links a {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 13px;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: var(--primary);
        }

        .footer-copyright {
            font-size: 12px;
            color: var(--text-muted);
        }

        /* Scroll Indicator */
        .scroll-indicator {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            background: var(--accent);
            z-index: 9999;
            transform-origin: left;
            transition: transform 0.1s;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header {
                padding: 20px 30px;
            }

            .nav-links {
                display: none;
            }

            .hero {
                padding: 80px 30px 40px;
            }

            .hero-title {
                font-size: 40px;
            }

            .section {
                padding: 80px 30px;
            }

            .section-title {
                font-size: 32px;
            }

            .vehicles-grid {
                grid-template-columns: 1fr;
                gap: 60px;
            }

            .reservation-wrapper {
                padding: 40px 30px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 25px;
            }

            .footer {
                padding: 60px 30px 30px;
            }

            .footer-links {
                flex-direction: column;
                gap: 20px;
            }
        }

        /* Loading Animation */
        @keyframes shimmer {
            0% {
                background-position: -1000px 0;
            }
            100% {
                background-position: 1000px 0;
            }
        }
    </style>
</head>
<body>
    <!-- Scroll Indicator -->
    <div class="scroll-indicator" id="scrollIndicator"></div>

    <!-- Header -->
    <header class="header" id="header">
        <nav class="nav-container">
            <div class="logo">OTOMOBILE</div>
            <ul class="nav-links">
                <li><a href="#home">Accueil</a></li>
                <li><a href="#catalogue">Catalogue</a></li>
                <li><a href="#reservation">Réserver</a></li>
            </ul>
        </nav>
    </header>

    <!-- Hero -->
    <section id="home" class="hero">
        <div class="hero-content">
            <h1 class="hero-title">Location de véhicules,<br>réinventée</h1>
            <p class="hero-subtitle">Une expérience simple, rapide et transparente. Découvrez notre sélection de véhicules premium et réservez en quelques clics.</p>
            <a href="#catalogue" class="hero-cta">
                Découvrir la flotte
                <span class="arrow">→</span>
            </a>
        </div>
    </section>

    <!-- Catalogue -->
    <section id="catalogue" class="section">
        <div class="section-header">
            <div class="section-label">Notre Flotte</div>
            <h2 class="section-title">Véhicules disponibles</h2>
            <p class="section-description">Une sélection de véhicules soigneusement entretenus, disponibles immédiatement pour vos déplacements.</p>
        </div>

        <div class="vehicles-grid">
            @foreach($vehicles as $index => $vehicle)
            <div class="vehicle-card" style="animation-delay: {{ $index * 0.1 }}s">
                <div class="vehicle-image-wrapper">
                    <img src="{{ $vehicle->image_url }}" alt="{{ $vehicle->brand }} {{ $vehicle->model }}" class="vehicle-image">
                    @if(in_array($vehicle->category, ['SUV Premium', 'Berline Premium']))
                        <div class="vehicle-badge">Premium</div>
                    @endif
                </div>

                <div class="vehicle-info">
                    <div>
                        <div class="vehicle-name">{{ $vehicle->brand }} {{ $vehicle->model }}</div>
                        <div class="vehicle-category">{{ $vehicle->category }}</div>
                    </div>
                    <div class="vehicle-price">
                        <div class="price">{{ number_format($vehicle->price_per_day, 0) }}€</div>
                        <div class="price-period">par jour</div>
                    </div>
                </div>

                <div class="vehicle-specs">
                    <div class="spec">
                        <span>{{ $vehicle->transmission }}</span>
                    </div>
                    <div class="spec">
                        <span>{{ $vehicle->seats }} places</span>
                    </div>
                    <div class="spec">
                        <span>{{ $vehicle->fuel_type }}</span>
                    </div>
                </div>

                <p class="vehicle-description">{{ $vehicle->description }}</p>

                <div class="vehicle-actions">
                    <button class="btn btn-primary" onclick="selectVehicle({{ $vehicle->id }}, '{{ $vehicle->brand }} {{ $vehicle->model }}')">
                        Réserver
                    </button>
                    <button class="btn btn-outline">Détails</button>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    <!-- Reservation -->
    <section id="reservation" class="section">
        <div class="section-header">
            <div class="section-label">Réservation</div>
            <h2 class="section-title">Réservez votre véhicule</h2>
            <p class="section-description">Remplissez le formulaire ci-dessous. Notre équipe vous contactera rapidement pour finaliser votre réservation.</p>
        </div>

        @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
        @endif

        <div class="reservation-wrapper">
            <form action="{{ route('reservation.store') }}" method="POST">
                @csrf

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" for="name">Nom complet</label>
                        <input type="text" id="name" name="name" class="form-input" required value="{{ old('name') }}">
                        @error('name')
                            <span style="color: #c0a062; font-size: 12px; margin-top: 5px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" id="email" name="email" class="form-input" required value="{{ old('email') }}">
                        @error('email')
                            <span style="color: #c0a062; font-size: 12px; margin-top: 5px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="phone">Téléphone</label>
                        <input type="tel" id="phone" name="phone" class="form-input" required value="{{ old('phone') }}">
                        @error('phone')
                            <span style="color: #c0a062; font-size: 12px; margin-top: 5px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="vehicle_id">Véhicule</label>
                        <select id="vehicle_id" name="vehicle_id" class="form-select">
                            <option value="">Sélectionnez un véhicule</option>
                            @foreach($vehicles as $vehicle)
                                <option value="{{ $vehicle->id }}" {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                    {{ $vehicle->brand }} {{ $vehicle->model }} - {{ number_format($vehicle->price_per_day, 0) }}€/jour
                                </option>
                            @endforeach
                        </select>
                        @error('vehicle_id')
                            <span style="color: #c0a062; font-size: 12px; margin-top: 5px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="start_date">Date de début</label>
                        <input type="date" id="start_date" name="start_date" class="form-input" required value="{{ old('start_date') }}" min="{{ date('Y-m-d') }}">
                        @error('start_date')
                            <span style="color: #c0a062; font-size: 12px; margin-top: 5px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="end_date">Date de fin</label>
                        <input type="date" id="end_date" name="end_date" class="form-input" required value="{{ old('end_date') }}" min="{{ date('Y-m-d') }}">
                        @error('end_date')
                            <span style="color: #c0a062; font-size: 12px; margin-top: 5px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group full-width">
                        <label class="form-label" for="message">Message (optionnel)</label>
                        <textarea id="message" name="message" class="form-textarea" placeholder="Dites-nous en plus sur vos besoins...">{{ old('message') }}</textarea>
                        @error('message')
                            <span style="color: #c0a062; font-size: 12px; margin-top: 5px;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <button type="submit" class="submit-btn">Envoyer la demande</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-logo">OTOMOBILE</div>
        <div class="footer-links">
            <a href="#catalogue">Catalogue</a>
            <a href="#reservation">Réservation</a>
            <a href="#">À propos</a>
            <a href="#">Contact</a>
        </div>
        <div class="footer-copyright">
            © 2024 Otomobile. Tous droits réservés.
        </div>
    </footer>

    <script>
        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Header scroll effect
        const header = document.getElementById('header');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // Scroll progress indicator
        const scrollIndicator = document.getElementById('scrollIndicator');
        window.addEventListener('scroll', () => {
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            const scrollHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const scrollProgress = (scrollTop / scrollHeight) * 100;
            scrollIndicator.style.width = scrollProgress + '%';
        });

        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.section-header, .vehicle-card').forEach(el => {
            observer.observe(el);
        });

        // Select vehicle
        function selectVehicle(vehicleId, vehicleName) {
            document.getElementById('vehicle_id').value = vehicleId;
            document.querySelector('#reservation').scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }

        // Date validation
        document.getElementById('start_date').addEventListener('change', function() {
            document.getElementById('end_date').min = this.value;
        });
    </script>
</body>
</html>
