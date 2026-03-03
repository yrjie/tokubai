<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ショッピングカート - 特売ショップ</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        .cart-container {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 20px;
        }
        
        .cart-header {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .cart-header h1 {
            color: #333;
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .cart-empty {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .cart-empty h2 {
            color: #666;
            margin-bottom: 1rem;
        }
        
        .cart-empty p {
            color: #999;
            margin-bottom: 2rem;
        }
        
        .back-to-shop {
            display: inline-block;
            background: linear-gradient(135deg, #ff6b6b, #ff8e53);
            color: white;
            padding: 1rem 2rem;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .back-to-shop:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 107, 107, 0.4);
        }
        
        .cart-items {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .cart-item {
            display: grid;
            grid-template-columns: 100px 1fr auto auto auto;
            gap: 1rem;
            align-items: center;
            padding: 1.5rem;
            border-bottom: 1px solid #eee;
        }
        
        .cart-item:last-child {
            border-bottom: none;
        }
        
        .item-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
        }
        
        .item-details h3 {
            margin-bottom: 0.5rem;
            color: #333;
        }
        
        .item-price {
            font-weight: 700;
            color: #ff4757;
            font-size: 1.2rem;
        }
        
        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .quantity-btn {
            background: #f8f9fa;
            border: 1px solid #ddd;
            width: 30px;
            height: 30px;
            border-radius: 5px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }
        
        .quantity-btn:hover {
            background: #e9ecef;
        }
        
        .quantity-display {
            min-width: 40px;
            text-align: center;
            font-weight: 600;
        }
        
        .remove-btn {
            background: #ff4757;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
        }
        
        .remove-btn:hover {
            background: #e63946;
        }
        
        .cart-summary {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            padding: 2rem;
            margin-top: 2rem;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
        }
        
        .summary-row.total {
            border-top: 2px solid #eee;
            padding-top: 1rem;
            font-size: 1.3rem;
            font-weight: 700;
            color: #ff4757;
        }
        
        .checkout-btn {
            width: 100%;
            background: linear-gradient(135deg, #4CAF50, #45a049);
            color: white;
            border: none;
            padding: 1rem;
            border-radius: 10px;
            font-size: 1.2rem;
            font-weight: 700;
            cursor: pointer;
            margin-top: 1rem;
            transition: all 0.3s;
        }
        
        .checkout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.4);
        }
        
        .checkout-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        
        .savings-highlight {
            background: linear-gradient(135deg, #ff6b6b, #ff8e53);
            color: white;
            padding: 1rem;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 1rem;
        }
        
        .savings-highlight h3 {
            margin-bottom: 0.5rem;
        }
        
        .savings-amount {
            font-size: 1.5rem;
            font-weight: 700;
        }
        
        @media (max-width: 768px) {
            .cart-item {
                grid-template-columns: 80px 1fr;
                gap: 1rem;
            }
            
            .cart-item > *:nth-child(3),
            .cart-item > *:nth-child(4),
            .cart-item > *:nth-child(5) {
                grid-column: 1 / -1;
                justify-self: center;
            }
        }
    </style>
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
                    <li><a href="index.php">ホーム</a></li>
                    <li><a href="index.php#products">商品一覧</a></li>
                    <li><a href="index.php#sale">特売情報</a></li>
                    <li><a href="#about">会社概要</a></li>
                    <li><a href="#contact">お問い合わせ</a></li>
                </ul>
                <div class="nav-cart">
                    <a href="cart.php" class="cart-icon">🛒 <span id="cart-count">0</span></a>
                </div>
            </div>
        </nav>
    </header>

    <main class="cart-container">
        <div class="cart-header">
            <h1>🛒 ショッピングカート</h1>
            <p>お客様が選択された商品をご確認ください</p>
        </div>

        <div id="cart-content">
            <!-- カートの内容はJavaScriptで動的に生成されます -->
        </div>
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
    <script>
        // カートページ専用のJavaScript
        document.addEventListener('DOMContentLoaded', function() {
            loadCartContent();
            updateCartCount();
        });

        function loadCartContent() {
            const cartContent = document.getElementById('cart-content');
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            
            if (cart.length === 0) {
                cartContent.innerHTML = `
                    <div class="cart-empty">
                        <h2>カートが空です</h2>
                        <p>商品を追加してからお戻りください</p>
                        <a href="index.php" class="back-to-shop">商品一覧に戻る</a>
                    </div>
                `;
                return;
            }

            let totalOriginal = 0;
            let totalSale = 0;
            let totalSavings = 0;

            const cartItemsHTML = cart.map(item => {
                const originalPrice = products.find(p => p.id === item.id)?.originalPrice || item.price;
                const itemTotal = item.price * item.quantity;
                const itemOriginalTotal = originalPrice * item.quantity;
                const itemSavings = itemOriginalTotal - itemTotal;
                
                totalOriginal += itemOriginalTotal;
                totalSale += itemTotal;
                totalSavings += itemSavings;

                return `
                    <div class="cart-item" data-id="${item.id}">
                        <img src="${products.find(p => p.id === item.id)?.image || 'images/test1.jpg'}" 
                             alt="${item.name}" class="item-image" 
                             onerror="this.src='images/test1.jpg'">
                        <div class="item-details">
                            <h3>${item.name}</h3>
                            <div class="item-price">¥${item.price.toLocaleString()}</div>
                        </div>
                        <div class="quantity-controls">
                            <button class="quantity-btn" onclick="updateQuantity(${item.id}, -1)">-</button>
                            <span class="quantity-display">${item.quantity}</span>
                            <button class="quantity-btn" onclick="updateQuantity(${item.id}, 1)">+</button>
                        </div>
                        <div class="item-total">¥${itemTotal.toLocaleString()}</div>
                        <button class="remove-btn" onclick="removeFromCart(${item.id})">削除</button>
                    </div>
                `;
            }).join('');

            const shipping = totalSale >= 3000 ? 0 : 500;
            const tax = Math.round(totalSale * 0.1);
            const finalTotal = totalSale + shipping + tax;

            cartContent.innerHTML = `
                <div class="cart-items">
                    ${cartItemsHTML}
                </div>
                
                <div class="savings-highlight">
                    <h3>🎉 お得な購入です！</h3>
                    <div class="savings-amount">¥${totalSavings.toLocaleString()} お得</div>
                    <p>通常価格より ${Math.round((totalSavings / totalOriginal) * 100)}% お得です</p>
                </div>
                
                <div class="cart-summary">
                    <div class="summary-row">
                        <span>商品小計:</span>
                        <span>¥${totalSale.toLocaleString()}</span>
                    </div>
                    <div class="summary-row">
                        <span>送料:</span>
                        <span>${shipping === 0 ? '無料' : '¥' + shipping.toLocaleString()}</span>
                    </div>
                    <div class="summary-row">
                        <span>消費税:</span>
                        <span>¥${tax.toLocaleString()}</span>
                    </div>
                    <div class="summary-row total">
                        <span>合計:</span>
                        <span>¥${finalTotal.toLocaleString()}</span>
                    </div>
                    
                    <button class="checkout-btn" onclick="proceedToCheckout()">
                        レジに進む (¥${finalTotal.toLocaleString()})
                    </button>
                </div>
            `;
        }

        function updateQuantity(productId, change) {
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            const item = cart.find(item => item.id === productId);
            
            if (item) {
                item.quantity += change;
                
                if (item.quantity <= 0) {
                    removeFromCart(productId);
                } else {
                    localStorage.setItem('cart', JSON.stringify(cart));
                    loadCartContent();
                    updateCartCount();
                }
            }
        }

        function removeFromCart(productId) {
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            cart = cart.filter(item => item.id !== productId);
            localStorage.setItem('cart', JSON.stringify(cart));
            loadCartContent();
            updateCartCount();
        }

        function proceedToCheckout() {
            alert('レジ機能は実装予定です。\n現在はデモバージョンのため、実際の購入はできません。');
        }
    </script>
</body>
</html> 