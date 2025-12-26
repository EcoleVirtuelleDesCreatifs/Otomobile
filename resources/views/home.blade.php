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
            --primary-color: #c0a062;
            --primary-dark: #aa8453;
            --bg-dark: #0f0f0f;
            --bg-lighter: #1a1a1a;
            --text-light: #ffffff;
            --text-muted: #999999;
            --border-color: rgba(192, 160, 98, 0.2);
        }

        body {
            font-family: 'Barlow', sans-serif;
            background: var(--bg-dark);
            color: var(--text-light);
            line-height: 1.8;
            font-size: 15px;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Gilda Display', serif;
            font-weight: 400;
            letter-spacing: 1px;
        }

        /* Header */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(10, 10, 10, 0.95);
            backdrop-filter: blur(10px);
            padding: 1.5rem 2rem;
            z-index: 1000;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: -0.5px;
        }

        .nav-links {
            display: flex;
            gap: 2.5rem;
            list-style: none;
        }

        .nav-links a {
            color: #ffffff;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }

        .nav-links a:hover {
            color: #e63946;
        }

        /* Hero Section */
        .hero {
            height: 100vh;
            background: linear-gradient(rgba(10, 10, 10, 0.7), rgba(10, 10, 10, 0.8)),
                        url('https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?w=1920') center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 2rem;
        }

        .hero-content h1 {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            line-height: 1.2;
        }

        .hero-content p {
            font-size: 1.3rem;
            color: #cccccc;
            margin-bottom: 2.5rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .cta-button {
            display: inline-block;
            background: #e63946;
            color: #ffffff;
            padding: 1.2rem 3rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s;
            border: 2px solid #e63946;
        }

        .cta-button:hover {
            background: transparent;
            transform: translateY(-2px);
        }

        /* Section Title */
        .section {
            padding: 6rem 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        .section-title {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-title h2 {
            font-size: 2.8rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .section-title p {
            color: #999;
            font-size: 1.1rem;
        }

        /* Vehicles Grid */
        .vehicles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2.5rem;
        }

        .vehicle-card {
            background: #161616;
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .vehicle-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(230, 57, 70, 0.2);
        }

        .vehicle-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .vehicle-info {
            padding: 2rem;
        }

        .vehicle-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 1.5rem;
        }

        .vehicle-name h3 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 0.3rem;
        }

        .vehicle-category {
            color: #999;
            font-size: 0.95rem;
        }

        .vehicle-price {
            text-align: right;
        }

        .price-amount {
            font-size: 2rem;
            font-weight: 700;
            color: #e63946;
        }

        .price-period {
            color: #999;
            font-size: 0.9rem;
        }

        .vehicle-specs {
            display: flex;
            flex-wrap: wrap;
            gap: 1.2rem;
            margin-bottom: 1.5rem;
            padding: 1.2rem 0;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .spec {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #ccc;
            font-size: 0.9rem;
        }

        .spec-icon {
            width: 18px;
            height: 18px;
            color: #e63946;
        }

        .vehicle-description {
            color: #999;
            font-size: 0.95rem;
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }

        .reserve-btn {
            width: 100%;
            background: #e63946;
            color: #ffffff;
            padding: 1rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
        }

        .reserve-btn:hover {
            background: #d62839;
            transform: translateY(-2px);
        }

        /* Reservation Form */
        .reservation-section {
            background: #161616;
            border-radius: 12px;
            padding: 3rem;
            margin-top: 4rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #ccc;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            background: #0a0a0a;
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #ffffff;
            padding: 1rem;
            border-radius: 8px;
            font-size: 1rem;
            font-family: 'Inter', sans-serif;
            transition: border-color 0.3s;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #e63946;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        .submit-btn {
            background: #e63946;
            color: #ffffff;
            padding: 1.2rem 3rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s;
            width: 100%;
        }

        .submit-btn:hover {
            background: #d62839;
            transform: translateY(-2px);
        }

        /* Alert */
        .alert {
            padding: 1.2rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            font-weight: 500;
        }

        .alert-success {
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.3);
            color: #22c55e;
        }

        /* Footer */
        .footer {
            background: #161616;
            padding: 3rem 2rem;
            text-align: center;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }

        .footer-content {
            max-width: 1400px;
            margin: 0 auto;
        }

        .footer p {
            color: #999;
            margin-bottom: 1rem;
        }

        .footer-links {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-top: 1.5rem;
        }

        .footer-links a {
            color: #ccc;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: #e63946;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2.5rem;
            }

            .section-title h2 {
                font-size: 2rem;
            }

            .vehicles-grid {
                grid-template-columns: 1fr;
            }

            .nav-links {
                display: none;
            }

            .reservation-section {
                padding: 2rem 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <nav class="nav-container">
            <div class="logo">Otomobile</div>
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
            <h1>Location de Véhicules<br>Simple & Rapide</h1>
            <p>Trouvez le véhicule parfait pour tous vos besoins. Des tarifs transparents, un service professionnel.</p>
            <a href="#reservation" class="cta-button">Réserver Maintenant</a>
        </div>
    </section>

    <!-- Vehicles Catalogue -->
    <section id="catalogue" class="section">
        <div class="section-title">
            <h2>Notre Catalogue</h2>
            <p>Découvrez notre sélection de véhicules disponibles</p>
        </div>

        <div class="vehicles-grid">
            @foreach($vehicles as $vehicle)
            <div class="vehicle-card">
                <img src="{{ $vehicle->image_url }}" alt="{{ $vehicle->brand }} {{ $vehicle->model }}" class="vehicle-image">
                <div class="vehicle-info">
                    <div class="vehicle-header">
                        <div class="vehicle-name">
                            <h3>{{ $vehicle->brand }} {{ $vehicle->model }}</h3>
                            <div class="vehicle-category">{{ $vehicle->category }}</div>
                        </div>
                        <div class="vehicle-price">
                            <div class="price-amount">{{ number_format($vehicle->price_per_day, 0) }}€</div>
                            <div class="price-period">par jour</div>
                        </div>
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
                            {{ $vehicle->seats }} places
                        </div>
                        <div class="spec">
                            <svg class="spec-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                            {{ $vehicle->fuel_type }}
                        </div>
                    </div>

                    <p class="vehicle-description">{{ $vehicle->description }}</p>

                    <button class="reserve-btn" onclick="selectVehicle({{ $vehicle->id }}, '{{ $vehicle->brand }} {{ $vehicle->model }}')">
                        Réserver ce véhicule
                    </button>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    <!-- Reservation Section -->
    <section id="reservation" class="section">
        <div class="section-title">
            <h2>Réserver un Véhicule</h2>
            <p>Remplissez le formulaire et nous vous contacterons rapidement</p>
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
                        <label for="name">Nom complet *</label>
                        <input type="text" id="name" name="name" required value="{{ old('name') }}">
                        @error('name')
                            <span style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required value="{{ old('email') }}">
                        @error('email')
                            <span style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="phone">Téléphone / WhatsApp *</label>
                        <input type="tel" id="phone" name="phone" required value="{{ old('phone') }}">
                        @error('phone')
                            <span style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="vehicle_id">Véhicule souhaité</label>
                        <select id="vehicle_id" name="vehicle_id">
                            <option value="">-- Choisir un véhicule --</option>
                            @foreach($vehicles as $vehicle)
                                <option value="{{ $vehicle->id }}" {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                    {{ $vehicle->brand }} {{ $vehicle->model }} - {{ number_format($vehicle->price_per_day, 0) }}€/jour
                                </option>
                            @endforeach
                        </select>
                        @error('vehicle_id')
                            <span style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="start_date">Date de début *</label>
                        <input type="date" id="start_date" name="start_date" required value="{{ old('start_date') }}" min="{{ date('Y-m-d') }}">
                        @error('start_date')
                            <span style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="end_date">Date de fin *</label>
                        <input type="date" id="end_date" name="end_date" required value="{{ old('end_date') }}" min="{{ date('Y-m-d') }}">
                        @error('end_date')
                            <span style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="message">Message / Besoins spécifiques</label>
                    <textarea id="message" name="message" placeholder="Dites-nous en plus sur vos besoins...">{{ old('message') }}</textarea>
                    @error('message')
                        <span style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="submit-btn">Envoyer la demande</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <p>&copy; 2024 Otomobile. Tous droits réservés.</p>
            <div class="footer-links">
                <a href="#catalogue">Catalogue</a>
                <a href="#reservation">Réservation</a>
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
    </script>
</body>
</html>
