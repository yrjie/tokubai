<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>特売ショップ - 激安商品専門店</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@300;400;500;700&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="nav-container">
                <div class="nav-logo">
                    <h1>特売ショップ</h1>
                    <span class="subtitle">激安商品専門店</span>
                </div>
                <ul class="nav-menu">
                    <li><a href="#home">ホーム</a></li>
                    <li><a href="#products">商品一覧</a></li>
                    <li><a href="#sale">特売情報</a></li>
                    <li><a href="#about">会社概要</a></li>
                    <li><a href="#contact">お問い合わせ</a></li>
                </ul>
                <div class="nav-cart">
                    <a href="cart.php" class="cart-icon">🛒 <span id="cart-count">0</span></a>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <!-- ヒーローセクション -->
        <section class="hero">
            <div class="hero-content">
                <h2>驚きの低価格！</h2>
                <p class="hero-subtitle">通常価格の最大80%OFF</p>
                <div class="price-highlight">
                    <span class="original-price">¥2,000</span>
                    <span class="sale-price">¥398</span>
                    <span class="discount-badge">80%OFF</span>
                </div>
                <a href="#products" class="cta-button">今すぐ購入</a>
            </div>
        </section>

        <!-- 特売セクション -->
        <section id="sale" class="sale-section">
            <div class="container">
                <h2 class="section-title">🔥 限定特売中 🔥</h2>
                <div class="sale-grid">
                    <div class="sale-item">
                        <div class="sale-badge">限定</div>
                        <img src="images/product1.jpg" alt="商品1" class="product-image">
                        <h3>高品質Tシャツ</h3>
                        <div class="price-container">
                            <span class="original-price">¥1,500</span>
                            <span class="sale-price">¥298</span>
                        </div>
                        <button class="add-to-cart" data-id="1">カートに追加</button>
                    </div>
                    <div class="sale-item">
                        <div class="sale-badge">人気</div>
                        <img src="images/product2.jpg" alt="商品2" class="product-image">
                        <h3>スマートフォンケース</h3>
                        <div class="price-container">
                            <span class="original-price">¥800</span>
                            <span class="sale-price">¥198</span>
                        </div>
                        <button class="add-to-cart" data-id="2">カートに追加</button>
                    </div>
                    <div class="sale-item">
                        <div class="sale-badge">新着</div>
                        <img src="images/product3.jpg" alt="商品3" class="product-image">
                        <h3>ワイヤレスイヤホン</h3>
                        <div class="price-container">
                            <span class="original-price">¥3,000</span>
                            <span class="sale-price">¥598</span>
                        </div>
                        <button class="add-to-cart" data-id="3">カートに追加</button>
                    </div>
                </div>
            </div>
        </section>

        <!-- 商品一覧 -->
        <section id="products" class="products-section">
            <div class="container">
                <h2 class="section-title">商品一覧</h2>
                <div class="products-grid" id="products-container">
                    <!-- 商品はJavaScriptで動的に読み込まれます -->
                </div>
            </div>
        </section>

        <!-- 価格比較セクション -->
        <section class="price-comparison">
            <div class="container">
                <h2 class="section-title">他店との価格比較</h2>
                <div class="comparison-table">
                    <div class="comparison-item">
                        <h3>当店価格</h3>
                        <div class="price">¥298</div>
                        <div class="savings">お得！</div>
                    </div>
                    <div class="comparison-item">
                        <h3>他店価格</h3>
                        <div class="price">¥1,500</div>
                        <div class="savings">通常価格</div>
                    </div>
                    <div class="comparison-item">
                        <h3>節約額</h3>
                        <div class="price">¥1,202</div>
                        <div class="savings">80%OFF</div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>特売ショップ</h3>
                    <p>激安商品専門店</p>
                    <p>〒100-0001 東京都千代田区千代田1-1-1</p>
                </div>
                <div class="footer-section">
                    <h3>お客様サポート</h3>
                    <p>📞 0120-123-456</p>
                    <p>📧 info@tokubai.shop</p>
                </div>
                <div class="footer-section">
                    <h3>営業時間</h3>
                    <p>平日: 9:00-18:00</p>
                    <p>土日祝: 10:00-17:00</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 特売ショップ. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="js/main.js"></script>
</body>
</html> 