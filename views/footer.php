<footer class="main-footer">
        <div class="footer-container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <h2 class="footer-logo">JOKI<span>MLBB</span></h2>
                    <p>Layanan joki Mobile Legends terpercaya dengan proses instan dan keamanan akun 100% terjamin.</p>
                </div>

                <div class="footer-links">
                    <h4>Navigasi</h4>
                    <ul>
                        <li><a href="#hero">Home</a></li>
                        <li><a href="#services">Price List</a></li>
                        <li><a href="#order">Cara Order</a></li>
                    </ul>
                </div>

                <div class="footer-social">
                    <h4>Ikuti Kami</h4>
                    <div class="social-icons-footer">
                        <a href="#" class="fab fa-instagram"></a>
                        <a href="#" class="fab fa-tiktok"></a>
                        <a href="#" class="fab fa-whatsapp"></a>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; 2026 JOKIPRIME. All Rights Reserved.</p>
                <div class="footer-credit">Design by Fikri Ihsanul</div>
            </div>
        </div>
    </footer>

    <style>
        .main-footer {
            background: #2b2a33; /* Warna abu-abu gelap sesuai card */
            padding: 70px 20px 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            margin-top: 50px;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 50px;
        }

        .footer-logo {
            font-family: 'Orbitron', sans-serif;
            font-weight: 900;
            font-size: 1.5rem;
            letter-spacing: 2px;
            margin-bottom: 20px;
        }

        .footer-logo span {
            color: var(--primary); /* Warna kuning neon */
        }

        .footer-brand p {
            color: #8b949e;
            font-size: 0.9rem;
            line-height: 1.6;
            max-width: 300px;
        }

        .footer-links h4, .footer-social h4 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 25px;
            color: #fff;
        }

        .footer-links ul {
            list-style: none;
            padding: 0;
        }

        .footer-links ul li {
            margin-bottom: 12px;
        }

        .footer-links ul li a {
            color: #8b949e;
            text-decoration: none;
            font-size: 0.9rem;
            transition: 0.3s;
        }

        .footer-links ul li a:hover {
            color: var(--primary);
            padding-left: 5px;
        }

        .social-icons-footer {
            display: flex;
            gap: 15px;
        }

        .social-icons-footer a {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            text-decoration: none;
            transition: 0.3s;
        }

        .social-icons-footer a:hover {
            background: var(--primary);
            color: #000;
            transform: translateY(-5px);
        }

        .footer-bottom {
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .footer-bottom p {
            color: #444;
            font-size: 0.8rem;
            margin: 0;
        }

        .footer-credit {
            color: #444;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        @media (max-width: 768px) {
            .footer-bottom {
                justify-content: center;
                text-align: center;
            }
        }
    </style>