<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Otomobile - Location de Véhicules Premium</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #F5A623;
            --primary-glow: rgba(245, 166, 35, 0.3);
            --bg-dark: #0a0a0a;
            --bg-darker: #050505;
            --text: #ffffff;
            --text-muted: #888888;
            --accent: #FF8C00;
        }

        body {
            font-family: 'Space Grotesk', sans-serif;
            background: var(--bg-dark);
            color: var(--text);
            overflow-x: hidden;
            line-height: 1.6;
        }

        /* Animated Background */
        .bg-animated {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            opacity: 0.03;
            background:
                radial-gradient(circle at 20% 50%, var(--primary) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, var(--accent) 0%, transparent 50%);
            animation: bgMove 20s ease-in-out infinite alternate;
        }

        @keyframes bgMove {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(50px, 30px) scale(1.1); }
        }

        /* Header */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            padding: 30px 60px;
            z-index: 1000;
            background: rgba(10, 10, 10, 0.7);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            height: 70px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .logo img {
            height: 100%;
            width: auto;
            object-fit: contain;
            filter: drop-shadow(0 0 15px rgba(245, 166, 35, 0.3));
            transition: filter 0.4s;
        }

        .logo:hover img {
            filter: drop-shadow(0 0 25px rgba(245, 166, 35, 0.5));
        }

        .header.scrolled .logo {
            height: 55px;
        }

        .nav-links {
            display: flex;
            gap: 50px;
            list-style: none;
            align-items: center;
        }

        .nav-links a {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 16px;
            font-weight: 500;
            transition: all 0.3s;
            position: relative;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: width 0.3s;
        }

        .nav-links a:hover {
            color: var(--text);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .nav-btn {
            padding: 14px 32px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            color: var(--bg-dark);
            border-radius: 50px;
            font-weight: 700;
            font-size: 15px;
            letter-spacing: 0.5px;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            box-shadow: 0 6px 20px rgba(245, 166, 35, 0.4), 0 0 30px rgba(245, 166, 35, 0.2);
            position: relative;
            overflow: hidden;
            z-index: 1;
            animation: pulse-glow 2s ease-in-out infinite;
        }

        .nav-btn span {
            position: relative;
            z-index: 2;
        }

        .nav-btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .nav-btn:hover::before {
            width: 300px;
            height: 300px;
        }

        .nav-btn::after {
            display: none;
        }

        .nav-btn:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 10px 35px rgba(245, 166, 35, 0.6), 0 0 50px rgba(245, 166, 35, 0.4);
            color: var(--bg-dark);
            animation: none;
        }

        .nav-btn:active {
            transform: translateY(-1px) scale(1.02);
        }

        /* Hero Slider Section */
        .hero {
            position: relative;
            min-height: 100vh;
            overflow: hidden;
        }

        .hero-slider-wrapper {
            position: relative;
            width: 100%;
            height: 100vh;
        }

        .hero-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 100px 60px 60px;
            opacity: 0;
            transform: scale(1.1);
            transition: all 1s cubic-bezier(0.4, 0, 0.2, 1);
            pointer-events: none;
        }

        .hero-slide.active {
            opacity: 1;
            transform: scale(1);
            pointer-events: auto;
            z-index: 2;
        }

        .hero-slide-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            opacity: 0.15;
            transition: transform 8s ease-out;
        }

        .hero-slide.active .hero-slide-bg {
            transform: scale(1.1);
        }

        .hero-content {
            text-align: center;
            z-index: 10;
            max-width: 700px;
            position: relative;
        }

        .hero-badge {
            display: inline-block;
            padding: 10px 25px;
            background: rgba(245, 166, 35, 0.1);
            border: 1px solid var(--primary);
            color: var(--primary);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 30px;
            border-radius: 50px;
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { box-shadow: 0 0 0 0 var(--primary-glow); }
            50% { box-shadow: 0 0 0 20px rgba(245, 166, 35, 0); }
        }

        .hero-title {
            font-size: 64px;
            font-weight: 700;
            line-height: 1.1;
            margin-bottom: 25px;
            letter-spacing: -2px;
            background: linear-gradient(135deg, #ffffff 0%, #888888 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-subtitle {
            font-size: 17px;
            color: var(--text-muted);
            margin-bottom: 40px;
            line-height: 1.8;
        }

        .hero-cta {
            display: inline-flex;
            align-items: center;
            gap: 15px;
            padding: 20px 50px;
            background: var(--primary);
            color: var(--bg-dark);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 1px;
            border-radius: 50px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 0 40px var(--primary-glow);
        }

        .hero-cta:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 60px var(--primary-glow);
        }

        /* Hero Slider Navigation */
        .hero-nav {
            position: absolute;
            bottom: 50px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 100;
            display: flex;
            gap: 15px;
        }

        .hero-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            cursor: pointer;
            transition: all 0.3s;
            border: 2px solid transparent;
        }

        .hero-dot.active {
            background: var(--primary);
            width: 40px;
            border-radius: 10px;
            border-color: var(--primary);
        }

        .hero-arrows {
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            transform: translateY(-50%);
            display: flex;
            justify-content: space-between;
            padding: 0 60px;
            z-index: 100;
            pointer-events: none;
        }

        .hero-arrow {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            pointer-events: auto;
            color: white;
            font-size: 24px;
        }

        .hero-arrow:hover {
            background: var(--primary);
            border-color: var(--primary);
            transform: scale(1.1);
        }

        /* About Section */
        .about-section {
            position: relative;
            padding: 120px 60px;
            z-index: 10;
            background: linear-gradient(180deg, transparent 0%, rgba(245, 166, 35, 0.02) 50%, transparent 100%);
        }

        .about-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 45% 55%;
            gap: 80px;
            align-items: start;
        }

        .about-left h2 {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 30px;
            letter-spacing: -1px;
            line-height: 1.2;
        }

        .about-left .highlight {
            color: var(--primary);
        }

        .about-description {
            font-size: 15px;
            color: var(--text-muted);
            line-height: 1.9;
            margin-bottom: 15px;
        }

        .about-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 50px;
        }

        .stat-box {
            text-align: left;
            padding: 25px 20px;
            background: rgba(10, 10, 10, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 8px;
            transition: all 0.3s;
        }

        .stat-box:hover {
            border-color: var(--primary);
            background: rgba(245, 166, 35, 0.05);
            transform: translateY(-3px);
        }

        .stat-number {
            font-size: 40px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 8px;
            display: block;
        }

        .stat-label {
            font-size: 11px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            display: block;
        }

        .about-right {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .feature-card {
            display: flex;
            align-items: flex-start;
            gap: 18px;
            padding: 25px;
            background: rgba(10, 10, 10, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .feature-card:hover {
            border-color: rgba(245, 166, 35, 0.5);
            background: rgba(245, 166, 35, 0.05);
            transform: translateX(5px);
        }

        .feature-icon-box {
            width: 55px;
            height: 55px;
            background: var(--primary);
            color: var(--bg-dark);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            font-weight: 700;
            flex-shrink: 0;
            box-shadow: 0 4px 15px rgba(245, 166, 35, 0.3);
        }

        .feature-text h3 {
            font-size: 17px;
            font-weight: 600;
            margin-bottom: 6px;
            color: var(--text);
        }

        .feature-text p {
            font-size: 13px;
            color: var(--text-muted);
            line-height: 1.7;
            margin: 0;
        }

        /* Vehicle Slider - Revolutionary Design */
        .slider-section {
            position: relative;
            padding: 140px 0 160px;
            z-index: 10;
            overflow: hidden;
            background:
                radial-gradient(circle at center, rgba(245, 166, 35, 0.08) 0%, transparent 50%),
                linear-gradient(180deg, var(--bg-dark) 0%, var(--bg-darker) 100%);
        }

        .section-header {
            text-align: center;
            margin-bottom: 100px;
            padding: 0 60px;
        }

        .section-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 6px;
            color: var(--primary);
            margin-bottom: 25px;
            font-weight: 700;
            display: block;
        }

        .section-title {
            font-size: 58px;
            font-weight: 700;
            letter-spacing: -2px;
            margin-bottom: 25px;
            color: var(--text);
            line-height: 1.1;
        }

        .section-description {
            font-size: 16px;
            color: var(--text-muted);
            max-width: 680px;
            margin: 0 auto;
            line-height: 1.8;
        }

        /* Modern Catalog Container */
        .slider-container {
            position: relative;
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 60px;
        }

        .slider-wrapper {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 40px;
            width: 100%;
        }

        @media (min-width: 768px) and (max-width: 1200px) {
            .slider-wrapper {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (min-width: 1201px) {
            .slider-wrapper {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        .slide {
            position: relative;
            width: 100%;
            height: 580px;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            opacity: 1;
            transform: none;
        }

        .slide-content {
            position: relative;
            width: 100%;
            height: 100%;
            background: linear-gradient(155deg, rgba(18, 18, 18, 0.98) 0%, rgba(8, 8, 8, 0.96) 100%);
            backdrop-filter: blur(30px);
            border: 1.5px solid rgba(255, 255, 255, 0.08);
            border-radius: 24px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        }

        .slide:hover .slide-content {
            transform: translateY(-8px);
            border-color: rgba(245, 166, 35, 0.5);
            box-shadow: 0 30px 80px rgba(245, 166, 35, 0.3), 0 0 60px rgba(245, 166, 35, 0.2);
        }

        .vehicle-gallery {
            position: relative;
            width: 100%;
            height: 55%;
            overflow: hidden;
        }

        .gallery-images {
            width: 100%;
            height: 100%;
            position: relative;
        }

        .slide-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.5s ease;
            position: absolute;
            top: 0;
            left: 0;
            opacity: 0;
            pointer-events: none;
        }

        .slide-image.active {
            opacity: 1;
            pointer-events: auto;
        }

        .slide:hover .slide-image.active {
            transform: scale(1.08);
        }

        .gallery-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 100%;
            display: flex;
            justify-content: space-between;
            padding: 0 15px;
            z-index: 2;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .slide:hover .gallery-nav {
            opacity: 1;
        }

        .gallery-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 18px;
        }

        .gallery-btn:hover {
            background: var(--primary);
            border-color: var(--primary);
            transform: scale(1.1);
        }

        .gallery-dots {
            position: absolute;
            bottom: 15px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 6px;
            z-index: 2;
        }

        .gallery-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.4);
            cursor: pointer;
            transition: all 0.3s;
        }

        .gallery-dot.active {
            background: var(--primary);
            width: 20px;
            border-radius: 3px;
        }

        .slide-info {
            padding: 28px 30px 32px;
            position: relative;
            background: linear-gradient(180deg, transparent 0%, rgba(8, 8, 8, 0.95) 100%);
        }

        .slide-category {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 3.5px;
            color: var(--primary);
            margin-bottom: 10px;
            font-weight: 700;
        }

        .slide-name {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 12px;
            letter-spacing: -1px;
            line-height: 1.15;
        }

        .slide-specs {
            display: flex;
            gap: 18px;
            margin-bottom: 16px;
            font-size: 11px;
            color: var(--text-muted);
            flex-wrap: wrap;
        }

        .slide-spec-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .slide-spec-item::before {
            content: '•';
            color: var(--primary);
            font-size: 14px;
        }

        .slide-price {
            font-size: 32px;
            font-weight: 700;
            color: var(--primary);
            letter-spacing: -1.5px;
            text-shadow: 0 0 35px rgba(245, 166, 35, 0.4);
            margin-bottom: 4px;
        }

        .slide-price span {
            font-size: 14px;
            color: var(--text-muted);
            font-weight: 400;
            text-shadow: none;
        }

        .vehicle-reserve-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 28px;
            margin-top: 14px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            color: var(--bg-dark);
            border: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 14px;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            box-shadow: 0 6px 20px rgba(245, 166, 35, 0.3);
            width: 100%;
        }

        .vehicle-reserve-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(245, 166, 35, 0.5), 0 0 40px rgba(245, 166, 35, 0.2);
        }

        .vehicle-reserve-btn:active {
            transform: translateY(0);
        }

        /* Catalog View Button */
        .view-all-btn {
            text-align: center;
            margin-top: 60px;
        }

        .view-all-btn a {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 16px 40px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            color: var(--bg-dark);
            border-radius: 50px;
            font-weight: 700;
            font-size: 15px;
            text-decoration: none;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            box-shadow: 0 8px 25px rgba(245, 166, 35, 0.4);
        }

        .view-all-btn a:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 12px 40px rgba(245, 166, 35, 0.6), 0 0 50px rgba(245, 166, 35, 0.3);
        }

        /* Reservation Form */
        .reservation-section {
            padding: 120px 60px;
            position: relative;
            z-index: 10;
        }

        .form-container {
            max-width: 900px;
            margin: 0 auto;
            background: rgba(20, 20, 20, 0.6);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 50px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            margin-bottom: 25px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 12px;
            color: var(--text-muted);
        }

        .form-input,
        .form-select,
        .form-textarea {
            padding: 18px 25px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: var(--text);
            font-family: 'Space Grotesk', sans-serif;
            font-size: 14px;
            border-radius: 10px;
            transition: all 0.3s;
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            outline: none;
            border-color: var(--primary);
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 20px var(--primary-glow);
        }

        .form-textarea {
            min-height: 150px;
            resize: vertical;
        }

        .submit-btn {
            width: 100%;
            padding: 22px;
            background: var(--primary);
            color: var(--bg-dark);
            border: none;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            cursor: pointer;
            border-radius: 10px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 10px 40px var(--primary-glow);
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 60px var(--primary-glow);
        }

        /* Alert */
        .alert {
            padding: 20px 30px;
            margin-bottom: 30px;
            background: rgba(245, 166, 35, 0.1);
            border: 1px solid var(--primary);
            border-radius: 10px;
            color: var(--primary);
        }

        /* Footer */
        .footer {
            padding: 80px 60px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            text-align: center;
            position: relative;
            z-index: 10;
        }

        .footer-logo {
            margin-bottom: 30px;
        }

        .footer-logo img {
            height: 60px;
            width: auto;
            object-fit: contain;
        }

        .footer-links {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin-bottom: 30px;
        }

        .footer-links a {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: var(--primary);
        }

        .footer-copyright {
            color: var(--text-muted);
            font-size: 13px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header {
                padding: 20px 30px;
            }

            .nav-links {
                display: none;
            }

            .hero-slide {
                padding: 80px 30px 40px;
            }

            .hero-title {
                font-size: 40px;
            }

            .hero-arrows {
                padding: 0 20px;
            }

            .hero-arrow {
                width: 40px;
                height: 40px;
                font-size: 20px;
            }

            .hero-nav {
                bottom: 30px;
            }

            .about-container {
                grid-template-columns: 1fr;
                gap: 50px;
            }

            .about-left h2 {
                font-size: 36px;
            }

            .about-stats {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .section-title {
                font-size: 42px;
            }

            .slider-container {
                padding: 0 30px;
            }

            .slider-wrapper {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .slide {
                height: 540px;
            }

            .slide-name {
                font-size: 24px;
            }

            .slide-price {
                font-size: 28px;
            }

            .view-all-btn {
                margin-top: 40px;
            }

            .view-all-btn a {
                padding: 14px 32px;
                font-size: 14px;
            }

            .vehicle-reserve-btn {
                padding: 11px 24px;
                font-size: 13px;
                margin-top: 16px;
            }

            .gallery-btn {
                width: 32px;
                height: 32px;
                font-size: 16px;
            }

            .gallery-nav {
                padding: 0 10px;
            }

            .gallery-dots {
                bottom: 10px;
            }

            .gallery-dot {
                width: 5px;
                height: 5px;
            }

            .gallery-dot.active {
                width: 16px;
            }

            .gallery-nav {
                opacity: 1;
            }

            .reservation-section {
                padding: 80px 30px;
            }

            .form-container {
                padding: 40px 30px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .footer {
                padding: 60px 30px;
            }

            .footer-links {
                flex-direction: column;
                gap: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Animated Background -->
    <div class="bg-animated"></div>

    <!-- Header -->
    <header class="header">
        <nav class="nav-container">
            <a href="#home" class="logo">
                <img src="{{ asset('assets/img/logo/logo.png') }}" alt="Otomobile Logo">
            </a>
            <ul class="nav-links">
                <li><a href="#home">Accueil</a></li>
                <li><a href="#about">Qui sommes-nous ?</a></li>
                <li><a href="#catalogue">Véhicule disponible</a></li>
                <li><a href="#reservation" class="nav-btn"><span>Réservation</span></a></li>
            </ul>
        </nav>
    </header>

    <!-- Hero Slider -->
    <section id="home" class="hero">
        <div class="hero-slider-wrapper" id="heroSlider">
            <!-- Slide 1 -->
            <div class="hero-slide active">
                <div class="hero-slide-bg" style="background-image: url('https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?w=1600');"></div>
                <div class="hero-content">
                    <div class="hero-badge">Premium Car Rental</div>
                    <h1 class="hero-title">L'avenir de la<br>location automobile</h1>
                    <p class="hero-subtitle">Expérience immersive, technologie avancée, service d'exception.<br>Découvrez notre flotte premium en 3D.</p>
                    <a href="#catalogue" class="hero-cta">
                        Explorer →
                    </a>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="hero-slide">
                <div class="hero-slide-bg" style="background-image: url('https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=1600');"></div>
                <div class="hero-content">
                    <div class="hero-badge">Flotte Premium</div>
                    <h1 class="hero-title">Des véhicules<br>d'exception</h1>
                    <p class="hero-subtitle">Une sélection exclusive de véhicules premium.<br>Confort, luxe et performance garantis.</p>
                    <a href="#catalogue" class="hero-cta">
                        Voir la flotte →
                    </a>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="hero-slide">
                <div class="hero-slide-bg" style="background-image: url('https://images.unsplash.com/photo-1555215695-3004980ad54e?w=1600');"></div>
                <div class="hero-content">
                    <div class="hero-badge">Réservation Simple</div>
                    <h1 class="hero-title">Réservez en<br>quelques clics</h1>
                    <p class="hero-subtitle">Processus rapide et sécurisé.<br>Confirmation instantanée, disponibilité 24/7.</p>
                    <a href="#reservation" class="hero-cta">
                        Réserver maintenant →
                    </a>
                </div>
            </div>
        </div>

        <!-- Navigation Arrows -->
        <div class="hero-arrows">
            <div class="hero-arrow" id="heroPrev">‹</div>
            <div class="hero-arrow" id="heroNext">›</div>
        </div>

        <!-- Navigation Dots -->
        <div class="hero-nav" id="heroNav"></div>
    </section>

    <!-- About Section -->
    <section id="about" class="about-section">
        <div class="about-container">
            <div class="about-left">
                <h2>Qui sommes-nous ?</h2>
                <p class="about-description">
                    <span class="highlight">Otomobile</span> est votre partenaire de confiance pour la location de véhicules premium.
                    Depuis notre création, nous nous engageons à offrir une expérience client exceptionnelle avec
                    une flotte moderne et des services personnalisés.
                </p>
                <p class="about-description">
                    Notre mission est de rendre la location de véhicules simple, transparente et accessible à tous,
                    tout en maintenant les plus hauts standards de qualité et de service.
                </p>

                <div class="about-stats">
                    <div class="stat-box">
                        <span class="stat-number">500+</span>
                        <span class="stat-label">Clients<br>Satisfaits</span>
                    </div>
                    <div class="stat-box">
                        <span class="stat-number">50+</span>
                        <span class="stat-label">Véhicules</span>
                    </div>
                    <div class="stat-box">
                        <span class="stat-number">5★</span>
                        <span class="stat-label">Note<br>Moyenne</span>
                    </div>
                </div>
            </div>

            <div class="about-right">
                <div class="feature-card">
                    <div class="feature-icon-box">✓</div>
                    <div class="feature-text">
                        <h3>Véhicules Premium</h3>
                        <p>Une sélection rigoureuse de véhicules récents, entretenus régulièrement et toujours impeccables.</p>
                    </div>
                </div>

                <div class="feature-card">
                    <div class="feature-icon-box">⚡</div>
                    <div class="feature-text">
                        <h3>Réservation Instantanée</h3>
                        <p>Processus de réservation simple et rapide. Confirmation en moins de 24h.</p>
                    </div>
                </div>

                <div class="feature-card">
                    <div class="feature-icon-box">!</div>
                    <div class="feature-text">
                        <h3>Assurance Complète</h3>
                        <p>Tous nos véhicules sont couverts par une assurance tous risques pour votre tranquillité d'esprit.</p>
                    </div>
                </div>

                <div class="feature-card">
                    <div class="feature-icon-box">24/7</div>
                    <div class="feature-text">
                        <h3>Support 24/7</h3>
                        <p>Notre équipe est disponible à tout moment pour vous assister pendant votre location.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Vehicle Slider -->
    <section id="catalogue" class="slider-section">
        <div class="section-header">
            <div class="section-label">Notre Flotte Premium</div>
            <h2 class="section-title">Véhicules Disponibles</h2>
            <p class="section-description">Découvrez notre collection exclusive de véhicules haut de gamme, soigneusement sélectionnés pour vous offrir une expérience de conduite exceptionnelle.</p>
        </div>

        <div class="slider-container">
            <div class="slider-wrapper" id="sliderWrapper">
                @foreach($vehicles as $index => $vehicle)
                <div class="slide" data-index="{{ $index }}">
                    <div class="slide-content">
                        <div class="vehicle-gallery" data-vehicle-id="{{ $vehicle->id }}">
                            <div class="gallery-images">
                                @php
                                    // Pour la démo, créer 4 images (à remplacer par vos vraies images de galerie)
                                    $galleryImages = [
                                        $vehicle->image_url,
                                        $vehicle->image_url,
                                        $vehicle->image_url,
                                        $vehicle->image_url
                                    ];
                                @endphp
                                @foreach($galleryImages as $imgIndex => $imageUrl)
                                <img src="{{ $imageUrl }}" alt="{{ $vehicle->brand }} {{ $vehicle->model }} - Vue {{ $imgIndex + 1 }}" class="slide-image {{ $imgIndex === 0 ? 'active' : '' }}">
                                @endforeach
                            </div>

                            <div class="gallery-nav">
                                <button class="gallery-btn gallery-prev" data-vehicle="{{ $vehicle->id }}">‹</button>
                                <button class="gallery-btn gallery-next" data-vehicle="{{ $vehicle->id }}">›</button>
                            </div>

                            <div class="gallery-dots" data-gallery="{{ $vehicle->id }}">
                                @foreach($galleryImages as $dotIndex => $img)
                                <div class="gallery-dot {{ $dotIndex === 0 ? 'active' : '' }}" data-index="{{ $dotIndex }}"></div>
                                @endforeach
                            </div>
                        </div>
                        <div class="slide-info">
                            <div class="slide-category">{{ strtoupper($vehicle->category) }}</div>
                            <div class="slide-name">{{ $vehicle->brand }} {{ $vehicle->model }}</div>
                            <div class="slide-specs">
                                <span class="slide-spec-item">{{ $vehicle->transmission }}</span>
                                <span class="slide-spec-item">{{ $vehicle->seats }} places</span>
                                <span class="slide-spec-item">{{ $vehicle->fuel_type }}</span>
                            </div>
                            <div class="slide-price">{{ number_format($vehicle->price_per_day, 0) }}€ <span>/ jour</span></div>
                            <button class="vehicle-reserve-btn" data-vehicle-id="{{ $vehicle->id }}">Réserver →</button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="view-all-btn">
                <a href="#catalogue">Voir tous les véhicules →</a>
            </div>
        </div>
    </section>

    <!-- Reservation -->
    <section id="reservation" class="reservation-section">
        <div class="section-header">
            <div class="section-label">Réservation</div>
            <h2 class="section-title">Réservez Votre Véhicule</h2>
            <p class="section-description">Complétez le formulaire et notre équipe vous contactera sous 24h.</p>
        </div>

        @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
        @endif

        <div class="form-container">
            <form action="{{ route('reservation.store') }}" method="POST">
                @csrf

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" for="name">Nom Complet</label>
                        <input type="text" id="name" name="name" class="form-input" required value="{{ old('name') }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" id="email" name="email" class="form-input" required value="{{ old('email') }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="phone">Téléphone</label>
                        <input type="tel" id="phone" name="phone" class="form-input" required value="{{ old('phone') }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="vehicle_id">Véhicule</label>
                        <select id="vehicle_id" name="vehicle_id" class="form-select">
                            <option value="">Sélectionnez un véhicule</option>
                            @foreach($vehicles as $vehicle)
                                <option value="{{ $vehicle->id }}">
                                    {{ $vehicle->brand }} {{ $vehicle->model }} - {{ number_format($vehicle->price_per_day, 0) }}€/jour
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="start_date">Date de début</label>
                        <input type="date" id="start_date" name="start_date" class="form-input" required min="{{ date('Y-m-d') }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="end_date">Date de fin</label>
                        <input type="date" id="end_date" name="end_date" class="form-input" required min="{{ date('Y-m-d') }}">
                    </div>

                    <div class="form-group full">
                        <label class="form-label" for="message">Message (optionnel)</label>
                        <textarea id="message" name="message" class="form-textarea" placeholder="Besoins spécifiques, questions..."></textarea>
                    </div>
                </div>

                <button type="submit" class="submit-btn">Envoyer la demande</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-logo">
            <img src="{{ asset('assets/img/logo/logo.png') }}" alt="Otomobile Logo">
        </div>
        <div class="footer-links">
            <a href="#home">Accueil</a>
            <a href="#about">Qui sommes-nous ?</a>
            <a href="#catalogue">Véhicule disponible</a>
            <a href="#reservation">Réservation</a>
        </div>
        <div class="footer-copyright">
            © 2024 Otomobile. Tous droits réservés.
        </div>
    </footer>

    <script>
        // Hero Slider Logic
        const heroSlides = document.querySelectorAll('.hero-slide');
        const heroNav = document.getElementById('heroNav');
        const heroPrev = document.getElementById('heroPrev');
        const heroNext = document.getElementById('heroNext');

        let heroCurrentIndex = 0;
        const heroTotalSlides = heroSlides.length;

        // Create navigation dots
        for (let i = 0; i < heroTotalSlides; i++) {
            const dot = document.createElement('div');
            dot.className = 'hero-dot';
            if (i === 0) dot.classList.add('active');
            dot.addEventListener('click', () => goToHeroSlide(i));
            heroNav.appendChild(dot);
        }

        const heroDots = document.querySelectorAll('.hero-dot');

        function updateHeroSlider() {
            heroSlides.forEach((slide, index) => {
                slide.classList.remove('active');
                if (index === heroCurrentIndex) {
                    slide.classList.add('active');
                }
            });

            heroDots.forEach((dot, index) => {
                dot.classList.toggle('active', index === heroCurrentIndex);
            });
        }

        function nextHeroSlide() {
            heroCurrentIndex = (heroCurrentIndex + 1) % heroTotalSlides;
            updateHeroSlider();
        }

        function prevHeroSlide() {
            heroCurrentIndex = (heroCurrentIndex - 1 + heroTotalSlides) % heroTotalSlides;
            updateHeroSlider();
        }

        function goToHeroSlide(index) {
            heroCurrentIndex = index;
            updateHeroSlider();
        }

        heroNext.addEventListener('click', nextHeroSlide);
        heroPrev.addEventListener('click', prevHeroSlide);

        // Auto-play hero slider
        let heroAutoplay = setInterval(nextHeroSlide, 6000);

        // Pause on hover
        document.querySelector('.hero').addEventListener('mouseenter', () => {
            clearInterval(heroAutoplay);
        });

        document.querySelector('.hero').addEventListener('mouseleave', () => {
            heroAutoplay = setInterval(nextHeroSlide, 6000);
        });

        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (window.scrollY < window.innerHeight) {
                if (e.key === 'ArrowLeft') prevHeroSlide();
                if (e.key === 'ArrowRight') nextHeroSlide();
            }
        });

        // Vehicle Gallery Logic
        const galleries = document.querySelectorAll('.vehicle-gallery');

        galleries.forEach(gallery => {
            const images = gallery.querySelectorAll('.slide-image');
            const dots = gallery.querySelectorAll('.gallery-dot');
            const prevBtn = gallery.querySelector('.gallery-prev');
            const nextBtn = gallery.querySelector('.gallery-next');
            let currentImageIndex = 0;

            function updateGallery(index) {
                // Remove active class from all images and dots
                images.forEach(img => img.classList.remove('active'));
                dots.forEach(dot => dot.classList.remove('active'));

                // Add active class to current image and dot
                images[index].classList.add('active');
                dots[index].classList.add('active');
            }

            // Previous button
            prevBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                currentImageIndex = (currentImageIndex - 1 + images.length) % images.length;
                updateGallery(currentImageIndex);
            });

            // Next button
            nextBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                currentImageIndex = (currentImageIndex + 1) % images.length;
                updateGallery(currentImageIndex);
            });

            // Dots navigation
            dots.forEach((dot, index) => {
                dot.addEventListener('click', (e) => {
                    e.stopPropagation();
                    currentImageIndex = index;
                    updateGallery(currentImageIndex);
                });
            });
        });

        // Vehicle Reserve Button Logic
        const reserveButtons = document.querySelectorAll('.vehicle-reserve-btn');

        reserveButtons.forEach((button) => {
            button.addEventListener('click', (e) => {
                e.stopPropagation();

                // Get vehicle ID from button
                const vehicleId = button.getAttribute('data-vehicle-id');

                // Select vehicle in form
                document.getElementById('vehicle_id').value = vehicleId;

                // Scroll to reservation form
                document.querySelector('#reservation').scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            });
        });

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Date validation
        document.getElementById('start_date').addEventListener('change', function() {
            document.getElementById('end_date').min = this.value;
        });
    </script>
</body>
</html>
