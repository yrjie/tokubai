// 商品データ
const products = [
    {
        id: 1,
        name: "高品質Tシャツ",
        originalPrice: 1500,
        salePrice: 298,
        image: "images/product1.jpg",
        category: "衣類",
        description: "綿100%の高品質Tシャツ。着心地抜群！"
    },
    {
        id: 2,
        name: "スマートフォンケース",
        originalPrice: 800,
        salePrice: 198,
        image: "images/product2.jpg",
        category: "アクセサリー",
        description: "衝撃に強い高品質ケース"
    },
    {
        id: 3,
        name: "ワイヤレスイヤホン",
        originalPrice: 3000,
        salePrice: 598,
        image: "images/product3.jpg",
        category: "電化製品",
        description: "高音質ワイヤレスイヤホン"
    },
    {
        id: 4,
        name: "USB充電器",
        originalPrice: 1200,
        salePrice: 298,
        image: "images/product4.jpg",
        category: "電化製品",
        description: "急速充電対応USB充電器"
    },
    {
        id: 5,
        name: "キッチン用品セット",
        originalPrice: 2500,
        salePrice: 498,
        image: "images/product5.jpg",
        category: "生活用品",
        description: "調理に便利なキッチン用品セット"
    },
    {
        id: 6,
        name: "運動靴",
        originalPrice: 5000,
        salePrice: 998,
        image: "images/product6.jpg",
        category: "靴",
        description: "軽量で快適な運動靴"
    }
];

// カートの状態管理
let cart = JSON.parse(localStorage.getItem('cart')) || [];

// DOM読み込み完了後に実行
document.addEventListener('DOMContentLoaded', function() {
    loadProducts();
    updateCartCount();
    setupEventListeners();
    showPriceComparison();
});

// 商品一覧を読み込む
function loadProducts() {
    const container = document.getElementById('products-container');
    if (!container) return;

    container.innerHTML = products.map(product => `
        <div class="sale-item">
            <div class="sale-badge">${getDiscountPercentage(product)}%OFF</div>
            <img src="${product.image}" alt="${product.name}" class="product-image" onerror="this.src='images/test1.jpg'">
            <h3>${product.name}</h3>
            <p class="product-description">${product.description}</p>
            <div class="price-container">
                <span class="original-price">¥${product.originalPrice.toLocaleString()}</span>
                <span class="sale-price">¥${product.salePrice.toLocaleString()}</span>
            </div>
            <button class="add-to-cart" data-id="${product.id}">カートに追加</button>
        </div>
    `).join('');
}

// 割引率を計算
function getDiscountPercentage(product) {
    return Math.round(((product.originalPrice - product.salePrice) / product.originalPrice) * 100);
}

// イベントリスナーを設定
function setupEventListeners() {
    // カートに追加ボタンのイベント
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('add-to-cart')) {
            const productId = parseInt(e.target.dataset.id);
            addToCart(productId);
        }
    });

    // スムーススクロール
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
}

// カートに商品を追加
function addToCart(productId) {
    const product = products.find(p => p.id === productId);
    if (!product) return;

    const existingItem = cart.find(item => item.id === productId);
    
    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({
            id: product.id,
            name: product.name,
            price: product.salePrice,
            quantity: 1
        });
    }

    // ローカルストレージに保存
    localStorage.setItem('cart', JSON.stringify(cart));
    
    // カートカウントを更新
    updateCartCount();
    
    // 成功メッセージを表示
    showNotification(`${product.name}をカートに追加しました！`);
}

// カートカウントを更新
function updateCartCount() {
    const cartCount = document.getElementById('cart-count');
    if (cartCount) {
        const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
        cartCount.textContent = totalItems;
    }
}

// 通知を表示
function showNotification(message) {
    // 既存の通知を削除
    const existingNotification = document.querySelector('.notification');
    if (existingNotification) {
        existingNotification.remove();
    }

    // 新しい通知を作成
    const notification = document.createElement('div');
    notification.className = 'notification';
    notification.innerHTML = `
        <div class="notification-content">
            <span>${message}</span>
            <button class="notification-close">&times;</button>
        </div>
    `;

    // スタイルを追加
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: linear-gradient(135deg, #4CAF50, #45a049);
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        z-index: 10000;
        animation: slideInRight 0.3s ease-out;
        max-width: 300px;
    `;

    // アニメーション用のCSSを追加
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        .notification-content {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .notification-close {
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            padding: 0;
            margin-left: auto;
        }
    `;
    document.head.appendChild(style);

    document.body.appendChild(notification);

    // 閉じるボタンのイベント
    notification.querySelector('.notification-close').addEventListener('click', () => {
        notification.remove();
    });

    // 3秒後に自動で閉じる
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 3000);
}

// 価格比較を表示
function showPriceComparison() {
    // 価格比較のアニメーション
    const comparisonItems = document.querySelectorAll('.comparison-item');
    comparisonItems.forEach((item, index) => {
        setTimeout(() => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(20px)';
            item.style.transition = 'all 0.6s ease-out';
            
            setTimeout(() => {
                item.style.opacity = '1';
                item.style.transform = 'translateY(0)';
            }, 100);
        }, index * 200);
    });
}

// 特売商品の強調表示
function highlightSaleItems() {
    const saleItems = document.querySelectorAll('.sale-item');
    saleItems.forEach(item => {
        const badge = item.querySelector('.sale-badge');
        if (badge && badge.textContent.includes('80%')) {
            item.style.border = '3px solid #ff4757';
            item.style.boxShadow = '0 8px 25px rgba(255, 71, 87, 0.3)';
        }
    });
}

// ページ読み込み時に特売商品を強調
document.addEventListener('DOMContentLoaded', highlightSaleItems);

// 価格フォーマット関数
function formatPrice(price) {
    return `¥${price.toLocaleString()}`;
}

// 割引計算関数
function calculateDiscount(originalPrice, salePrice) {
    return Math.round(((originalPrice - salePrice) / originalPrice) * 100);
}

// 総額計算関数
function calculateTotal() {
    return cart.reduce((total, item) => total + (item.price * item.quantity), 0);
}

// 商品検索機能
function searchProducts(query) {
    const filteredProducts = products.filter(product => 
        product.name.toLowerCase().includes(query.toLowerCase()) ||
        product.category.toLowerCase().includes(query.toLowerCase())
    );
    return filteredProducts;
}

// カテゴリ別フィルタリング
function filterByCategory(category) {
    if (category === 'all') {
        loadProducts();
    } else {
        const filteredProducts = products.filter(product => product.category === category);
        // フィルタリングされた商品を表示する処理
    }
}

// 価格帯フィルタリング
function filterByPriceRange(minPrice, maxPrice) {
    const filteredProducts = products.filter(product => 
        product.salePrice >= minPrice && product.salePrice <= maxPrice
    );
    return filteredProducts;
}

// 人気商品の表示
function showPopularProducts() {
    const popularProducts = products.slice(0, 3); // 最初の3商品を人気商品として表示
    return popularProducts;
}

// 新着商品の表示
function showNewProducts() {
    const newProducts = products.slice(-3); // 最後の3商品を新着商品として表示
    return newProducts;
}

// 在庫状況の確認
function checkStock(productId) {
    // 実際の実装では、サーバーから在庫情報を取得
    return Math.random() > 0.1; // 90%の確率で在庫あり
}

// 配送料計算
function calculateShipping(totalAmount) {
    if (totalAmount >= 3000) {
        return 0; // 3000円以上で送料無料
    } else {
        return 500; // 通常送料
    }
}

// 税額計算
function calculateTax(amount) {
    return Math.round(amount * 0.1); // 10%の消費税
} 