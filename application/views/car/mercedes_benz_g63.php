<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/templatemo-noir-fashion.css'); ?>">
    <title>Mercedes-Benz G63 AMG - Avora Rentals</title>
    <style>
        /* Car Details Specific Styles */
        .car-details {
            padding: 150px 50px 100px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .car-details-hero {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 60px;
            margin-bottom: 80px;
        }

        .car-gallery {
            position: relative;
        }

        .main-image {
            width: 100%;
            height: 500px;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 20px;
            border: 1px solid rgba(220, 0, 0, 0.2);
            box-shadow: 0 0 40px rgba(220, 0, 0, 0.2);
        }

        .main-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .thumbnail-gallery {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }

        .thumbnail {
            height: 100px;
            border-radius: 8px;
            overflow: hidden;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }

        .thumbnail:hover,
        .thumbnail.active {
            border-color: var(--accent);
            box-shadow: 0 0 15px rgba(220, 0, 0, 0.4);
        }

        .thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .car-info {
            background: linear-gradient(135deg, #1a1a1a, #0a0a0a);
            padding: 40px;
            border-radius: 12px;
            border: 1px solid rgba(220, 0, 0, 0.2);
        }

        .car-badge {
            display: inline-block;
            padding: 6px 16px;
            background: var(--accent);
            color: white;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 20px;
            border-radius: 3px;
        }

        .car-name {
            font-size: 42px;
            font-weight: 900;
            margin-bottom: 15px;
            letter-spacing: -2px;
        }

        .car-tagline {
            color: var(--text-muted);
            font-size: 18px;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .pricing-section {
            background: rgba(220, 0, 0, 0.05);
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 30px;
            border: 1px solid rgba(220, 0, 0, 0.2);
        }

        .price-options {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }

        .price-option {
            text-align: center;
            padding: 15px;
            background: rgba(0, 0, 0, 0.3);
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .price-option:hover,
        .price-option.active {
            border-color: var(--accent);
            background: rgba(220, 0, 0, 0.1);
        }

        .price-label {
            font-size: 12px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .price-amount {
            font-size: 24px;
            font-weight: 700;
            color: var(--accent);
        }

        .price-unit {
            font-size: 12px;
            color: var(--text-muted);
        }

        .specs-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .spec-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            background: rgba(220, 0, 0, 0.05);
            border-radius: 6px;
        }

        .spec-icon {
            font-size: 20px;
        }

        .spec-content h4 {
            font-size: 12px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 3px;
        }

        .spec-content p {
            font-size: 16px;
            font-weight: 600;
        }

        .cta-buttons {
            display: flex;
            gap: 15px;
            flex-direction: column;
        }

        .reserve-btn {
            width: 100%;
            padding: 18px;
            background: var(--accent);
            color: white;
            border: none;
            font-size: 16px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px;
            cursor: pointer;
            transition: all 0.3s ease;
            border-radius: 4px;
            text-align: center;
            text-decoration: none;
            display: block;
        }

        .reserve-btn:hover {
            background: var(--accent-hover);
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(220, 0, 0, 0.5);
        }

        .whatsapp-btn {
            background: #25D366;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .whatsapp-btn:hover {
            background: #20BA5A;
        }

        .features-section {
            margin-top: 80px;
        }

        .features-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .features-header h2 {
            font-size: 36px;
            margin-bottom: 15px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-bottom: 60px;
        }

        .feature-card {
            padding: 30px;
            background: linear-gradient(135deg, #1a1a1a, #0a0a0a);
            border: 1px solid rgba(220, 0, 0, 0.2);
            border-radius: 10px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            border-color: var(--accent);
            box-shadow: 0 10px 30px rgba(220, 0, 0, 0.3);
        }

        .feature-card-icon {
            font-size: 40px;
            margin-bottom: 20px;
        }

        .feature-card h3 {
            font-size: 18px;
            margin-bottom: 10px;
        }

        .feature-card p {
            color: var(--text-muted);
            line-height: 1.6;
            font-size: 14px;
        }

        .rental-terms {
            background: rgba(220, 0, 0, 0.05);
            padding: 40px;
            border-radius: 10px;
            border-left: 4px solid var(--accent);
        }

        .rental-terms h3 {
            font-size: 24px;
            margin-bottom: 25px;
        }

        .rental-terms dl {
            margin: 0;
        }

        .rental-terms dt {
            color: var(--accent);
            font-weight: 600;
            margin-top: 20px;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .rental-terms dt:first-child {
            margin-top: 0;
        }

        .rental-terms dd {
            margin: 8px 0 0 0;
            color: var(--text-muted);
            line-height: 1.8;
        }

        @media (max-width: 1024px) {
            .car-details {
                padding: 120px 20px 60px;
            }

            .car-details-hero {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .price-options {
                grid-template-columns: 1fr;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .specs-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<!-- Car Details Section -->
<section class="car-details">
    <div class="car-details-hero">
        <!-- Gallery -->
        <div class="car-gallery">
            <div class="main-image" id="mainImage">
                <img src="<?= base_url('assets/images/Mercedes-BenzG63-AMG01.png') ?>" alt="Mercedes-Benz G63 AMG">
            </div>
            <div class="thumbnail-gallery">
                <div class="thumbnail active" onclick="changeImage('<?= base_url('assets/images/Mercedes-BenzG63-AMG01.png') ?>', this)">
                    <img src="<?= base_url('assets/images/Mercedes-BenzG63-AMG01.png') ?>" alt="G63 View 1">
                </div>
                <div class="thumbnail" onclick="changeImage('<?= base_url('assets/images/Mercedes-BenzG63-AMG02.jpg') ?>', this)">
                    <img src="<?= base_url('assets/images/Mercedes-BenzG63-AMG02.jpg') ?>" alt="G63 View 2">
                </div>
                <div class="thumbnail" onclick="changeImage('<?= base_url('assets/images/Mercedes-BenzG63-AMG03.jpg') ?>', this)">
                    <img src="<?= base_url('assets/images/Mercedes-BenzG63-AMG03.jpg') ?>" alt="G63 View 3">
                </div>
                <div class="thumbnail" onclick="changeImage('<?= base_url('assets/images/Mercedes-BenzG63-AMG01.png') ?>', this)">
                    <img src="<?= base_url('assets/images/Mercedes-BenzG63-AMG01.png') ?>" alt="G63 View 4">
                </div>
            </div>
        </div>

        <!-- Info Panel -->
        <div class="car-info">
            <span class="car-badge">Available Now</span>
            <h1 class="car-name">Mercedes-Benz G63 AMG</h1>
            <p class="car-tagline">Unmistakable. Unmatched. Uncompromised. Command Dubai's streets in legendary AMG style.</p>

            <!-- Pricing -->
            <div class="pricing-section">
                <div class="price-options">
                    <div class="price-option active">
                        <div class="price-label">Daily</div>
                        <div class="price-amount">AED 2,500</div>
                        <div class="price-unit">/day</div>
                    </div>
                    <div class="price-option">
                        <div class="price-label">Weekly</div>
                        <div class="price-amount">AED 15,000</div>
                        <div class="price-unit">/week</div>
                    </div>
                    <div class="price-option">
                        <div class="price-label">Monthly</div>
                        <div class="price-amount">AED 50,000</div>
                        <div class="price-unit">/month</div>
                    </div>
                </div>
                <p style="color: var(--text-muted); font-size: 12px; text-align: center;">*Prices include standard mileage & comprehensive insurance</p>
            </div>

            <!-- Specs -->
            <div class="specs-grid">
                <div class="spec-item">
                    <div class="spec-icon">⚡</div>
                    <div class="spec-content">
                        <h4>Engine</h4>
                        <p>4.0L V8 Biturbo</p>
                    </div>
                </div>
                <div class="spec-item">
                    <div class="spec-icon">🚀</div>
                    <div class="spec-content">
                        <h4>Power</h4>
                        <p>577 HP</p>
                    </div>
                </div>
                <div class="spec-item">
                    <div class="spec-icon">⏱️</div>
                    <div class="spec-content">
                        <h4>0-100 km/h</h4>
                        <p>4.5 seconds</p>
                    </div>
                </div>
                <div class="spec-item">
                    <div class="spec-icon">👥</div>
                    <div class="spec-content">
                        <h4>Seats</h4>
                        <p>5 Passengers</p>
                    </div>
                </div>
                <div class="spec-item">
                    <div class="spec-icon">⚙️</div>
                    <div class="spec-content">
                        <h4>Transmission</h4>
                        <p>9-Speed Auto</p>
                    </div>
                </div>
                <div class="spec-item">
                    <div class="spec-icon">🎨</div>
                    <div class="spec-content">
                        <h4>Color</h4>
                        <p>Obsidian Black</p>
                    </div>
                </div>
            </div>

            <!-- CTA Buttons -->
            <div class="cta-buttons">
                <a href="#booking" class="reserve-btn">Reserve Now</a>
                <a href="https://wa.me/971564225868?text=I'm interested in the G63 AMG" class="reserve-btn whatsapp-btn" target="_blank">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                    WhatsApp Inquiry
                </a>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="features-section">
        <div class="features-header">
            <h2>Why Choose the G63 AMG?</h2>
            <p class="section-subtitle">Power meets luxury in Dubai's ultimate SUV</p>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-card-icon">👑</div>
                <h3>Iconic Presence</h3>
                <p>The G-Wagon's unmistakable silhouette commands respect wherever you go in Dubai.</p>
            </div>
            <div class="feature-card">
                <div class="feature-card-icon">⚡</div>
                <h3>AMG Performance</h3>
                <p>577 HP V8 Biturbo engine delivers supercar acceleration in an SUV package.</p>
            </div>
            <div class="feature-card">
                <div class="feature-card-icon">✨</div>
                <h3>Handcrafted Luxury</h3>
                <p>Premium Nappa leather, ambient lighting, and cutting-edge technology throughout.</p>
            </div>
            <div class="feature-card">
                <div class="feature-card-icon">🛡️</div>
                <h3>Premium Insurance</h3>
                <p>Comprehensive coverage included with every rental for your peace of mind.</p>
            </div>
            <div class="feature-card">
                <div class="feature-card-icon">🚗</div>
                <h3>VIP Delivery</h3>
                <p>Complimentary delivery to your hotel, airport, or residence in Dubai.</p>
            </div>
            <div class="feature-card">
                <div class="feature-card-icon">📞</div>
                <h3>24/7 Concierge</h3>
                <p>Round-the-clock support via WhatsApp and phone for any assistance you need.</p>
            </div>
        </div>

        <!-- Rental Terms -->
        <div class="rental-terms">
            <h3>Rental Requirements & Terms</h3>
            <dl>
                <dt>Required Documents</dt>
                <dd>Valid passport or Emirates ID, driver's license (international permit if applicable), and credit card for security deposit.</dd>
                
                <dt>Security Deposit</dt>
                <dd>Refundable deposit held on credit card. Released after RTA clearance of any fines or tolls (standard processing time 21-30 days).</dd>
                
                <dt>Insurance Coverage</dt>
                <dd>Comprehensive basic insurance included. Premium coverage with reduced excess available upon request.</dd>
                
                <dt>Mileage Allowance</dt>
                <dd>250 km per day included. Additional mileage available at AED 3/km.</dd>
                
                <dt>Minimum Age</dt>
                <dd>Driver must be minimum 25 years old with valid license held for at least 2 years.</dd>
                
                <dt>Additional Driver</dt>
                <dd>Available for AED 150. Must meet age and license requirements.</dd>
                
                <dt>Cancellation Policy</dt>
                <dd>Free cancellation up to 24 hours before pickup. Same-day cancellations subject to fees.</dd>
                
                <dt>Fuel Policy</dt>
                <dd>Vehicle delivered with full tank. Please return with full tank or refueling charges apply.</dd>
            </dl>
        </div>
    </div>
</section>

<script>
    // Image Gallery
    function changeImage(src, thumbnail) {
        document.querySelector('#mainImage img').src = src;
        document.querySelectorAll('.thumbnail').forEach(t => t.classList.remove('active'));
        thumbnail.classList.add('active');
    }

    // Price Option Selection
    document.querySelectorAll('.price-option').forEach(option => {
        option.addEventListener('click', function() {
            document.querySelectorAll('.price-option').forEach(o => o.classList.remove('active'));
            this.classList.add('active');
        });
    });
</script>

<script src="<?php base_url('assets/js/templatemo-noir-scripts.js'); ?>"></script>


</body>
</html>