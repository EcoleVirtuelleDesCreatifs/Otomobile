<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Otomobile - Location de Véhicules de Luxe</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@300;400;500;600;700&family=Gilda+Display&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-gold: #c0a062;
            --gold-dark: #aa8453;
            --bg-dark: #0f0f0f;
            --bg-card: #1a1a1a;
            --text-white: #ffffff;
            --text-muted: #999999;
            --border-gold: rgba(192, 160, 98, 0.2);
        }

        body {
            font-family: 'Barlow', sans-serif;
            background: var(--bg-dark);
            color: var(--text-white);
            line-height: 1.8;
            font-size: 15px;
            font-weight: 400;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Gilda Display', serif;
            font-weight: 400;
            letter-spacing: 2px;
        }

        /* Header */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(15, 15, 15, 0.95);
            backdrop-filter: blur(10px);
            padding: 25px 50px;
            z-index: 1000;
            border-bottom: 1px solid var(--border-gold);
            transition: all 0.3s;
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-family: 'Gilda Display', serif;
            font-size: 32px;
            color: var(--primary-gold);
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .nav-links {
            display: flex;
            gap: 40px;
            list-style: none;
        }

        .nav-links a {
            color: var(--text-white);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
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
            background: var(--primary-gold);
            transition: width 0.3s;
        }

        .nav-links a:hover {
            color: var(--primary-gold);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        /* Hero Section */
        .hero {
            height: 100vh;
            background: linear-gradient(rgba(15, 15, 15, 0.5), rgba(15, 15, 15, 0.7)),
                        url('https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?w=1920') center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 2rem;
            position: relative;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(180deg, rgba(15,15,15,0.3) 0%, rgba(15,15,15,0.8) 100%);
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-subtitle {
            font-size: 16px;
            color: var(--primary-gold);
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .hero-content h1 {
            font-size: 80px;
            margin-bottom: 20px;
            line-height: 1.2;
            color: var(--text-white);
        }

        .hero-content p {
            font-size: 18px;
            color: var(--text-muted);
            margin-bottom: 40px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.8;
        }

        .cta-button {
            display: inline-block;
            background: transparent;
            color: var(--primary-gold);
            padding: 15px 45px;
            border: 2px solid var(--primary-gold);
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 2px;
            transition: all 0.4s;
            position: relative;
            overflow: hidden;
        }

        .cta-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: var(--primary-gold);
            transition: left 0.4s;
            z-index: -1;
        }

        .cta-button:hover::before {
            left: 0;
        }

        .cta-button:hover {
            color: var(--bg-dark);
        }

        /* Section */
        .section {
            padding: 100px 50px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .section-header {
            text-align: center;
            margin-bottom: 80px;
        }

        .section-subtitle {
            font-size: 14px;
            color: var(--primary-gold);
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-bottom: 15px;
            font-weight: 500;
        }

        .section-title h2 {
            font-size: 48px;
            margin-bottom: 20px;
            color: var(--text-white);
        }

        .section-description {
            color: var(--text-muted);
            font-size: 16px;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Vehicles Grid */
        .vehicles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
            gap: 30px;
        }

        .vehicle-card {
            background: var(--bg-card);
            border: 1px solid var(--border-gold);
            overflow: hidden;
            transition: all 0.4s;
            position: relative;
        }

        .vehicle-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            border: 2px solid var(--primary-gold);
            opacity: 0;
            transition: opacity 0.4s;
            pointer-events: none;
        }

        .vehicle-card:hover::before {
            opacity: 1;
        }

        .vehicle-card:hover {
            transform: translateY(-10px);
        }

        .vehicle-image-wrapper {
            position: relative;
            overflow: hidden;
            height: 280px;
        }

        .vehicle-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s;
        }

        .vehicle-card:hover .vehicle-image {
            transform: scale(1.1);
        }

        .vehicle-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: var(--primary-gold);
            color: var(--bg-dark);
            padding: 8px 20px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 600;
        }

        .vehicle-info {
            padding: 40px 30px;
        }

        .vehicle-category {
            color: var(--primary-gold);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 10px;
            font-weight: 500;
        }

        .vehicle-name h3 {
            font-size: 28px;
            margin-bottom: 20px;
            color: var(--text-white);
        }

        .vehicle-specs {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 25px;
            padding: 25px 0;
            border-top: 1px solid var(--border-gold);
            border-bottom: 1px solid var(--border-gold);
        }

        .spec {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--text-muted);
            font-size: 13px;
        }

        .spec-icon {
            width: 16px;
            height: 16px;
            color: var(--primary-gold);
        }

        .vehicle-description {
            color: var(--text-muted);
            font-size: 14px;
            margin-bottom: 25px;
            line-height: 1.8;
        }

        .vehicle-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .vehicle-price {
            display: flex;
            align-items: baseline;
            gap: 5px;
        }

        .price-amount {
            font-family: 'Gilda Display', serif;
            font-size: 36px;
            color: var(--primary-gold);
        }

        .price-period {
            color: var(--text-muted);
            font-size: 14px;
        }

        .reserve-btn {
            background: transparent;
            color: var(--primary-gold);
            padding: 12px 30px;
            border: 1px solid var(--primary-gold);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 2px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 600;
        }

        .reserve-btn:hover {
            background: var(--primary-gold);
            color: var(--bg-dark);
        }

        /* Reservation Form */
        .reservation-section {
            background: var(--bg-card);
            border: 1px solid var(--border-gold);
            padding: 60px 50px;
            margin-top: 60px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 25px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            margin-bottom: 12px;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-white);
            font-weight: 500;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            background: var(--bg-dark);
            border: 1px solid var(--border-gold);
            color: var(--text-white);
            padding: 15px 20px;
            font-size: 14px;
            font-family: 'Barlow', sans-serif;
            transition: border-color 0.3s;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary-gold);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 150px;
        }

        .submit-btn {
            background: transparent;
            color: var(--primary-gold);
            padding: 18px 50px;
            border: 2px solid var(--primary-gold);
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 2px;
            cursor: pointer;
            transition: all 0.4s;
            font-weight: 600;
            width: 100%;
            position: relative;
            overflow: hidden;
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: var(--primary-gold);
            transition: left 0.4s;
            z-index: -1;
        }

        .submit-btn:hover::before {
            left: 0;
        }

        .submit-btn:hover {
            color: var(--bg-dark);
        }

        /* Alert */
        .alert {
            padding: 20px 30px;
            margin-bottom: 30px;
            font-weight: 500;
            border-left: 3px solid var(--primary-gold);
        }

        .alert-success {
            background: rgba(192, 160, 98, 0.1);
            color: var(--primary-gold);
        }

        /* Footer */
        .footer {
            background: var(--bg-card);
            padding: 60px 50px;
            text-align: center;
            border-top: 1px solid var(--border-gold);
        }

        .footer-content {
            max-width: 1400px;
            margin: 0 auto;
        }

        .footer-logo {
            font-family: 'Gilda Display', serif;
            font-size: 28px;
            color: var(--primary-gold);
            letter-spacing: 3px;
            margin-bottom: 20px;
        }

        .footer p {
            color: var(--text-muted);
            margin-bottom: 25px;
            font-size: 14px;
        }

        .footer-links {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 25px;
        }

        .footer-links a {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: var(--primary-gold);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header {
                padding: 20px 25px;
            }

            .nav-links {
                display: none;
            }

            .hero-content h1 {
                font-size: 42px;
            }

            .section {
                padding: 60px 25px;
            }

            .section-title h2 {
                font-size: 32px;
            }

            .vehicles-grid {
                grid-template-columns: 1fr;
            }

            .reservation-section {
                padding: 40px 25px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <nav class="nav-container">
            <div class="logo">OTOMOBILE</div>
            <ul class="nav-links">
                <li><a href="#home">Accueil</a></li>
                <li><a href="#catalogue">Catalogue</a></li>
                <li><a href="#reservation">Réserver</a></li>
            </ul>
        </nav>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-content">
            <div class="hero-subtitle">Location de Véhicules de Luxe</div>
            <h1>Voyagez avec Élégance</h1>
            <p>Découvrez notre collection exclusive de véhicules premium. Des tarifs transparents, un service d'exception et une expérience de conduite inoubliable.</p>
            <a href="#reservation" class="cta-button">Réserver Maintenant</a>
        </div>
    </section>

    <!-- Vehicles Catalogue -->
    <section id="catalogue" class="section">
        <div class="section-header">
            <div class="section-subtitle">Notre Flotte</div>
            <div class="section-title">
                <h2>Véhicules Disponibles</h2>
            </div>
            <p class="section-description">Parcourez notre sélection de véhicules premium, soigneusement entretenus pour garantir votre confort et votre sécurité.</p>
        </div>

        <div class="vehicles-grid">
            @foreach($vehicles as $vehicle)
            <div class="vehicle-card">
                <div class="vehicle-image-wrapper">
                    <img src="{{ $vehicle->image_url }}" alt="{{ $vehicle->brand }} {{ $vehicle->model }}" class="vehicle-image">
                    @if(in_array($vehicle->category, ['SUV Premium', 'Berline Premium']))
                        <div class="vehicle-badge">Premium</div>
                    @endif
                </div>
                <div class="vehicle-info">
                    <div class="vehicle-category">{{ $vehicle->category }}</div>
                    <div class="vehicle-name">
                        <h3>{{ $vehicle->brand }} {{ $vehicle->model }}</h3>
                    </div>

                    <div class="vehicle-specs">
                        <div class="spec">
                            <svg class="spec-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                            </svg>
                            {{ $vehicle->transmission }}
                        </div>
                        <div class="spec">
                            <svg class="spec-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            {{ $vehicle->seats }} Places
                        </div>
                        <div class="spec">
                            <svg class="spec-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                            {{ $vehicle->fuel_type }}
                        </div>
                    </div>

                    <p class="vehicle-description">{{ $vehicle->description }}</p>

                    <div class="vehicle-footer">
                        <div class="vehicle-price">
                            <span class="price-amount">{{ number_format($vehicle->price_per_day, 0) }}€</span>
                            <span class="price-period">/ jour</span>
                        </div>
                        <button class="reserve-btn" onclick="selectVehicle({{ $vehicle->id }}, '{{ $vehicle->brand }} {{ $vehicle->model }}')">
                            Réserver
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    <!-- Reservation Section -->
    <section id="reservation" class="section">
        <div class="section-header">
            <div class="section-subtitle">Demande de Réservation</div>
            <div class="section-title">
                <h2>Réservez Votre Véhicule</h2>
            </div>
            <p class="section-description">Remplissez le formulaire ci-dessous et notre équipe vous contactera dans les plus brefs délais.</p>
        </div>

        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        <div class="reservation-section">
            <form action="{{ route('reservation.store') }}" method="POST">
                @csrf

                <div class="form-grid">
                    <div class="form-group">
                        <label for="name">Nom Complet *</label>
                        <input type="text" id="name" name="name" required value="{{ old('name') }}">
                        @error('name')
                            <span style="color: var(--primary-gold); font-size: 12px; margin-top: 5px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Adresse Email *</label>
                        <input type="email" id="email" name="email" required value="{{ old('email') }}">
                        @error('email')
                            <span style="color: var(--primary-gold); font-size: 12px; margin-top: 5px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="phone">Téléphone / WhatsApp *</label>
                        <input type="tel" id="phone" name="phone" required value="{{ old('phone') }}">
                        @error('phone')
                            <span style="color: var(--primary-gold); font-size: 12px; margin-top: 5px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="vehicle_id">Véhicule Souhaité</label>
                        <select id="vehicle_id" name="vehicle_id">
                            <option value="">-- Sélectionnez un véhicule --</option>
                            @foreach($vehicles as $vehicle)
                                <option value="{{ $vehicle->id }}" {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                    {{ $vehicle->brand }} {{ $vehicle->model }} - {{ number_format($vehicle->price_per_day, 0) }}€/jour
                                </option>
                            @endforeach
                        </select>
                        @error('vehicle_id')
                            <span style="color: var(--primary-gold); font-size: 12px; margin-top: 5px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="start_date">Date de Début *</label>
                        <input type="date" id="start_date" name="start_date" required value="{{ old('start_date') }}" min="{{ date('Y-m-d') }}">
                        @error('start_date')
                            <span style="color: var(--primary-gold); font-size: 12px; margin-top: 5px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="end_date">Date de Fin *</label>
                        <input type="date" id="end_date" name="end_date" required value="{{ old('end_date') }}" min="{{ date('Y-m-d') }}">
                        @error('end_date')
                            <span style="color: var(--primary-gold); font-size: 12px; margin-top: 5px;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="message">Message / Besoins Spécifiques</label>
                    <textarea id="message" name="message" placeholder="Partagez vos besoins ou questions...">{{ old('message') }}</textarea>
                    @error('message')
                        <span style="color: var(--primary-gold); font-size: 12px; margin-top: 5px;">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="submit-btn">Envoyer la Demande</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-logo">OTOMOBILE</div>
            <p>&copy; 2024 Otomobile. Tous droits réservés. Location de véhicules de luxe.</p>
            <div class="footer-links">
                <a href="#catalogue">Catalogue</a>
                <a href="#reservation">Réservation</a>
                <a href="#">Conditions</a>
                <a href="#">Contact</a>
            </div>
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

        // Select vehicle function
        function selectVehicle(vehicleId, vehicleName) {
            document.getElementById('vehicle_id').value = vehicleId;
            document.querySelector('#reservation').scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }

        // Update end date min when start date changes
        document.getElementById('start_date').addEventListener('change', function() {
            document.getElementById('end_date').min = this.value;
        });

        // Header scroll effect
        window.addEventListener('scroll', function() {
            const header = document.querySelector('.header');
            if (window.scrollY > 100) {
                header.style.padding = '15px 50px';
                header.style.background = 'rgba(15, 15, 15, 0.98)';
            } else {
                header.style.padding = '25px 50px';
                header.style.background = 'rgba(15, 15, 15, 0.95)';
            }
        });
    </script>
</body>
</html>
