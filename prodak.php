<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Unggulan</title>
    <?php include "nav.php"?>
    <style> 
        /* Products Section */
        .products {
            padding: 100px 0;
            background: linear-gradient(135deg, rgba(233, 30, 99, 0.9) 0%, rgba(156, 39, 176, 0.9) 50%, rgba(103, 58, 183, 0.9) 100%),
                        url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><rect width="1000" height="1000" fill="%23f8f9fa"/><circle cx="200" cy="200" r="3" fill="%23e91e63" opacity="0.3"/><circle cx="800" cy="300" r="2" fill="%239c27b0" opacity="0.4"/><circle cx="300" cy="700" r="4" fill="%23673ab7" opacity="0.2"/><circle cx="700" cy="800" r="3" fill="%23e91e63" opacity="0.3"/><circle cx="500" cy="400" r="2" fill="%239c27b0" opacity="0.5"/></svg>');
        }

        .products .section-title {
            color: #ffffff;
            text-align: center;
            font-size: 40px;
            margin-bottom: 0;
        }

        .products .section-title::after {
            content: '';
            display: block;
            width: 100px;
            height: 4px;
            background: linear-gradient(45deg, #f093fb 0%, #f5576c 100%);
            margin: 20px auto;
            border-radius: 2px;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-top: 4rem;
            padding: 0 12px;
        }

        .product-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.2);
        }

        .product-image {
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background-color: #f8f9fa;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-info {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .product-info h3 {
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: 600;
        }

        .product-info p {
            color: #666;
            margin-bottom: 1rem;
            flex-grow: 1;
            line-height: 1.5;
        }

        .price {
            font-size: 1.5rem;
            font-weight: bold;
            color: #e73c7e;
            margin-bottom: 1rem;
        }

        /* WhatsApp Button Styling */
        .whatsapp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #25d366 0%, #128c7e 100%);
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(37, 211, 102, 0.3);
            position: relative;
            overflow: hidden;
            text-align: center;
        }

        .whatsapp-btn:hover {
            background: linear-gradient(135deg, #128c7e 0%, #25d366 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37, 211, 102, 0.4);
            text-decoration: none;
            color: white;
        }

        .whatsapp-btn:before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .whatsapp-btn:hover:before {
            left: 100%;
        }

        .whatsapp-btn:active {
            transform: translateY(0);
        }

        .whatsapp-btn::after {
            content: '📱';
            margin-left: 8px;
            font-size: 16px;
        }

        /* Animation classes */
        .fade-in {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.6s ease forwards;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Stagger animation delay for cards */
        .product-card:nth-child(1) { animation-delay: 0.1s; }
        .product-card:nth-child(2) { animation-delay: 0.2s; }
        .product-card:nth-child(3) { animation-delay: 0.3s; }
        .product-card:nth-child(4) { animation-delay: 0.4s; }
        .product-card:nth-child(5) { animation-delay: 0.5s; }
        .product-card:nth-child(6) { animation-delay: 0.6s; }
        .product-card:nth-child(7) { animation-delay: 0.7s; }
        .product-card:nth-child(8) { animation-delay: 0.8s; }
        .product-card:nth-child(9) { animation-delay: 0.9s; }
        .product-card:nth-child(10) { animation-delay: 1.0s; }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .products {
                padding: 60px 0;
            }

            .products .section-title {
                font-size: 32px;
            }

            .product-grid {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 1.5rem;
                padding: 0 8px;
                margin-top: 2rem;
            }
            
            .product-info {
                padding: 1.2rem;
            }
            
            .whatsapp-btn {
                padding: 10px 16px;
                font-size: 13px;
            }
        }

        @media (max-width: 480px) {
            .product-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .products .section-title {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
    <!-- Products Section -->
    <section id="products" class="products">
        <div class="container">
            <h2 class="section-title fade-in">Koleksi Unggulan</h2>
            <div class="product-grid">
                <div class="product-card fade-in">
                    <div class="product-image">
                        <img src="kemeja.jpg" alt="Kemeja Kasual">
                    </div>
                    <div class="product-info">
                        <h3>Kemeja Kasual</h3>
                        <p>Kemeja berkualitas tinggi dengan desain modern yang cocok untuk berbagai acara kasual maupun semi formal.</p>
                        <div class="price">Rp 299.000</div>
                        <a href="https://wa.me/812-3417-1908" class="whatsapp-btn">Beli Sekarang</a>
                    </div>
                </div>

                <div class="product-card fade-in">
                    <div class="product-image">
                        <img src="dress.jpg" alt="Dress Wedding Elegant">
                    </div>
                    <div class="product-info">
                        <h3>Dress Wedding Elegant</h3>
                        <p>Dress Wedding dengan potongan elegan yang memberikan kesan mewah dan anggun untuk berbagai acara wedding.</p>
                        <div class="price">Rp 25.000.000</div>
                        <a href="https://wa.me/812-3417-1908" class="whatsapp-btn">Beli Sekarang</a>
                    </div>
                </div>

                <div class="product-card fade-in">
                    <div class="product-image">
                        <img src="celana jeans.jpg" alt="Celana Jeans">
                    </div>
                    <div class="product-info">
                        <h3>Celana Jeans</h3>
                        <p>Jeans premium dengan bahan berkualitas tinggi yang memberikan kenyamanan maksimal sepanjang hari.</p>
                        <div class="price">Rp 289.000</div>
                        <a href="https://wa.me/812-3417-1908" class="whatsapp-btn">Beli Sekarang</a>
                    </div>
                </div>

                <div class="product-card fade-in">
                    <div class="product-image">
                        <img src="jacket.jpg" alt="Jaket Trendy">
                    </div>
                    <div class="product-info">
                        <h3>Jaket Trendy</h3>
                        <p>Jaket dengan desain kontemporer yang memberikan perlindungan dan gaya dalam satu paket yang sempurna.</p>
                        <div class="price">Rp 230.000</div>
                        <a href="https://wa.me/812-3417-1908" class="whatsapp-btn">Beli Sekarang</a>
                    </div>
                </div>

                <div class="product-card fade-in">
                    <div class="product-image">
                        <img src="blouse chic.jpg" alt="Blouse Chic">
                    </div>
                    <div class="product-info">
                        <h3>Blouse Chic</h3>
                        <p>Blouse dengan detail yang menawan, cocok dipadukan dengan berbagai bottom untuk tampilan yang sempurna.</p>
                        <div class="price">Rp 250.000</div>
                        <a href="https://wa.me/812-3417-1908" class="whatsapp-btn">Beli Sekarang</a>
                    </div>
                </div>

                <div class="product-card fade-in">
                    <div class="product-image">
                        <img src="Kasual croptop.jpg" alt="Kasual Croptop">
                    </div>
                    <div class="product-info">
                        <h3>Kasual Croptop</h3>
                        <p>Kasual croptop adalah atasan pendek yang menampilkan bagian perut, dengan desain simpel dan nyaman. Cocok untuk tampilan santai dan stylish sehari-hari.</p>
                        <div class="price">Rp 150.000</div>
                        <a href="https://wa.me/812-3417-1908" class="whatsapp-btn">Beli Sekarang</a>
                    </div>
                </div>

                <div class="product-card fade-in">
                    <div class="product-image">
                        <img src="Mini dress.jpg" alt="Mini Dress">
                    </div>
                    <div class="product-info">
                        <h3>Mini Dress</h3>
                        <p>Mini dress adalah gaun pendek dengan panjang di atas lutut yang memberikan tampilan feminin, modis, dan lebih santai.</p>
                        <div class="price">Rp 250.000</div>
                        <a href="https://wa.me/812-3417-1908" class="whatsapp-btn">Beli Sekarang</a>
                    </div>
                </div>

                <div class="product-card fade-in">
                    <div class="product-image">
                        <img src="Rok mini.jpg" alt="Rok Mini">
                    </div>
                    <div class="product-info">
                        <h3>Rok Mini</h3>
                        <p>Rok mini adalah rok pendek di atas lutut yang memberi kesan modis, feminin, dan kasual. Cocok untuk gaya santai hingga semi-formal.</p>
                        <div class="price">Rp 189.000</div>
                        <a href="https://wa.me/812-3417-1908" class="whatsapp-btn">Beli Sekarang</a>
                    </div>
                </div>

                <div class="product-card fade-in">
                    <div class="product-image">
                        <img src="Casual office.jpg" alt="Casual Office">
                    </div>
                    <div class="product-info">
                        <h3>Casual Office</h3>
                        <p>Casual office adalah gaya berpakaian santai namun tetap rapi dan profesional, cocok untuk lingkungan kerja yang tidak terlalu formal.</p>
                        <div class="price">Rp 650.000</div>
                        <a href="https://wa.me/812-3417-1908" class="whatsapp-btn">Beli Sekarang</a>
                    </div>
                </div>

                <div class="product-card fade-in">
                    <div class="product-image">
                        <img src="celana pendek.jpg" alt="Celana Pendek">
                    </div>
                    <div class="product-info">
                        <h3>Celana Pendek</h3>
                        <p>Celana pendek yang nyaman dengan bahan breathable, ideal untuk aktivitas santai dan olahraga ringan.</p>
                        <div class="price">Rp 189.000</div>
                        <a href="https://wa.me/812-3417-1908" class="whatsapp-btn">Beli Sekarang</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>
 <?php include "footer.php"?>
</html>