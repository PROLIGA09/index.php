<?php
// Hydroline - Premium Online Do'kon (Asosiy fayl)
// Barcha asosiy funksiyalar shu yerda

session_start();
ob_start();

// === KONFIGURATSIYA ===
$db_file = "database.json";
$upload_dir = "uploads/products/";

// === TELEGRAM BOT ===
define('BOT_TOKEN', '8559926047:AAGGWLpFivhEPKwvJ7wYarkvL-tzA6rjx2o');
define('ADMIN_CHAT_ID', '368580954');

// Papkalarni yaratish
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// === MA'LUMOTLAR BAZASINI ISHGA TUSHIRISH ===
function initDatabase() {
    global $db_file;
    
    if (!file_exists($db_file)) {
        $initial_data = [
            'users' => [
                'admin' => [
                    'password' => '',
                    'email' => 'pproligaa@gmail.com',
                    'name' => 'Shoxrux',
                    'phone' => '990414959',
                    'role' => 'admin',
                    'loyalty_points' => 1000,
                    'created_at' => date('Y-m-d H:i:s'),
                    'notifications' => true,
                    'addresses' => [
                        [
                            'id' => 'addr1',
                            'name' => 'Uy',
                            'region' => 'Toshkent',
                            'district' => 'Mirzo Ulug\'bek',
                            'full_address' => 'Navoiy ko\'chasi 123',
                            'latitude' => 41.311081,
                            'longitude' => 69.240562,
                            'is_default' => true
                        ]
                    ]
                ]
            ],
            'products' => [
                [
                    'id' => 'prod1',
                    'name' => 'Smart Mixer Professional',
                    'category' => 'RAKOVINA UCHUN',
                    'price' => 299.99,
                    'cost_price' => 200.00,
                    'profit' => 99.99,
                    'profit_percentage' => 49.99,
                    'old_price' => 349.99,
                    'discount' => 15,
                    'rating' => 4.5,
                    'description' => 'Kuchli professional smart mixer. 5 yil kafolat. 1200W quvvat, 8 tezlik.',
                    'image' => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80',
                    'specs' => ['Quvvat: 1200W', 'Tezlik: 8', 'Kafolat: 5 yil', 'Rang: Oq', 'Vazn: 3.5kg'],
                    'in_stock' => true,
                    'created_at' => '2024-01-15',
                    'views' => 245,
                    'purchases' => 42,
                    'bonus' => 10
                ],
                [
                    'id' => 'prod2',
                    'name' => 'Premium Headphones Pro',
                    'category' => 'DUSH UCHUN',
                    'price' => 199.99,
                    'cost_price' => 120.00,
                    'profit' => 79.99,
                    'profit_percentage' => 66.66,
                    'old_price' => 249.99,
                    'discount' => 20,
                    'rating' => 4.8,
                    'description' => 'Noise cancelling premium headphones with 30h battery life.',
                    'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80',
                    'specs' => ['Bluetooth 5.0', 'Battery: 30h', 'Noise Cancelling', 'Microphone: Yes'],
                    'in_stock' => true,
                    'created_at' => '2024-01-14',
                    'views' => 189,
                    'purchases' => 31,
                    'bonus' => 15
                ]
            ],
            'categories' => [
                'Barcha kategoriyalar',
                'RAKOVINA UCHUN',
                'DUSH UCHUN', 
                'OSHXONA UCHUN',
                'RAKOVINA',
                'AKSESSUARLAR'
            ],
            'orders' => [],
            'regions' => [
                'Toshkent' => [
                    'Bektemir', 'Mirobod', 'Mirzo Ulugʻbek', 'Olmazor', 'Sergeli', 
                    'Uchtepa', 'Yashnobod', 'Yunusobod', 'Chilonzor', 'Shayxontohur', 
                    'Yakkasaroy', 'Yangihayot'
                ],
                'Samarqand' => [
                    'Samarqand shahar', 'Urgut', 'Kattaqoʻrgʻon', 'Payariq', 'Narpay',
                    'Oqdaryo', 'Pastdargʻom', 'Toyloq', 'Bulungʻur', 'Jomboy', 'Ishtixon'
                ],
                'Buxoro' => [
                    'Buxoro shahar', 'Kogon', 'Gʻijduvon', 'Romitan', 'Shofirkon',
                    'Vobkent', 'Jondor', 'Peshku', 'Qorakoʻl', 'Qorovulbozor'
                ],
                'Andijon' => [
                    'Andijon shahar', 'Asaka', 'Xoʻjaobod', 'Baliqchi', 'Marhamat',
                    'Oltinkoʻl', 'Buloqboshi', 'Jalaquduq', 'Izboskan', 'Paxtaobod', 'Qoʻrgʻontepa'
                ],
                'Fargʻona' => [
                    'Fargʻona shahar', 'Margʻilon', 'Quva', 'Quvasoy', 'Rishton',
                    'Beshariq', 'Bogʻdod', 'Dangʻara', 'Furqat', 'Oʻzbekiston', 'Toshloq', 'Uchkoʻprik', 'Yozyovon'
                ],
                'Namangan' => [
                    'Namangan shahar', 'Chust', 'Kosonsoy', 'Mingbuloq', 'Norin',
                    'Pop', 'Toʻraqoʻrgʻon', 'Uchqoʻrgʻon', 'Yangiqoʻrgʻon'
                ],
                'Qashqadaryo' => [
                    'Qarshi', 'Shahrisabz', 'Kitob', 'Kasbi', 'Chiroqchi',
                    'Dehqonobod', 'Gʻuzor', 'Kamashi', 'Koson', 'Mirishkor', 'Muborak', 'Nishon', 'Yakkabogʻ'
                ],
                'Surxondaryo' => [
                    'Termiz', 'Denov', 'Sherobod', 'Sariosiyo', 'Uzun',
                    'Angor', 'Bandixon', 'Boysun', 'Jarqoʻrgʻon', 'Muzrobot', 'Oltinsoy', 'Qiziriq', 'Qumqoʻrgʻon', 'Shoʻrchi'
                ],
                'Jizzax' => [
                    'Jizzax shahar', 'Gagarin', 'Dashtobod', 'Zomin', 'Zarbdor',
                    'Baxmal', 'Doʻstlik', 'Forish', 'Mirzachoʻl', 'Paxtakor', 'Yangiobod'
                ],
                'Sirdaryo' => [
                    'Guliston', 'Yangiyer', 'Sayxunobod', 'Sardoba', 'Xovos',
                    'Boyovut', 'Guliston shahar', 'Mirzaobod', 'Oqoltin', 'Sirdaryo shahar'
                ],
                'Navoiy' => [
                    'Navoiy shahar', 'Zarafshon', 'Uchquduq', 'Qiziltepa', 'Konimex',
                    'Karmana', 'Navbahor', 'Nurota', 'Tomdi'
                ],
                'Xorazm' => [
                    'Urganch', 'Xiva', 'Bogʻot', 'Gurlan', 'Xonqa',
                    'Hazorasp', 'Qoʻshkoʻpir', 'Shovot', 'Tuproqqala', 'Yangiaroq', 'Yangibozor'
                ],
                'Qoraqalpogʻiston' => [
                    'Nukus', 'Xoʻjayli', 'Chimboy', 'Qoʻngʻirot', 'Taxiatosh',
                    'Amudaryo', 'Beruniy', 'Kegeyli', 'Moʻynoq', 'Nukus tumani', 'Qonlikoʻl', 'Qoraoʻzak', 'Shumanay', 'Taxtakoʻpir', 'Toʻrtkoʻl'
                ]
            ],
            'locations' => [
                'Toshkent' => ['lat' => 41.311081, 'lng' => 69.240562],
                'Samarqand' => ['lat' => 39.627012, 'lng' => 66.974973],
                'Buxoro' => ['lat' => 39.768082, 'lng' => 64.455576],
                'Andijon' => ['lat' => 40.783374, 'lng' => 72.344412],
                'Fargʻona' => ['lat' => 40.386410, 'lng' => 71.786217],
                'Namangan' => ['lat' => 40.998300, 'lng' => 71.672569],
                'Qashqadaryo' => ['lat' => 38.861556, 'lng' => 65.789034],
                'Surxondaryo' => ['lat' => 37.224790, 'lng' => 67.277474],
                'Jizzax' => ['lat' => 40.122000, 'lng' => 67.882500],
                'Sirdaryo' => ['lat' => 40.489167, 'lng' => 68.787500],
                'Navoiy' => ['lat' => 40.103922, 'lng' => 65.368833],
                'Xorazm' => ['lat' => 41.550000, 'lng' => 60.633333],
                'Qoraqalpogʻiston' => ['lat' => 42.464000, 'lng' => 59.602000]
            ],
            'notifications' => [],
            'agents' => [
                'admin' => [
                    'name' => 'Shoxrux',
                    'chat_id' => ADMIN_CHAT_ID,
                    'role' => 'admin'
                ]
            ]
        ];
        
        file_put_contents($db_file, json_encode($initial_data, JSON_PRETTY_PRINT));
    }
    
    return json_decode(file_get_contents($db_file), true);
}

// === MA'LUMOTLAR BAZASINI YUKLASH ===
$db = initDatabase();
$products = $db['products'];
$categories = $db['categories'];
$regions = $db['regions'];

// === SESSION BOSHQARUVI ===
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
if (!isset($_SESSION['favorites'])) $_SESSION['favorites'] = [];
if (!isset($_SESSION['viewed'])) $_SESSION['viewed'] = [];
if (!isset($_SESSION['user_name'])) $_SESSION['user_name'] = '';
if (!isset($_SESSION['selected_address'])) $_SESSION['selected_address'] = null;
if (!isset($_SESSION['unread_notifications'])) $_SESSION['unread_notifications'] = 0;

// === MESSAGES ===
$message = '';
$message_type = '';

// === AJAX SO'ROVLARNI QAYTA ISHLASH ===
if (isset($_GET['ajax'])) {
    if ($_GET['ajax'] == 'get_product_details' && isset($_GET['id'])) {
        $product = getProductById($_GET['id']);
        if ($product) {
            ?>
            <div style="margin-bottom: 1rem;">
                <div style="display: flex; align-items: center; gap: 0.875rem; margin-bottom: 1rem;">
                    <img src="<?php echo $product['image']; ?>" style="width: 80px; height: 80px; border-radius: var(--radius); object-fit: cover;">
                    <div>
                        <h4 style="font-weight: 700; color: var(--gray-800); margin-bottom: 0.2rem;"><?php echo $product['name']; ?></h4>
                        <div style="color: var(--gray-600); font-size: 0.85rem;"><?php echo $product['category']; ?></div>
                    </div>
                </div>
                
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.4rem; margin-bottom: 1rem;">
                    <div style="background: var(--gray-50); padding: 0.6rem; border-radius: var(--radius);">
                        <div style="font-size: 0.75rem; color: var(--gray-600);">Tannarxi</div>
                        <div style="font-weight: 700; color: var(--gray-800);">$<?php echo number_format($product['cost_price'], 2); ?></div>
                    </div>
                    <div style="background: var(--gray-50); padding: 0.6rem; border-radius: var(--radius);">
                        <div style="font-size: 0.75rem; color: var(--gray-600);">Sotish narxi</div>
                        <div style="font-weight: 700; color: var(--primary);">$<?php echo number_format($product['price'], 2); ?></div>
                    </div>
                    <div style="background: var(--gray-50); padding: 0.6rem; border-radius: var(--radius);">
                        <div style="font-size: 0.75rem; color: var(--gray-600);">Foyda</div>
                        <div style="font-weight: 700; color: var(--profit-good);">$<?php echo number_format($product['profit'], 2); ?></div>
                    </div>
                    <div style="background: var(--gray-50); padding: 0.6rem; border-radius: var(--radius);">
                        <div style="font-size: 0.75rem; color: var(--gray-600);">Foiz</div>
                        <div style="font-weight: 700; color: var(--profit-good);"><?php echo number_format($product['profit_percentage'], 1); ?>%</div>
                    </div>
                </div>
                
                <div style="background: var(--gray-50); padding: 0.875rem; border-radius: var(--radius); margin-bottom: 1rem;">
                    <h5 style="font-size: 0.9rem; margin-bottom: 0.4rem; color: var(--gray-700);">Mahsulot statistikasi:</h5>
                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.4rem;">
                        <div>
                            <div style="font-size: 0.75rem; color: var(--gray-600);">Ko'rishlar</div>
                            <div style="font-weight: 700; color: var(--info);"><?php echo $product['views']; ?></div>
                        </div>
                        <div>
                            <div style="font-size: 0.75rem; color: var(--gray-600);">Sotilgan</div>
                            <div style="font-weight: 700; color: var(--success);"><?php echo $product['purchases']; ?></div>
                        </div>
                        <div>
                            <div style="font-size: 0.75rem; color: var(--gray-600);">Bonus</div>
                            <div style="font-weight: 700; color: var(--bonus-color);">+<?php echo $product['bonus']; ?> ball</div>
                        </div>
                    </div>
                </div>
                
                <div style="background: var(--gray-50); padding: 0.875rem; border-radius: var(--radius);">
                    <h5 style="font-size: 0.9rem; margin-bottom: 0.4rem; color: var(--gray-700);">Texnik xususiyatlar:</h5>
                    <ul style="padding-left: 1rem; margin: 0; font-size: 0.85rem; color: var(--gray-600);">
                        <?php foreach ($product['specs'] as $spec): ?>
                        <li style="margin-bottom: 0.2rem;"><?php echo $spec; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            <?php
        }
        exit;
    }
}

// === TELEGRAM FUNCTIONS ===
function sendTelegramMessage($chat_id, $message, $parse_mode = 'HTML') {
    $url = "https://api.telegram.org/bot" . BOT_TOKEN . "/sendMessage";
    $data = [
        'chat_id' => $chat_id,
        'text' => $message,
        'parse_mode' => $parse_mode,
        'disable_web_page_preview' => false
    ];
    
    $options = [
        'http' => [
            'method' => 'POST',
            'header' => "Content-Type: application/json\r\n",
            'content' => json_encode($data)
        ]
    ];
    
    $context = stream_context_create($options);
    $result = @file_get_contents($url, false, $context);
    
    return $result !== false;
}

// === LOGIN FUNKSIYASI (O'ZGARTIRILGAN - KOD OLIB TASHLANDI) ===
function handleLogin($name) {
    global $db, $message, $message_type, $db_file;
    
    $name = trim($name);
    
    if (empty($name)) {
        $message = "Iltimos, ismingizni kiriting!";
        $message_type = 'error';
        return false;
    }
    
    $name_lower = strtolower($name);
    
    // Admin yoki agent kirishi - ENDI KOD TALAB QILINMAYDI
    if ($name_lower === 'admin' || isset($db['agents'][$name_lower])) {
        // To'g'ridan-to'g'ri admin/agent sifatida kiritish
        if ($name_lower === 'admin') {
            $_SESSION['user'] = $db['users']['admin'];
            $_SESSION['user']['username'] = 'admin';
            $_SESSION['user_name'] = 'Administrator';
            $_SESSION['user']['role'] = 'admin';
            
            $message = "Xush kelibsiz, Administrator!";
            $message_type = 'success';
            
            header('Location: ?page=home');
            exit;
        } else if (isset($db['agents'][$name_lower])) {
            $_SESSION['user'] = [
                'username' => $name_lower,
                'name' => $db['agents'][$name_lower]['name'],
                'role' => 'agent'
            ];
            $_SESSION['user_name'] = $db['agents'][$name_lower]['name'];
            $_SESSION['user']['role'] = 'agent';
            
            $message = "Xush kelibsiz, " . $db['agents'][$name_lower]['name'] . "!";
            $message_type = 'success';
            
            // Agent uchun maxsus sahifaga o'tkazish
            header('Location: AGENT.php');
            exit;
        }
    }
    else {
        // Oddiy foydalanuvchi
        $username = 'user_' . preg_replace('/[^a-zA-Z0-9]/', '', $name);
        
        if (!isset($db['users'][$username])) {
            $db['users'][$username] = [
                'password' => '',
                'email' => '',
                'name' => $name,
                'phone' => '',
                'role' => 'user',
                'loyalty_points' => 100,
                'created_at' => date('Y-m-d H:i:s'),
                'notifications' => true,
                'addresses' => []
            ];
            
            file_put_contents($GLOBALS['db_file'], json_encode($db, JSON_PRETTY_PRINT));
        }
        
        $_SESSION['user'] = $db['users'][$username];
        $_SESSION['user']['username'] = $username;
        $_SESSION['user_name'] = $name;
        $_SESSION['user']['role'] = 'user';
        
        updateUnreadNotifications();
        
        $message = "Xush kelibsiz, $name!";
        $message_type = 'success';
        
        header('Location: ?page=home');
        exit;
    }
    
    return true;
}

// === YORDAMCHI FUNKSIYALAR ===
function isAdmin() {
    return isset($_SESSION['user']) && ($_SESSION['user']['role'] == 'admin' || $_SESSION['user']['role'] == 'agent');
}

function isAgent() {
    return isset($_SESSION['user']) && $_SESSION['user']['role'] == 'agent';
}

function isLoggedIn() {
    return isset($_SESSION['user_name']) && !empty($_SESSION['user_name']);
}

function calculateCartTotal() {
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $price = $item['price'] * (1 - $item['discount'] / 100);
        $total += $price * $item['quantity'];
    }
    return $total;
}

function getCartCount() {
    $count = 0;
    foreach ($_SESSION['cart'] as $item) {
        $count += $item['quantity'];
    }
    return $count;
}

function getFavoritesCount() {
    return count($_SESSION['favorites']);
}

function getProductById($id) {
    global $products;
    foreach ($products as $product) {
        if ($product['id'] == $id) {
            return $product;
        }
    }
    return null;
}

function getProductsByCategory($category) {
    global $products;
    if ($category == 'Barcha kategoriyalar') {
        return $products;
    }
    return array_filter($products, function($product) use ($category) {
        return $product['category'] == $category;
    });
}

function getUserOrders($user_id) {
    global $db;
    return array_filter($db['orders'], function($order) use ($user_id) {
        return $order['user_id'] == $user_id;
    });
}

function getFavoriteProducts() {
    global $products;
    return array_filter($products, function($product) {
        return in_array($product['id'], $_SESSION['favorites']);
    });
}

function getViewedProducts() {
    global $products;
    $viewed_products = [];
    foreach ($_SESSION['viewed'] as $product_id) {
        $product = getProductById($product_id);
        if ($product) {
            $viewed_products[] = $product;
        }
    }
    return array_reverse($viewed_products);
}

function getProductOrdersCount($product_id) {
    global $db;
    $count = 0;
    foreach ($db['orders'] as $order) {
        foreach ($order['items'] as $item) {
            if ($item['id'] == $product_id) {
                $count += $item['quantity'];
            }
        }
    }
    return $count;
}

// === XABARLAR FUNKSIYALARI ===
function getNotifications() {
    global $db;
    return isset($db['notifications']) ? array_reverse($db['notifications']) : [];
}

function getUserNotifications() {
    global $db;
    
    if (!isAdmin() && !isAgent()) {
        return [];
    }
    
    $user_id = isset($_SESSION['user']['username']) ? $_SESSION['user']['username'] : 'guest';
    $notifications = getNotifications();
    
    return array_filter($notifications, function($notification) use ($user_id) {
        if (isAdmin() || isAgent()) {
            return true;
        }
        return true;
    });
}

function getUnreadNotificationsCount() {
    global $db;
    
    if (!isAdmin() && !isAgent()) {
        return 0;
    }
    
    $user_id = isset($_SESSION['user']['username']) ? $_SESSION['user']['username'] : 'guest';
    $notifications = getUserNotifications();
    $unread_count = 0;
    
    foreach ($notifications as $notification) {
        if (!isset($notification['read_by']) || !in_array($user_id, $notification['read_by'])) {
            $unread_count++;
        }
    }
    
    return $unread_count;
}

// === YANGI XABARLARNI SANASH ===
function updateUnreadNotifications() {
    global $db;
    
    $unread_count = 0;
    
    if (isAdmin() || isAgent()) {
        $user_id = isset($_SESSION['user']['username']) ? $_SESSION['user']['username'] : 'guest';
        
        foreach ($db['notifications'] as $notification) {
            if (!isset($notification['read_by']) || !in_array($user_id, $notification['read_by'])) {
                $unread_count++;
            }
        }
    }
    
    $_SESSION['unread_notifications'] = $unread_count;
    return $unread_count;
}

// === TELEGRAMGA BUYURTMA YUBORISH ===
function sendOrderToTelegram($order_id, $name, $phone, $address, $total, $items, $map_url = '', $comment = '', $payment = '') {
    // Manzilni formatlash
    $formatted_address = $address;
    if (strpos($address, 'Xarita koordinatalari:') !== false) {
        // GPS koordinatalari
        $formatted_address = $address;
        if ($map_url) {
            $formatted_address .= "\n🗺️ Xarita: [Google Maps]($map_url)";
        }
    } else {
        // Yozuvli manzil
        $formatted_address = "📍 $address";
        if ($map_url) {
            $formatted_address .= "\n🗺️ Xarita: [Google Maps]($map_url)";
        }
    }
    
    $message = "🛒 *YANGI BUYURTMA!*\n";
    $message .= "────────────────\n";
    $message .= "📋 *Buyurtma raqami:* `{$order_id}`\n";
    $message .= "👤 *Mijoz:* {$name}\n";
    $message .= "📱 *Telefon:* `{$phone}`\n";
    $message .= $formatted_address . "\n";
    
    $message .= "💳 *To'lov usuli:* {$payment}\n";
    
    if ($comment) {
        $message .= "💬 *Izoh:* {$comment}\n";
    }
    
    $message .= "────────────────\n";
    $message .= "📦 *Mahsulotlar:*\n";
    
    foreach ($items as $index => $item) {
        $item_price = $item['price'] * (1 - $item['discount']/100);
        $message .= ($index + 1) . ". {$item['name']}\n";
        $message .= "   └ {$item['quantity']} ta × $" . number_format($item_price, 2) . "\n";
    }
    
    $message .= "────────────────\n";
    $message .= "💰 *Jami summa:* *$" . number_format($total, 2) . "*\n";
    $message .= "⏰ *Vaqt:* " . date('H:i, d.m.Y') . "\n";
    
    // Barcha admin/agentlarga yuborish
    global $db;
    $sent = false;
    
    foreach ($db['agents'] as $agent_username => $agent_data) {
        if (isset($agent_data['chat_id']) && !empty($agent_data['chat_id'])) {
            sendTelegramMessage($agent_data['chat_id'], $message, 'Markdown');
            $sent = true;
        }
    }
    
    // Agar agentlar bo'lmasa, admin ga yuborish
    if (!$sent && defined('ADMIN_CHAT_ID')) {
        sendTelegramMessage(ADMIN_CHAT_ID, $message, 'Markdown');
    }
    
    return $sent;
}

// === TELEGRAMGA YANGI MAHSULOT XABARI YUBORISH ===
function sendNewProductToTelegram($product_name, $product_description, $product_price, $product_image, $product_category, $product_bonus = 0) {
    $message = "🆕 *YANGI MAHSULOT QO'SHILDI!*\n";
    $message .= "────────────────\n";
    $message .= "📦 *Mahsulot:* {$product_name}\n";
    $message .= "🏷️ *Kategoriya:* {$product_category}\n";
    $message .= "💰 *Narx:* *$" . number_format($product_price, 2) . "*\n";
    if ($product_bonus > 0) {
        $message .= "🎁 *Bonus:* +{$product_bonus} ball\n";
    }
    $message .= "📝 *Tavsif:* {$product_description}\n";
    $message .= "────────────────\n";
    $message .= "🛍️ *Hydroline Do'koni*\n";
    $message .= "⏰ *Vaqt:* " . date('H:i, d.m.Y') . "\n";
    
    // Barcha admin/agentlarga yuborish
    global $db;
    $sent = false;
    
    foreach ($db['agents'] as $agent_username => $agent_data) {
        if (isset($agent_data['chat_id']) && !empty($agent_data['chat_id'])) {
            sendTelegramMessage($agent_data['chat_id'], $message, 'Markdown');
            $sent = true;
        }
    }
    
    // Agar agentlar bo'lmasa, admin ga yuborish
    if (!$sent && defined('ADMIN_CHAT_ID')) {
        sendTelegramMessage(ADMIN_CHAT_ID, $message, 'Markdown');
    }
    
    // Agar rasm bo'lsa, fotosurat bilan yuborish
    if (!empty($product_image)) {
        $photo_url = $product_image;
        $caption = $message;
        
        $url = "https://api.telegram.org/bot" . BOT_TOKEN . "/sendPhoto";
        $data = [
            'chat_id' => ADMIN_CHAT_ID,
            'photo' => $photo_url,
            'caption' => $caption,
            'parse_mode' => 'Markdown'
        ];
        
        $options = [
            'http' => [
                'method' => 'POST',
                'header' => 'Content-Type: application/json',
                'content' => json_encode($data)
            ]
        ];
        
        $context = stream_context_create($options);
        @file_get_contents($url, false, $context);
    }
    
    return $sent;
}

// === POST SO'ROVLARNI QAYTA ISHLASH ===
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Login (faqat ism) - O'ZGARTIRILDI
    if (isset($_POST['login_action'])) {
        $name = trim($_POST['name']);
        handleLogin($name);
    }
    
    // Chiqish
    if (isset($_POST['logout_action'])) {
        session_destroy();
        header('Location: ?');
        exit;
    }
    
    // Ismni o'zgartirish
    if (isset($_POST['change_name'])) {
        $new_name = trim($_POST['new_name']);
        if ($new_name) {
            $_SESSION['user_name'] = $new_name;
            if (isset($_SESSION['user'])) {
                $_SESSION['user']['name'] = $new_name;
                
                if (isset($_SESSION['user']['username'])) {
                    $username = $_SESSION['user']['username'];
                    $db['users'][$username]['name'] = $new_name;
                    file_put_contents($db_file, json_encode($db, JSON_PRETTY_PRINT));
                }
            }
            
            $message = "Ism muvaffaqiyatli o'zgartirildi!";
            $message_type = 'success';
        }
    }
    
    // Savatdan o'chirish
    if (isset($_POST['remove_from_cart'])) {
        $item_index = $_POST['item_index'];
        if (isset($_SESSION['cart'][$item_index])) {
            array_splice($_SESSION['cart'], $item_index, 1);
            $message = "Mahsulot savatdan olib tashlandi!";
            $message_type = 'success';
        }
    }
    
    // Savatni tozalash
    if (isset($_GET['action']) && $_GET['action'] == 'clear_cart') {
        $_SESSION['cart'] = [];
        $message = "Savat tozalandi!";
        $message_type = 'success';
    }
    
    // Sevimlilarga qo'shish
    if (isset($_POST['add_to_favorites'])) {
        $product_id = $_POST['product_id'];
        if (!in_array($product_id, $_SESSION['favorites'])) {
            $_SESSION['favorites'][] = $product_id;
            $message = "Mahsulot sevimlilarga qo'shildi!";
            $message_type = 'success';
        } else {
            $message = "Mahsulot allaqachon sevimlilarda!";
            $message_type = 'info';
        }
    }
    
    // Sevimlilardan o'chirish
    if (isset($_POST['remove_from_favorites'])) {
        $product_id = $_POST['product_id'];
        $key = array_search($product_id, $_SESSION['favorites']);
        if ($key !== false) {
            unset($_SESSION['favorites'][$key]);
            $_SESSION['favorites'] = array_values($_SESSION['favorites']);
            $message = "Mahsulot sevimlilardan olib tashlandi!";
            $message_type = 'success';
        }
    }
    
    // Savatga qo'shish
    if (isset($_POST['add_to_cart'])) {
        $product_id = $_POST['product_id'];
        $quantity = intval($_POST['quantity']);
        
        foreach ($products as $product) {
            if ($product['id'] == $product_id) {
                $found = false;
                foreach ($_SESSION['cart'] as &$item) {
                    if ($item['id'] == $product_id) {
                        $item['quantity'] += $quantity;
                        $found = true;
                        break;
                    }
                }
                
                if (!$found) {
                    $_SESSION['cart'][] = [
                        'id' => $product_id,
                        'name' => $product['name'],
                        'price' => $product['price'],
                        'old_price' => $product['old_price'],
                        'discount' => $product['discount'],
                        'image' => $product['image'],
                        'quantity' => $quantity
                    ];
                }
                
                $message = "✅ Mahsulot savatga qo'shildi!";
                $message_type = 'success';
                break;
            }
        }
    }
    
    // Buyurtma berish
    if (isset($_POST['submit_order'])) {
        if (!empty($_SESSION['cart'])) {
            $order_id = 'ORD' . time() . rand(100, 999);
            $order_total = calculateCartTotal();
            $order_items = $_SESSION['cart'];
            $customer_phone = $_POST['phone'];
            $customer_name = $_SESSION['user_name'];
            $order_comment = $_POST['comment'] ?? '';
            $payment_method = $_POST['payment_method'];
            
            // Xarita koordinatalarini olish
            if (isset($_POST['address_type']) && $_POST['address_type'] == 'map') {
                $latitude = $_POST['latitude'] ?? null;
                $longitude = $_POST['longitude'] ?? null;
                $map_url = '';
                if ($latitude && $longitude) {
                    $map_url = "https://yandex.uz/maps/?ll={$longitude},{$latitude}&z=15&pt={$longitude},{$latitude}";
                    $order_address = "Xarita koordinatalari: {$latitude}, {$longitude}" . 
                                   ($_POST['address'] ? "\n" . $_POST['address'] : '');
                } else {
                    $order_address = $_POST['address'] ?? 'Manzil kiritilmagan';
                }
            } else {
                $region = $_POST['region'] ?? '';
                $district = $_POST['district'] ?? '';
                $full_address = $_POST['full_address'] ?? '';
                
                $order_address = "Viloyat: {$region}, Tuman: {$district}, Manzil: {$full_address}";
                $latitude = null;
                $longitude = null;
                $map_url = '';
            }
            
            $order = [
                'id' => $order_id,
                'user_id' => isset($_SESSION['user']) ? ($_SESSION['user']['username'] ?? 'guest') : 'guest',
                'user_name' => $customer_name,
                'items' => $order_items,
                'total' => $order_total,
                'address' => $order_address,
                'phone' => $customer_phone,
                'comment' => $order_comment,
                'payment_method' => $payment_method,
                'latitude' => $latitude,
                'longitude' => $longitude,
                'map_url' => $map_url,
                'region' => $region ?? '',
                'district' => $district ?? '',
                'full_address' => $full_address ?? '',
                'address_type' => isset($_POST['address_type']) ? $_POST['address_type'] : 'manual',
                'status' => 'Yangi',
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            $db['orders'][] = $order;
            
            // Buyurtmani Telegramga yuborish
            sendOrderToTelegram($order_id, $customer_name, $customer_phone, $order_address, 
                               $order_total, $order_items, $map_url, $order_comment, $payment_method);
            
            file_put_contents($db_file, json_encode($db, JSON_PRETTY_PRINT));
            
            $_SESSION['cart'] = [];
            $message = "✅ Buyurtmangiz qabul qilindi! Tez orada operator bog'lanadi.";
            $message_type = 'success';
            
            $_SESSION['last_order'] = $order;
            header('Location: ?page=order_confirmation&order_id=' . $order_id);
            exit;
        } else {
            $message = "❌ Savat bo'sh!";
            $message_type = 'error';
        }
    }
}

// === SAYT REJIMI ===
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$show_login = (!isLoggedIn() && $page != 'login');

// Yangi xabarlarni sanash
updateUnreadNotifications();
?>

<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Hydroline - Premium Onlayn Do'kon</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.2.0/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-geosearch@3.0.0/dist/geosearch.css"/>
    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --primary-light: #eef2ff;
            --secondary: #7209b7;
            --accent: #06d6a0;
            --accent-dark: #05c290;
            --danger: #ef476f;
            --warning: #ffd166;
            --success: #06d6a0;
            --info: #118ab2;
            --admin-primary: #6a00ff;
            --admin-secondary: #8a2be2;
            --admin-accent: #00c9a7;
            --notification-color: #ff9e00;
            --bonus-color: #ff6b00;
            --salary-color: #00b894;
            --profit-good: #06d6a0;
            --profit-average: #ffd166;
            --profit-low: #ef476f;
            --gray-50: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-300: #cbd5e1;
            --gray-400: #94a3b8;
            --gray-500: #64748b;
            --gray-600: #475569;
            --gray-700: #334155;
            --gray-800: #1e293b;
            --gray-900: #0f172a;
            --white: #ffffff;
            --black: #000000;
            --gradient-primary: linear-gradient(135deg, #4361ee, #3a0ca3);
            --gradient-secondary: linear-gradient(135deg, #7209b7, #4361ee);
            --gradient-accent: linear-gradient(135deg, #06d6a0, #118ab2);
            --gradient-dark: linear-gradient(135deg, #1e293b, #0f172a);
            --gradient-admin: linear-gradient(135deg, #6a00ff, #00c9a7);
            --gradient-notification: linear-gradient(135deg, #ff9e00, #ff6b00);
            --gradient-bonus: linear-gradient(135deg, #ff6b00, #ff9e00);
            --gradient-salary: linear-gradient(135deg, #00b894, #00c9a7);
            --shadow: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -1px rgba(0,0,0,0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05);
            --shadow-xl: 0 25px 50px -12px rgba(0,0,0,0.25);
            --radius: 0.5rem;
            --radius-lg: 1rem;
            --radius-xl: 1.5rem;
            --radius-full: 9999px;
            --transition: 300ms cubic-bezier(0.4, 0, 0.2, 1);
            --font-sans: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            font-size: 16px;
            scroll-behavior: smooth;
        }

        body {
            font-family: var(--font-sans);
            background-color: var(--gray-50);
            color: var(--gray-800);
            line-height: 1.5;
            margin: 0 auto;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        /* === LOGIN PAGE === */
        <?php if ($show_login): ?>
        .login-page {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: var(--gradient-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            z-index: 10000;
        }

        .login-page .login-container {
            width: 100%;
            max-width: 400px;
            text-align: center;
            animation: fadeIn 0.8s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .login-page .login-header {
            margin-bottom: 2.5rem;
        }

        .login-page .logo-big {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .login-page .logo-big i {
            font-size: 3rem;
            color: var(--accent);
            background: rgba(255,255,255,0.1);
            padding: 1rem;
            border-radius: var(--radius-lg);
            backdrop-filter: blur(10px);
        }

        .login-page .logo-big h1 {
            font-size: 2rem;
            color: var(--white);
            font-weight: 800;
        }

        .login-page .logo-big span {
            color: var(--accent);
        }

        .login-page .login-header p {
            color: rgba(255,255,255,0.9);
            font-size: 1rem;
            max-width: 300px;
            margin: 0 auto;
        }

        .login-page .login-form {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(20px);
            border-radius: var(--radius-xl);
            padding: 1.5rem;
            border: 1px solid rgba(255,255,255,0.2);
            margin-bottom: 2rem;
            box-shadow: var(--shadow-xl);
        }

        .login-page .login-form .form-group {
            margin-bottom: 1.5rem;
            text-align: left;
        }

        .login-page .login-form label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: rgba(255,255,255,0.9);
            font-weight: 600;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .login-page .login-form input {
            width: 100%;
            padding: 0.875rem;
            background: rgba(255,255,255,0.1);
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: var(--radius);
            color: var(--white);
            font-size: 0.95rem;
            transition: all var(--transition);
        }

        .login-page .login-form input:focus {
            outline: none;
            border-color: var(--accent);
            background: rgba(255,255,255,0.15);
        }

        .login-page .login-features {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }

        .login-page .feature {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: rgba(255,255,255,0.9);
            font-size: 0.8rem;
        }

        <?php endif; ?>

        /* === ASOSIY APLIKATSIYA === */
        #mainApp {
            display: <?php echo $show_login ? 'none' : 'block'; ?>;
            max-width: 100%;
            margin: 0 auto;
        }

        /* === HEADER === */
        .header {
            background: var(--gradient-primary);
            color: var(--white);
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: var(--shadow);
        }

        .header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.875rem 1rem;
        }

        .logo {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--white);
        }

        .logo span {
            color: var(--accent);
        }

        .user-greeting {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
            background: rgba(255,255,255,0.1);
            padding: 0.4rem 0.8rem;
            border-radius: var(--radius-full);
            backdrop-filter: blur(10px);
        }

        /* === SEARCH BAR === */
        .search-container {
            background: var(--white);
            padding: 0.875rem 1rem;
            border-bottom: 1px solid var(--gray-200);
            box-shadow: var(--shadow);
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--gray-100);
            border-radius: var(--radius);
            padding: 0.75rem;
            border: 2px solid transparent;
            transition: all var(--transition);
        }

        .search-box:focus-within {
            border-color: var(--primary);
        }

        .search-box i {
            color: var(--gray-500);
            font-size: 0.9rem;
        }

        .search-box input {
            flex: 1;
            border: none;
            background: transparent;
            font-size: 0.95rem;
            color: var(--gray-800);
            outline: none;
        }

        /* === BOTTOM NAVIGATION === */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: var(--white);
            display: flex;
            justify-content: space-around;
            padding: 0.5rem 0;
            border-top: 1px solid var(--gray-200);
            box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
            z-index: 1000;
            width: 100%;
        }

        .nav-item {
            background: transparent;
            border: none;
            padding: 0.5rem;
            cursor: pointer;
            transition: all var(--transition);
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.25rem;
        }

        .nav-item.active {
            color: var(--primary);
        }

        .nav-icon {
            width: 36px;
            height: 36px;
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            position: relative;
        }

        .nav-item.active .nav-icon {
            background: var(--primary-light);
            color: var(--primary);
            transform: translateY(-2px);
        }

        .nav-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            background: var(--danger);
            color: var(--white);
            font-size: 0.65rem;
            font-weight: 700;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid var(--white);
        }

        .notification-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            background: var(--notification-color);
            color: var(--white);
            font-size: 0.65rem;
            font-weight: 700;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid var(--white);
        }

        /* === CONTENT === */
        .content {
            padding: 1rem;
            padding-bottom: 5rem;
            min-height: calc(100vh - 140px);
            max-width: 100%;
            overflow-x: hidden;
        }

        .page {
            display: none;
        }

        .page.active {
            display: block;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(10px); }
            to { opacity: 1; transform: translateX(0); }
        }

        /* === HOME PAGE === */
        .hero-section {
            background: var(--gradient-primary);
            color: var(--white);
            padding: 1.5rem 1rem;
            border-radius: 0 0 var(--radius-xl) var(--radius-xl);
            position: relative;
            overflow: hidden;
            margin: -1rem -1rem 1rem -1rem;
        }

        .hero-content h2 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .hero-content p {
            opacity: 0.9;
            font-size: 0.95rem;
        }

        /* Kategoriyalar */
        .categories {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0.5rem;
            margin: 1rem 0;
        }

        .category-card {
            background: var(--white);
            border-radius: var(--radius);
            padding: 0.75rem;
            text-align: center;
            box-shadow: var(--shadow);
            cursor: pointer;
            transition: all var(--transition);
            border: 1px solid var(--gray-200);
        }

        .category-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
            border-color: var(--primary);
        }

        .category-icon {
            width: 45px;
            height: 45px;
            background: var(--primary-light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.5rem;
            font-size: 1.125rem;
            color: var(--primary);
        }

        .category-card h3 {
            font-size: 0.8rem;
            margin-bottom: 0.25rem;
            line-height: 1.2;
            height: 32px;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        .category-card p {
            font-size: 0.7rem;
            color: var(--gray-500);
            line-height: 1.3;
        }

        /* === PRODUCT CARD === */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0.75rem;
            margin-top: 1rem;
        }

        .product-card {
            background: var(--white);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: all var(--transition);
            cursor: pointer;
            margin-bottom: 0.5rem;
        }

        .product-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .product-image {
            height: 120px;
            width: 100%;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .product-badge {
            position: absolute;
            top: 0.5rem;
            right: 0.5rem;
            background: var(--accent);
            color: var(--white);
            padding: 0.2rem 0.4rem;
            border-radius: var(--radius-full);
            font-size: 0.7rem;
            font-weight: 600;
        }

        .product-info {
            padding: 0.6rem;
        }

        .product-title {
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 0.4rem;
            line-height: 1.2;
            height: 32px;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        .product-price {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0.2rem;
        }

        .product-old-price {
            font-size: 0.7rem;
            color: var(--gray-500);
            text-decoration: line-through;
        }

        .product-actions {
            display: flex;
            gap: 0.4rem;
            margin-top: 0.4rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            padding: 0.4rem 0.8rem;
            border-radius: var(--radius);
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all var(--transition);
            font-size: 0.75rem;
        }

        .btn-primary {
            background: var(--primary);
            color: var(--white);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
        }

        .btn-outline:hover {
            background: var(--primary-light);
        }

        .btn-success {
            background: var(--success);
            color: var(--white);
        }
        
        .btn-danger {
            background: var(--danger);
            color: var(--white);
        }

        .btn-notification {
            background: var(--notification-color);
            color: var(--white);
        }
        
        .btn-notification:hover {
            background: #ff8c00;
        }

        .btn-small {
            padding: 0.35rem 0.5rem;
            font-size: 0.65rem;
        }

        /* === ADMIN PRODUCT CARD (foydalanuvchilar uchun) === */
        .product-admin-card {
            background: var(--white);
            border-radius: var(--radius);
            padding: 0.875rem;
            margin-bottom: 0.75rem;
            box-shadow: var(--shadow);
            border-left: 4px solid var(--admin-primary);
            cursor: pointer;
            transition: all var(--transition);
        }

        .product-admin-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .product-admin-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 0.875rem;
        }

        .product-admin-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--gray-800);
            margin-bottom: 0.2rem;
        }

        .product-admin-category {
            font-size: 0.75rem;
            color: var(--gray-500);
            background: var(--gray-100);
            padding: 0.2rem 0.4rem;
            border-radius: var(--radius-full);
            display: inline-block;
        }

        .product-admin-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0.4rem;
            margin: 0.875rem 0;
        }

        .product-admin-stat {
            text-align: center;
            padding: 0.4rem;
            background: var(--gray-50);
            border-radius: var(--radius);
        }

        .product-admin-stat .label {
            font-size: 0.65rem;
            color: var(--gray-500);
            margin-bottom: 0.2rem;
        }

        .product-admin-stat .value {
            font-size: 0.85rem;
            font-weight: 600;
        }

        .profit-good {
            color: var(--profit-good);
        }

        .profit-average {
            color: var(--profit-average);
        }

        .profit-low {
            color: var(--profit-low);
        }

        .product-admin-actions {
            display: flex;
            gap: 0.4rem;
            margin-top: 0.875rem;
        }

        /* === CART PAGE === */
        .cart-item {
            background: var(--white);
            border-radius: var(--radius);
            padding: 0.875rem;
            margin-bottom: 0.6rem;
            box-shadow: var(--shadow);
            display: flex;
            gap: 0.75rem;
            align-items: center;
        }

        .cart-item-image {
            width: 55px;
            height: 55px;
            border-radius: var(--radius);
            background-size: cover;
            background-position: center;
            flex-shrink: 0;
        }

        .cart-summary {
            background: var(--white);
            border-radius: var(--radius);
            padding: 0.875rem;
            margin-top: 0.75rem;
            box-shadow: var(--shadow);
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 0.4rem 0;
            border-bottom: 1px solid var(--gray-200);
            font-size: 0.9rem;
        }

        .summary-item.total {
            font-weight: 700;
            font-size: 1rem;
            color: var(--primary);
        }

        /* === CHECKOUT PAGE === */
        .checkout-section {
            background: var(--white);
            border-radius: var(--radius);
            padding: 0.875rem;
            margin-bottom: 0.75rem;
            box-shadow: var(--shadow);
        }

        .method-buttons {
            display: flex;
            gap: 0.4rem;
            margin: 0.875rem 0;
        }

        .method-btn {
            flex: 1;
            padding: 0.6rem;
            border: 2px solid var(--gray-300);
            background: var(--white);
            border-radius: var(--radius);
            cursor: pointer;
            transition: all var(--transition);
            font-size: 0.8rem;
        }

        .method-btn.active {
            border-color: var(--primary);
            background: var(--primary-light);
        }

        #mapContainer {
            height: 300px;
            border-radius: var(--radius);
            margin-bottom: 0.75rem;
            border: 2px solid var(--gray-300);
        }

        .leaflet-container {
            font-family: var(--font-sans);
            border-radius: var(--radius);
        }

        /* === LOCATION PERMISSION MODAL === */
        .location-permission-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2000;
            padding: 1rem;
        }

        .location-permission-content {
            background: var(--white);
            border-radius: var(--radius-xl);
            padding: 1.5rem;
            text-align: center;
            max-width: 400px;
            width: 100%;
            box-shadow: var(--shadow-xl);
        }

        .location-icon {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        /* === PRODUCT DETAIL PAGE === */
        .product-detail {
            background: var(--white);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .product-detail-image {
            height: 220px;
            width: 100%;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .product-detail-content {
            padding: 1.25rem;
        }

        .product-specs {
            margin: 0.875rem 0;
            padding: 0.875rem;
            background: var(--gray-50);
            border-radius: var(--radius);
        }

        .spec-item {
            padding: 0.4rem 0;
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            justify-content: space-between;
            font-size: 0.9rem;
        }

        .spec-item:last-child {
            border-bottom: none;
        }

        /* === MODAL === */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1001;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: var(--white);
            border-radius: var(--radius);
            padding: 1.25rem;
            width: 100%;
            max-width: 500px;
            max-height: 80vh;
            overflow-y: auto;
        }

        .form-group {
            margin-bottom: 0.875rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.4rem;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.6rem;
            border: 2px solid var(--gray-300);
            border-radius: var(--radius);
            font-size: 0.95rem;
        }

        .file-input {
            width: 100%;
            padding: 0.4rem;
            border: 2px solid var(--gray-300);
            border-radius: var(--radius);
            font-size: 0.85rem;
        }

        /* === PROFIT CALCULATOR === */
        .profit-calculator {
            background: var(--gray-50);
            border-radius: var(--radius);
            padding: 0.875rem;
            margin: 0.875rem 0;
            border: 2px solid var(--gray-200);
        }

        .profit-item {
            display: flex;
            justify-content: space-between;
            padding: 0.4rem 0;
            border-bottom: 1px solid var(--gray-200);
            font-size: 0.9rem;
        }

        .profit-item.total {
            font-weight: 700;
            border-bottom: none;
        }

        /* === MESSAGE === */
        .notification-alert {
            position: fixed;
            top: 1rem;
            right: 1rem;
            background: var(--white);
            border-radius: var(--radius);
            padding: 0.875rem;
            box-shadow: var(--shadow-xl);
            display: flex;
            align-items: center;
            gap: 0.6rem;
            z-index: 1002;
            animation: slideIn 0.3s ease;
            border-left: 4px solid var(--success);
            max-width: 280px;
        }

        .notification-alert.error {
            border-left-color: var(--danger);
        }

        .notification-alert.success {
            border-left-color: var(--success);
        }

        /* === ORDER CONFIRMATION === */
        .confirmation-container {
            text-align: center;
            padding: 1.5rem 1rem;
        }

        .confirmation-icon {
            font-size: 3rem;
            color: var(--success);
            margin-bottom: 1rem;
        }

        .order-details {
            background: var(--white);
            border-radius: var(--radius);
            padding: 1.25rem;
            margin: 1rem 0;
            box-shadow: var(--shadow);
        }

        /* === ADMIN PANEL (foydalanuvchilar uchun) === */
        .user-panel-section {
            background: linear-gradient(135deg, rgba(106,0,255,0.05), rgba(0,201,167,0.05));
            border-radius: var(--radius);
            padding: 0.875rem;
            margin-bottom: 0.75rem;
            border-left: 4px solid var(--admin-primary);
        }

        .user-panel-section h3 {
            color: var(--admin-primary);
            margin-bottom: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 1rem;
        }

        .user-panel-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0.4rem;
            margin-bottom: 0.875rem;
        }

        .user-panel-stat {
            background: var(--white);
            padding: 0.875rem;
            border-radius: var(--radius);
            text-align: center;
            box-shadow: var(--shadow);
        }

        .user-panel-stat .number {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--admin-primary);
            margin-bottom: 0.2rem;
        }

        .user-panel-stat .label {
            font-size: 0.75rem;
            color: var(--gray-600);
        }

        /* === XABARLAR PANELI === */
        .notifications-section {
            background: linear-gradient(135deg, rgba(255,158,0,0.1), rgba(255,107,0,0.1));
            border-radius: var(--radius);
            padding: 0.875rem;
            margin-bottom: 0.75rem;
            border-left: 4px solid var(--notification-color);
        }

        .notification-card {
            background: var(--white);
            border-radius: var(--radius);
            padding: 0.875rem;
            margin-bottom: 0.6rem;
            box-shadow: var(--shadow);
            border-left: 4px solid var(--notification-color);
            cursor: pointer;
            transition: all var(--transition);
        }

        .notification-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .notification-card.unread {
            background: linear-gradient(135deg, rgba(255,158,0,0.05), rgba(255,255,255,1));
        }

        .notification-card.read {
            opacity: 0.8;
            border-left-color: var(--gray-400);
        }

        .notification-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 0.4rem;
        }

        .notification-title {
            font-weight: 700;
            color: var(--gray-800);
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .notification-time {
            font-size: 0.75rem;
            color: var(--gray-500);
        }

        .notification-message {
            font-size: 0.85rem;
            color: var(--gray-700);
            margin-bottom: 0.4rem;
        }

        .notification-type {
            display: inline-block;
            padding: 0.2rem 0.4rem;
            background: var(--notification-color);
            color: var(--white);
            border-radius: var(--radius-full);
            font-size: 0.65rem;
            font-weight: 600;
        }

        .notification-type.new_order {
            background: var(--primary);
        }

        .notification-type.order_accepted {
            background: var(--admin-primary);
        }

        .notification-type.order_completed {
            background: var(--success);
        }

        /* === ORDERS HISTORY === */
        .order-card {
            background: var(--white);
            border-radius: var(--radius);
            padding: 0.875rem;
            margin-bottom: 0.75rem;
            box-shadow: var(--shadow);
            border-left: 4px solid var(--primary);
        }

        .order-card.pending {
            border-left-color: var(--warning);
        }

        .order-card.processing {
            border-left-color: var(--info);
        }

        .order-card.completed {
            border-left-color: var(--success);
        }

        .order-card.cancelled {
            border-left-color: var(--danger);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.4rem;
        }

        .order-status {
            padding: 0.2rem 0.6rem;
            border-radius: var(--radius-full);
            font-size: 0.7rem;
            font-weight: 600;
            background: var(--primary-light);
            color: var(--primary);
        }

        .order-status.pending {
            background: rgba(255,209,102,0.2);
            color: #b88b00;
        }

        .order-status.processing {
            background: rgba(17,138,178,0.2);
            color: var(--info);
        }

        .order-status.completed {
            background: rgba(6,214,160,0.2);
            color: var(--success);
        }

        .order-status.cancelled {
            background: rgba(239,71,111,0.2);
            color: var(--danger);
        }

        /* === FAVORITES AND VIEWED === */
        .empty-state {
            text-align: center;
            padding: 2rem 1rem;
            color: var(--gray-500);
        }

        .empty-state i {
            font-size: 2.5rem;
            margin-bottom: 0.875rem;
            opacity: 0.5;
        }

        /* === LOADING === */
        .loading {
            display: inline-block;
            width: 18px;
            height: 18px;
            border: 2px solid var(--gray-300);
            border-radius: 50%;
            border-top-color: var(--primary);
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* === TOAST NOTIFICATION === */
        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            background: var(--white);
            border-radius: var(--radius);
            padding: 1rem;
            box-shadow: var(--shadow-xl);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            z-index: 2000;
            transform: translateX(150%);
            transition: transform 0.3s ease;
            max-width: 300px;
        }
        
        .toast.show {
            transform: translateX(0);
        }
        
        .toast.success {
            border-left: 4px solid var(--success);
        }
        
        .toast.error {
            border-left: 4px solid var(--danger);
        }
        
        .toast.info {
            border-left: 4px solid var(--info);
        }
        
        .toast-icon {
            font-size: 1.25rem;
        }
        
        .toast.success .toast-icon {
            color: var(--success);
        }
        
        .toast.error .toast-icon {
            color: var(--danger);
        }
        
        .toast.info .toast-icon {
            color: var(--info);
        }
        
        .toast-content {
            flex: 1;
        }
        
        .toast-title {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }
        
        .toast-message {
            font-size: 0.85rem;
            color: var(--gray-600);
        }
        
        /* === GOOGLE MAPS QO'SHIMCHA STILLAR === */
        .gm-style .gm-style-iw-c {
            border-radius: var(--radius) !important;
            padding: 0 !important;
        }
        
        .gm-style .gm-style-iw-t::after {
            background: var(--primary) !important;
        }
        
        .form-group select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%2364748b' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14L2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 12px 12px;
            padding-right: 2rem !important;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
        }
        
        /* === RESPONSIVE === */
        @media (min-width: 768px) {
            body {
                max-width: 768px;
                margin: 0 auto;
                box-shadow: 0 0 40px rgba(0,0,0,0.05);
            }
            
            .bottom-nav {
                max-width: 768px;
                left: 50%;
                transform: translateX(-50%);
            }
            
            .products-grid {
                grid-template-columns: repeat(3, 1fr);
            }
            
            .categories {
                grid-template-columns: repeat(6, 1fr);
            }
            
            .product-admin-stats {
                grid-template-columns: repeat(3, 1fr);
            }
        }
        
        @media (max-width: 360px) {
            .products-grid {
                grid-template-columns: 1fr;
            }
            
            .categories {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .product-admin-stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- LOGIN PAGE -->
    <?php if ($show_login): ?>
    <div id="loginContainer" class="login-page">
        <div class="login-container">
            <div class="login-header">
                <div class="logo-big">
                    <i class="fas fa-store"></i>
                    <h1>Hydro<span>line</span></h1>
                </div>
                <p>Premium onlayn do'koningizga xush kelibsiz</p>
            </div>

            <div class="login-form">
                <form method="POST">
                    <div class="form-group">
                        <label for="name">
                            <i class="fas fa-user"></i> Ismingizni kiriting:
                        </label>
                        <input type="text" name="name" placeholder="Ismingiz" required autofocus />
                        <div style="color: rgba(255,255,255,0.7); font-size: 0.8rem; margin-top: 0.5rem;">
                            <i class="fas fa-info-circle"></i> Admin: admin | Agentlar: agent nomi<br>
                            <i class="fas fa-info-circle"></i> Oddiy foydalanuvchi: istalgan ism<br>
                            <i class="fas fa-info-circle"></i> Dasturchisi @adhhamjonov
                        </div>
                    </div>

                    <button type="submit" name="login_action" class="btn" style="
                        background: var(--accent); 
                        border: none; 
                        width: 100%; 
                        padding: 0.875rem; 
                        font-size: 0.95rem;
                        color: white;
                        font-weight: 600;
                    ">
                        <i class="fas fa-sign-in-alt"></i> Do'konga kirish
                    </button>
                </form>
            </div>

            <div class="login-features">
                <div class="feature">
                    <i class="fas fa-shipping-fast"></i>
                    <span>Tez yetkazish</span>
                </div>
                <div class="feature">
                    <i class="fas fa-shield-alt"></i>
                    <span>Xavfsiz</span>
                </div>
                <div class="feature">
                    <i class="fas fa-headset"></i>
                    <span>Qo'llab-quvvat</span>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- MAIN APPLICATION -->
    <div id="mainApp" style="display: <?php echo $show_login ? 'none' : 'block'; ?>">
        <!-- Header -->
        <div class="header">
            <div class="header-content">
                <div class="logo">Hydro<span>line</span></div>
                <div class="user-greeting">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo $_SESSION['user_name'] ?: 'Foydalanuvchi'; ?></span>
                    <?php if (isAdmin() || isAgent()): ?>
                    <span style="background: var(--admin-primary); color: white; padding: 0.15rem 0.4rem; border-radius: var(--radius-full); font-size: 0.6rem; margin-left: 0.4rem;">
                        <?php echo isAdmin() && $_SESSION['user']['role'] == 'admin' ? 'ADMIN' : 'AGENT'; ?>
                    </span>
                    <?php endif; ?>
                    
                    <?php if ((isAdmin() || isAgent()) && $_SESSION['unread_notifications'] > 0): ?>
                    <span style="background: var(--notification-color); color: white; padding: 0.15rem 0.4rem; border-radius: var(--radius-full); font-size: 0.6rem; margin-left: 0.4rem; animation: pulse 2s infinite;">
                        <?php echo $_SESSION['unread_notifications']; ?> new
                    </span>
                    <style>
                        @keyframes pulse {
                            0% { opacity: 1; }
                            50% { opacity: 0.5; }
                            100% { opacity: 1; }
                        }
                    </style>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="search-container">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" placeholder="Mahsulotlarni izlash..." 
                       onkeypress="if(event.keyCode==13) searchProducts(this.value)" />
            </div>
        </div>

        <!-- Content -->
        <div class="content">
            <?php
            $page = isset($_GET['page']) ? $_GET['page'] : 'home';
            
            switch($page):
                case 'home':
            ?>
                <!-- HOME PAGE -->
                <div class="page active">
                    <div class="hero-section">
                        <div class="hero-content">
                            <h2>Premium mahsulotlar</h2>
                            <p>Eng yaxshi sifat va arzon narxlar</p>
                        </div>
                    </div>

                    <!-- Kategoriyalar -->
                    <div class="categories">
                        <?php foreach ($categories as $category): 
                            $icon = 'fa-th-large';
                            if ($category == 'RAKOVINA UCHUN') $icon = 'fa-faucet';
                            elseif ($category == 'DUSH UCHUN') $icon = 'fa-shower';
                            elseif ($category == 'OSHXONA UCHUN') $icon = 'fa-utensils';
                            elseif ($category == 'RAKOVINA') $icon = 'fa-bath';
                            elseif ($category == 'AKSESSUARLAR') $icon = 'fa-toolbox';
                        ?>
                        <div class="category-card" onclick="showCategory('<?php echo $category; ?>')">
                            <div class="category-icon">
                                <i class="fas <?php echo $icon; ?>"></i>
                            </div>
                            <h3><?php echo $category; ?></h3>
                            <p>
                                <?php 
                                if ($category == 'Barcha kategoriyalar') echo 'Hamma mahsulotlar';
                                elseif ($category == 'RAKOVINA UCHUN') echo 'Rakovina aksessuarlari';
                                elseif ($category == 'DUSH UCHUN') echo 'Dush jihozlari';
                                elseif ($category == 'OSHXONA UCHUN') echo 'Oshxona jihozlari';
                                elseif ($category == 'RAKOVINA') echo 'Rakovina turlari';
                                elseif ($category == 'AKSESSUARLAR') echo 'Qo\'shimcha aksessuarlar';
                                ?>
                            </p>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <h3 style="margin: 1.25rem 0 0.875rem; font-size: 1.125rem;">Ommabop mahsulotlar</h3>
                    <div class="products-grid">
                        <?php foreach (array_slice($products, 0, 6) as $product): ?>
                        <div class="product-card" onclick="showProductDetail('<?php echo $product['id']; ?>')">
                            <div class="product-image" style="background: url('<?php echo $product['image']; ?>') center/cover;">
                                <?php if ($product['discount'] > 0): ?>
                                <div class="product-badge">-<?php echo $product['discount']; ?>%</div>
                                <?php endif; ?>
                            </div>
                            <div class="product-info">
                                <div class="product-title"><?php echo $product['name']; ?></div>
                                <div class="product-price">$<?php echo number_format($product['price'] * (1 - $product['discount']/100), 2); ?></div>
                                <?php if ($product['discount'] > 0): ?>
                                <div class="product-old-price">$<?php echo number_format($product['price'], 2); ?></div>
                                <?php endif; ?>
                                <div class="product-actions">
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" name="add_to_cart" class="btn btn-primary btn-small">
                                            <i class="fas fa-cart-plus"></i>
                                        </button>
                                    </form>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                        <button type="submit" name="add_to_favorites" class="btn btn-outline btn-small">
                                            <i class="fas fa-heart<?php echo in_array($product['id'], $_SESSION['favorites']) ? ' text-danger' : ''; ?>"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

            <?php
                break;
                
                case 'products':
                    $category = isset($_GET['category']) ? $_GET['category'] : 'Barcha kategoriyalar';
                    $category_products = getProductsByCategory($category);
            ?>
                <!-- PRODUCTS PAGE -->
                <div class="page active">
                    <div style="margin-bottom: 1rem;">
                        <button class="btn btn-outline" onclick="history.back()">
                            <i class="fas fa-arrow-left"></i> Orqaga
                        </button>
                        <h2 style="margin-top: 1rem; color: var(--gray-800); font-size: 1.25rem;"><?php echo $category; ?></h2>
                    </div>
                    
                    <div class="products-grid">
                        <?php foreach ($category_products as $product): ?>
                        <div class="product-card" onclick="showProductDetail('<?php echo $product['id']; ?>')">
                            <div class="product-image" style="height: 120px; background: url('<?php echo $product['image']; ?>') center/cover;">
                                <?php if ($product['discount'] > 0): ?>
                                <div class="product-badge">-<?php echo $product['discount']; ?>%</div>
                                <?php endif; ?>
                            </div>
                            <div class="product-info">
                                <div class="product-title"><?php echo $product['name']; ?></div>
                                <div class="product-price">$<?php echo number_format($product['price'] * (1 - $product['discount']/100), 2); ?></div>
                                <?php if ($product['discount'] > 0): ?>
                                <div class="product-old-price">$<?php echo number_format($product['price'], 2); ?></div>
                                <?php endif; ?>
                                <div class="product-actions">
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" name="add_to_cart" class="btn btn-primary btn-small">
                                            <i class="fas fa-cart-plus"></i>
                                        </button>
                                    </form>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                        <button type="submit" name="add_to_favorites" class="btn btn-outline btn-small">
                                            <i class="fas fa-heart<?php echo in_array($product['id'], $_SESSION['favorites']) ? ' text-danger' : ''; ?>"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

            <?php
                break;
                
                case 'product':
                    $product_id = $_GET['id'] ?? '';
                    $product = getProductById($product_id);
                    
                    if (!$product) {
                        header('Location: ?page=home');
                        exit;
                    }
                    
                    if (!in_array($product_id, $_SESSION['viewed'])) {
                        $_SESSION['viewed'][] = $product_id;
                        foreach ($db['products'] as &$p) {
                            if ($p['id'] == $product_id) {
                                $p['views']++;
                                break;
                            }
                        }
                        file_put_contents($db_file, json_encode($db, JSON_PRETTY_PRINT));
                    }
            ?>
                <!-- PRODUCT DETAIL PAGE -->
                <div class="page active">
                    <div style="margin-bottom: 1rem;">
                        <button class="btn btn-outline" onclick="history.back()">
                            <i class="fas fa-arrow-left"></i> Orqaga
                        </button>
                    </div>
                    
                    <div class="product-detail">
                        <div class="product-detail-image" style="background: url('<?php echo $product['image']; ?>') center/cover;">
                            <?php if ($product['discount'] > 0): ?>
                            <div class="product-badge" style="font-size: 0.9rem; padding: 0.4rem 0.8rem;">-<?php echo $product['discount']; ?>%</div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="product-detail-content">
                            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.875rem;">
                                <div>
                                    <div style="font-size: 0.85rem; color: var(--primary); margin-bottom: 0.4rem;"><?php echo $product['category']; ?></div>
                                    <h2 style="font-size: 1.125rem; font-weight: 700; color: var(--gray-800);"><?php echo $product['name']; ?></h2>
                                </div>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                    <button type="submit" name="add_to_favorites" class="btn btn-outline" style="padding: 0.4rem; border-radius: 50%;">
                                        <i class="fas fa-heart<?php echo in_array($product['id'], $_SESSION['favorites']) ? ' text-danger' : ''; ?>"></i>
                                    </button>
                                </form>
                            </div>
                            
                            <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.875rem;">
                                <div style="font-size: 1.25rem; font-weight: 800; color: var(--primary);">
                                    $<?php echo number_format($product['price'] * (1 - $product['discount']/100), 2); ?>
                                </div>
                                <?php if ($product['discount'] > 0): ?>
                                <div style="text-decoration: line-through; color: var(--gray-500); font-size: 0.9rem;">
                                    $<?php echo number_format($product['price'], 2); ?>
                                </div>
                                <?php endif; ?>
                                <div style="margin-left: auto; display: flex; align-items: center; gap: 0.2rem; color: var(--warning);">
                                    <i class="fas fa-star"></i>
                                    <span><?php echo $product['rating']; ?></span>
                                </div>
                            </div>
                            
                            <div style="margin-bottom: 1.25rem;">
                                <p style="color: var(--gray-600); font-size: 0.9rem;"><?php echo $product['description']; ?></p>
                            </div>
                            
                            <div class="product-specs">
                                <h4 style="margin-bottom: 0.6rem; color: var(--gray-700);">Texnik xususiyatlar:</h4>
                                <?php foreach ($product['specs'] as $spec): ?>
                                <div class="spec-item">
                                    <span style="font-size: 0.85rem;"><?php echo $spec; ?></span>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <div style="margin: 1.25rem 0; display: flex; gap: 0.75rem;">
                                <div style="flex: 1;">
                                    <div style="font-size: 0.85rem; color: var(--gray-600);">Ko'rishlar:</div>
                                    <div style="font-weight: 600; font-size: 0.9rem;"><?php echo $product['views']; ?></div>
                                </div>
                                <div style="flex: 1;">
                                    <div style="font-size: 0.85rem; color: var(--gray-600);">Sotilgan:</div>
                                    <div style="font-weight: 600; font-size: 0.9rem;"><?php echo $product['purchases']; ?></div>
                                </div>
                            </div>
                            
                            <form method="POST" style="display: flex; gap: 0.4rem; margin-top: 0.875rem;">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <div style="flex: 1;">
                                    <select name="quantity" style="width: 100%; padding: 0.6rem; border: 2px solid var(--gray-300); border-radius: var(--radius); font-size: 0.9rem;">
                                        <?php for ($i = 1; $i <= 10; $i++): ?>
                                        <option value="<?php echo $i; ?>"><?php echo $i; ?> ta</option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <button type="submit" name="add_to_cart" class="btn btn-primary" style="flex: 2; padding: 0.6rem;">
                                    <i class="fas fa-cart-plus"></i> Savatga qo'shish
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            <?php
                break;
                
                case 'cart':
            ?>
                <!-- CART PAGE -->
                <div class="page active">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <h2 style="color: var(--gray-800); font-size: 1.125rem;">
                            <i class="fas fa-shopping-cart"></i> Savatcham
                        </h2>
                        <button class="btn btn-outline" onclick="clearCart()" style="padding: 0.4rem 0.8rem;">
                            <i class="fas fa-trash"></i> Tozalash
                        </button>
                    </div>
                    
                    <?php if (empty($_SESSION['cart'])): ?>
                        <div style="text-align: center; padding: 2rem 1rem; color: var(--gray-500);">
                            <i class="fas fa-shopping-cart" style="font-size: 2.5rem; margin-bottom: 0.875rem;"></i>
                            <p>Savat bo'sh</p>
                            <button onclick="showPage('home')" class="btn btn-primary" style="margin-top: 0.875rem; padding: 0.6rem;">
                                <i class="fas fa-shopping-bag"></i> Mahsulotlar sahifasiga o'tish
                            </button>
                        </div>
                    <?php else: ?>
                        <?php foreach ($_SESSION['cart'] as $index => $item): 
                            $item_price = $item['price'] * (1 - $item['discount']/100);
                            $item_total = $item_price * $item['quantity'];
                        ?>
                        <div class="cart-item">
                            <div class="cart-item-image" style="background: url('<?php echo $item['image']; ?>') center/cover;"></div>
                            <div style="flex: 1;">
                                <div style="font-weight: 600; margin-bottom: 0.2rem; font-size: 0.9rem;"><?php echo $item['name']; ?></div>
                                <div style="color: var(--primary); font-weight: 700; margin-bottom: 0.4rem; font-size: 0.85rem;">
                                    $<?php echo number_format($item_price, 2); ?> × <?php echo $item['quantity']; ?> ta
                                </div>
                                <div style="display: flex; gap: 0.4rem; align-items: center;">
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="item_index" value="<?php echo $index; ?>">
                                        <button type="submit" name="remove_from_cart" class="btn btn-danger" style="padding: 0.25rem 0.5rem; font-size: 0.65rem;">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                    <span style="font-weight: 600; font-size: 0.9rem;">$<?php echo number_format($item_total, 2); ?></span>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        
                        <div class="cart-summary">
                            <div class="summary-item">
                                <span>Mahsulotlar:</span>
                                <span><?php echo getCartCount(); ?> ta</span>
                            </div>
                            <div class="summary-item">
                                <span>Jami summa:</span>
                                <span>$<?php echo number_format(calculateCartTotal(), 2); ?></span>
                            </div>
                            <div class="summary-item total">
                                <span>To'lov:</span>
                                <span>$<?php echo number_format(calculateCartTotal(), 2); ?></span>
                            </div>
                            <button onclick="showCheckoutPage()" class="btn btn-primary" style="width: 100%; margin-top: 0.875rem; padding: 0.875rem;">
                                <i class="fas fa-shopping-bag"></i> Buyurtma berish
                            </button>
                        </div>
                    <?php endif; ?>
                </div>

            <?php
                break;
                
                case 'checkout':
            ?>
                <!-- CHECKOUT PAGE -->
                <div class="page active">
                    <div style="margin-bottom: 1rem;">
                        <button class="btn btn-outline" onclick="history.back()" style="margin-bottom: 1rem; padding: 0.5rem;">
                            <i class="fas fa-arrow-left"></i> Orqaga
                        </button>
                        <h2 style="color: var(--gray-800); font-size: 1.125rem;">
                            <i class="fas fa-shopping-bag"></i> Buyurtma berish
                        </h2>
                    </div>
                    
                    <form method="POST" id="checkoutForm">
                        <input type="hidden" name="address_type" id="addressType" value="manual">
                        
                        <!-- Manzil kiritish usuli -->
                        <div class="checkout-section">
                            <h3 style="margin-bottom: 0.875rem; display: flex; align-items: center; gap: 0.4rem; font-size: 1rem;">
                                <i class="fas fa-map-marker-alt"></i> Yetkazib berish manzili
                            </h3>
                            
                            <div class="method-buttons">
                                <button type="button" class="method-btn active" onclick="selectMethod('manual')" id="manualMethodBtn">
                                    <i class="fas fa-keyboard"></i> Qo'lda kiritish
                                </button>
                                <button type="button" class="method-btn" onclick="selectMethod('map')" id="mapMethodBtn">
                                    <i class="fas fa-map"></i> Yandex Maps bilan belgilash
                                </button>
                            </div>
                            
                            <!-- Qo'lda kiritish -->
                            <div id="manualForm" style="display: block;">
                                <div class="form-group">
                                    <label>Viloyat</label>
                                    <select id="regionSelect" name="region" onchange="updateDistricts()" required style="padding: 0.6rem;">
                                        <option value="">Viloyatni tanlang</option>
                                        <?php foreach ($regions as $region => $districts): ?>
                                        <option value="<?php echo $region; ?>"><?php echo $region; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Tuman/Shahar</label>
                                    <select id="districtSelect" name="district" disabled required style="padding: 0.6rem;">
                                        <option value="">Avval viloyatni tanlang</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>To'liq manzil (ko'cha, uy, kvartira)</label>
                                    <textarea id="fullAddress" name="full_address" rows="2" placeholder="Ko'cha, uy, kvartira..." required style="padding: 0.6rem;"></textarea>
                                </div>
                            </div>
                            
                            <!-- Yandex Maps bilan belgilash -->
                            <div id="mapForm" style="display: none;">
                                <div id="mapContainer"></div>
                                <button type="button" class="btn btn-outline" onclick="showLocationPermissionModal()" style="width: 100%; margin-bottom: 0.875rem; padding: 0.6rem;" id="locateButton">
                                    <i class="fas fa-location-crosshairs"></i> Joylashuvni aniqlash
                                </button>
                                <div class="form-group">
                                    <label>Qo'shimcha manzil (ixtiyoriy):</label>
                                    <textarea id="mapAddress" name="address" rows="2" placeholder="Qo'shimcha manzil izoh..." style="padding: 0.6rem;"></textarea>
                                </div>
                                <input type="hidden" id="latitude" name="latitude">
                                <input type="hidden" id="longitude" name="longitude">
                                <div id="locationStatus" style="margin-top: 0.4rem; font-size: 0.85rem; display: none;">
                                    <i class="fas fa-check-circle" style="color: var(--success);"></i>
                                    <span>Joylashuv aniqlandi</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Ma'lumotlar -->
                        <div class="checkout-section">
                            <h3 style="margin-bottom: 0.875rem; display: flex; align-items: center; gap: 0.4rem; font-size: 1rem;">
                                <i class="fas fa-user"></i> Ma'lumotlaringiz
                            </h3>
                            <div class="form-group">
                                <label>Ism</label>
                                <input type="text" value="<?php echo $_SESSION['user_name']; ?>" readonly style="padding: 0.6rem;">
                            </div>
                            <div class="form-group">
                                <label>Telefon raqam *</label>
                                <input type="tel" name="phone" placeholder="+998901234567" required style="padding: 0.6rem;">
                            </div>
                            <div class="form-group">
                                <label>Izoh (ixtiyoriy)</label>
                                <textarea name="comment" rows="2" placeholder="Qo'shimcha izohlar..." style="padding: 0.6rem;"></textarea>
                            </div>
                        </div>
                        
                        <!-- To'lov usuli -->
                        <div class="checkout-section">
                            <h3 style="margin-bottom: 0.875rem; display: flex; align-items: center; gap: 0.4rem; font-size: 1rem;">
                                <i class="fas fa-credit-card"></i> To'lov usuli
                            </h3>
                            <div style="display: grid; gap: 0.4rem;">
                                <label style="display: flex; align-items: center; gap: 0.6rem; padding: 0.6rem; border: 2px solid var(--gray-300); border-radius: var(--radius); cursor: pointer;">
                                    <input type="radio" name="payment_method" value="Naqd pul" checked style="margin: 0;">
                                    <i class="fas fa-money-bill-wave" style="color: var(--success);"></i>
                                    <div>
                                        <div style="font-weight: 600; font-size: 0.9rem;">Naqd pul</div>
                                        <small style="color: var(--gray-500); font-size: 0.8rem;">Yetkazish vaqtida</small>
                                    </div>
                                </label>
                                <label style="display: flex; align-items: center; gap: 0.6rem; padding: 0.6rem; border: 2px solid var(--gray-300); border-radius: var(--radius); cursor: pointer;">
                                    <input type="radio" name="payment_method" value="Bank kartasi" style="margin: 0;">
                                    <i class="fas fa-credit-card" style="color: var(--primary);"></i>
                                    <div>
                                        <div style="font-weight: 600; font-size: 0.9rem;">Bank kartasi</div>
                                        <small style="color: var(--gray-500); font-size: 0.8rem;">Onlayn to'lov</small>
                                    </div>
                                </label>
                                <label style="display: flex; align-items: center; gap: 0.6rem; padding: 0.6rem; border: 2px solid var(--gray-300); border-radius: var(--radius); cursor: pointer;">
                                    <input type="radio" name="payment_method" value="Click" style="margin: 0;">
                                    <i class="fas fa-mobile-alt" style="color: var(--secondary);"></i>
                                    <div>
                                        <div style="font-weight: 600; font-size: 0.9rem;">Click</div>
                                        <small style="color: var(--gray-500); font-size: 0.8rem;">Click ilovasi orqali</small>
                                    </div>
                                </label>
                            </div>
                        </div>
                        
                        <!-- Buyurtma tasdiqlash -->
                        <div style="background: var(--white); border-radius: var(--radius); padding: 0.875rem; margin-top: 0.75rem; box-shadow: var(--shadow);">
                            <div style="display: flex; justify-content: space-between; font-weight: 700; font-size: 1rem; color: var(--primary);">
                                <span>Umumiy summa:</span>
                                <span>$<?php echo number_format(calculateCartTotal(), 2); ?></span>
                            </div>
                            <div style="margin-top: 0.875rem;">
                                <label style="display: flex; align-items: flex-start; gap: 0.4rem; font-size: 0.85rem;">
                                    <input type="checkbox" checked required style="margin-top: 0.2rem;">
                                    <span>Men <a href="#" style="color: var(--primary);">foydalanish shartlari</a> va <a href="#" style="color: var(--primary);">maxfiylik siyosati</a> bilan tanishdim va roziman</span>
                                </label>
                            </div>
                            <button type="submit" name="submit_order" class="btn btn-primary" style="width: 100%; margin-top: 0.875rem; padding: 0.875rem; font-size: 0.95rem;">
                                <i class="fas fa-check-circle"></i> BUYURTMA TASDIQLASH
                            </button>
                        </div>
                    </form>
                </div>

            <?php
                break;
                
                case 'order_confirmation':
                    $order_id = $_GET['order_id'] ?? '';
                    $order = $_SESSION['last_order'] ?? null;
            ?>
                <!-- ORDER CONFIRMATION PAGE -->
                <div class="page active">
                    <div class="confirmation-container">
                        <div class="confirmation-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h2 style="margin-bottom: 0.875rem; color: var(--gray-800); font-size: 1.25rem;">Buyurtmangiz qabul qilindi!</h2>
                        <p style="color: var(--gray-600); margin-bottom: 1.5rem; font-size: 0.9rem;">
                            Hurmatli <?php echo $_SESSION['user_name']; ?>, buyurtmangiz muvaffaqiyatli qabul qilindi. 
                            Tez orada operatorlarimiz siz bilan bog'lanadi.
                        </p>
                        
                        <?php if ($order): ?>
                        <div class="order-details">
                            <h3 style="margin-bottom: 0.875rem; color: var(--gray-800); font-size: 1.125rem;">Buyurtma ma'lumotlari:</h3>
                            <div style="display: grid; gap: 0.6rem;">
                                <div style="display: flex; justify-content: space-between; font-size: 0.9rem;">
                                    <span style="color: var(--gray-600);">Buyurtma raqami:</span>
                                    <span style="font-weight: 600;"><?php echo $order['id']; ?></span>
                                </div>
                                <div style="display: flex; justify-content: space-between; font-size: 0.9rem;">
                                    <span style="color: var(--gray-600);">Umumiy summa:</span>
                                    <span style="font-weight: 600; color: var(--primary);">$<?php echo number_format($order['total'], 2); ?></span>
                                </div>
                                <div style="display: flex; justify-content: space-between; font-size: 0.9rem;">
                                    <span style="color: var(--gray-600);">Yetkazib berish:</span>
                                    <span style="font-weight: 600;"><?php echo $order['address']; ?></span>
                                </div>
                                <div style="display: flex; justify-content: space-between; font-size: 0.9rem;">
                                    <span style="color: var(--gray-600);">To'lov usuli:</span>
                                    <span style="font-weight: 600;"><?php echo $order['payment_method']; ?></span>
                                </div>
                                <div style="display: flex; justify-content: space-between; font-size: 0.9rem;">
                                    <span style="color: var(--gray-600);">Buyurtma vaqti:</span>
                                    <span style="font-weight: 600;"><?php echo $order['created_at']; ?></span>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <div style="display: grid; gap: 0.75rem; margin-top: 1.5rem;">
                            <button onclick="showPage('home')" class="btn btn-primary" style="padding: 0.875rem;">
                                <i class="fas fa-shopping-cart"></i> Xaridni davom ettirish
                            </button>
                            <button onclick="showPage('orders')" class="btn btn-outline" style="padding: 0.875rem;">
                                <i class="fas fa-list"></i> Buyurtmalarimni ko'rish
                            </button>
                        </div>
                        
                        <div style="background: var(--primary-light); border-radius: var(--radius); padding: 0.875rem; margin-top: 1.5rem; color: var(--primary);">
                            <div style="display: flex; align-items: flex-start; gap: 0.6rem;">
                                <i class="fas fa-info-circle" style="font-size: 1.125rem;"></i>
                                <div style="font-size: 0.85rem;">
                                    Buyurtma holatini profil > Buyurtmalarim bo'limida kuzatishingiz mumkin
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            <?php
                break;
                
                case 'profile':
            ?>
                <!-- PROFILE PAGE -->
                <div class="page active">
                    <div style="background: var(--gradient-primary); color: var(--white); padding: 1.25rem; border-radius: var(--radius); margin-bottom: 0.75rem;">
                        <div style="width: 60px; height: 60px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 0.875rem;">
                            <i class="fas fa-user"></i>
                        </div>
                        <h2 style="margin-bottom: 0.2rem; font-size: 1.125rem;"><?php echo $_SESSION['user_name']; ?></h2>
                        <p style="opacity: 0.9; margin-bottom: 0.4rem; font-size: 0.9rem;"><?php echo isLoggedIn() ? ($_SESSION['user']['email'] ?? '') : 'Mehmon'; ?></p>
                        <div style="display: inline-flex; align-items: center; gap: 0.4rem; background: rgba(255,255,255,0.1); padding: 0.4rem 0.8rem; border-radius: var(--radius-full); font-size: 0.85rem;">
                            <i class="fas fa-crown" style="color: var(--warning);"></i>
                            <span><?php echo isLoggedIn() ? ($_SESSION['user']['loyalty_points'] ?? 0) : 0; ?> ball</span>
                        </div>
                    </div>
                    
                    <div style="background: var(--white); border-radius: var(--radius); padding: 0.875rem; margin-bottom: 0.75rem; box-shadow: var(--shadow);">
                        <h3 style="display: flex; align-items: center; gap: 0.4rem; margin-bottom: 0.875rem; color: var(--gray-800); font-size: 1rem;">
                            <i class="fas fa-shopping-bag"></i> Mening buyurtmalarim
                        </h3>
                        <div style="display: flex; align-items: center; gap: 0.6rem; padding: 0.6rem; border-radius: var(--radius); cursor: pointer; transition: all var(--transition);" 
                             onclick="showPage('orders')">
                            <div style="width: 32px; height: 32px; background: var(--primary-light); border-radius: var(--radius); display: flex; align-items: center; justify-content: center; color: var(--primary);">
                                <i class="fas fa-box"></i>
                            </div>
                            <div style="flex: 1;">
                                <div style="font-weight: 600; font-size: 0.9rem;">Buyurtmalar</div>
                                <small style="color: var(--gray-500); font-size: 0.8rem;">Barcha buyurtmalar tarixi</small>
                            </div>
                            <div style="background: var(--primary); color: var(--white); padding: 0.15rem 0.4rem; border-radius: var(--radius-full); font-size: 0.7rem; font-weight: 600;">
                                <?php echo isLoggedIn() ? count(getUserOrders(isset($_SESSION['user']['username']) ? $_SESSION['user']['username'] : 'guest')) : 0; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div style="background: var(--white); border-radius: var(--radius); padding: 0.875rem; margin-bottom: 0.75rem; box-shadow: var(--shadow);">
                        <h3 style="display: flex; align-items: center; gap: 0.4rem; margin-bottom: 0.875rem; color: var(--gray-800); font-size: 1rem;">
                            <i class="fas fa-heart"></i> Sevimlilar
                        </h3>
                        <div style="display: flex; align-items: center; gap: 0.6rem; padding: 0.6rem; border-radius: var(--radius); cursor: pointer; transition: all var(--transition);" 
                             onclick="showPage('favorites')">
                            <div style="width: 32px; height: 32px; background: var(--primary-light); border-radius: var(--radius); display: flex; align-items: center; justify-content: center; color: var(--primary);">
                                <i class="fas fa-heart"></i>
                            </div>
                            <div style="flex: 1;">
                                <div style="font-weight: 600; font-size: 0.9rem;">Sevimli mahsulotlar</div>
                                <small style="color: var(--gray-500); font-size: 0.8rem;">Saqlangan mahsulotlar</small>
                            </div>
                            <div style="background: var(--danger); color: var(--white); padding: 0.15rem 0.4rem; border-radius: var(--radius-full); font-size: 0.7rem; font-weight: 600;">
                                <?php echo getFavoritesCount(); ?>
                            </div>
                        </div>
                    </div>
                    
                    <div style="background: var(--white); border-radius: var(--radius); padding: 0.875rem; margin-bottom: 0.75rem; box-shadow: var(--shadow);">
                        <h3 style="display: flex; align-items: center; gap: 0.4rem; margin-bottom: 0.875rem; color: var(--gray-800); font-size: 1rem;">
                            <i class="fas fa-eye"></i> Ko'rilganlar
                        </h3>
                        <div style="display: flex; align-items: center; gap: 0.6rem; padding: 0.6rem; border-radius: var(--radius); cursor: pointer; transition: all var(--transition);" 
                             onclick="showPage('viewed')">
                            <div style="width: 32px; height: 32px; background: var(--primary-light); border-radius: var(--radius); display: flex; align-items: center; justify-content: center; color: var(--primary);">
                                <i class="fas fa-history"></i>
                            </div>
                            <div style="flex: 1;">
                                <div style="font-weight: 600; font-size: 0.9rem;">Oxirgi ko'rilganlar</div>
                                <small style="color: var(--gray-500); font-size: 0.8rem;">So'nggi ko'rgan mahsulotlaringiz</small>
                            </div>
                            <div style="background: var(--info); color: var(--white); padding: 0.15rem 0.4rem; border-radius: var(--radius-full); font-size: 0.7rem; font-weight: 600;">
                                <?php echo count($_SESSION['viewed']); ?>
                            </div>
                        </div>
                    </div>
                    
                    <?php if (isAdmin() || isAgent()): ?>
                    <div style="background: var(--white); border-radius: var(--radius); padding: 0.875rem; margin-bottom: 0.75rem; box-shadow: var(--shadow);">
                        <h3 style="display: flex; align-items: center; gap: 0.4rem; margin-bottom: 0.875rem; color: var(--gray-800); font-size: 1rem;">
                            <i class="fas fa-user-shield"></i> Boshqaruv paneli
                        </h3>
                        <div style="display: flex; align-items: center; gap: 0.6rem; padding: 0.6rem; border-radius: var(--radius); cursor: pointer; transition: all var(--transition); 
                             background: linear-gradient(135deg, rgba(106,0,255,0.1), rgba(0,201,167,0.1));"
                             onclick="window.location.href='admin.php'">
                            <div style="width: 32px; height: 32px; background: linear-gradient(135deg, #6a00ff, #00c9a7); border-radius: var(--radius); display: flex; align-items: center; justify-content: center; color: white;">
                                <i class="fas fa-cogs"></i>
                            </div>
                            <div style="flex: 1;">
                                <div style="font-weight: 700; color: #6a00ff; font-size: 0.9rem;">Admin panelga o'tish</div>
                                <small style="color: var(--gray-500); font-size: 0.8rem;">Mahsulot va buyurtmalarni boshqarish</small>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ((isAdmin() || isAgent()) && $_SESSION['unread_notifications'] > 0): ?>
                    <div style="background: var(--white); border-radius: var(--radius); padding: 0.875rem; margin-bottom: 0.75rem; box-shadow: var(--shadow); border-left: 4px solid var(--notification-color);">
                        <h3 style="display: flex; align-items: center; gap: 0.4rem; margin-bottom: 0.875rem; color: var(--gray-800); font-size: 1rem;">
                            <i class="fas fa-bell" style="color: var(--notification-color);"></i> Yangi xabarlar
                        </h3>
                        <div style="display: flex; align-items: center; gap: 0.6rem; padding: 0.6rem; border-radius: var(--radius); cursor: pointer; transition: all var(--transition); 
                             background: linear-gradient(135deg, rgba(255,158,0,0.1), rgba(255,255,255,1));"
                             onclick="showPage('notifications')">
                            <div style="width: 32px; height: 32px; background: linear-gradient(135deg, #ff9e00, #ff6b00); border-radius: var(--radius); display: flex; align-items: center; justify-content: center; color: white;">
                                <i class="fas fa-bell"></i>
                            </div>
                            <div style="flex: 1;">
                                <div style="font-weight: 700; color: #ff9e00; font-size: 0.9rem;">Xabarlar</div>
                                <small style="color: var(--gray-500); font-size: 0.8rem;">Yangi xabarlarni ko'rish</small>
                            </div>
                            <div style="background: var(--notification-color); color: var(--white); padding: 0.15rem 0.4rem; border-radius: var(--radius-full); font-size: 0.7rem; font-weight: 600; animation: pulse 2s infinite;">
                                <?php echo $_SESSION['unread_notifications']; ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <div style="background: var(--white); border-radius: var(--radius); padding: 0.875rem; margin-bottom: 0.75rem; box-shadow: var(--shadow);">
                        <h3 style="display: flex; align-items: center; gap: 0.4rem; margin-bottom: 0.875rem; color: var(--gray-800); font-size: 1rem;">
                            <i class="fas fa-user-cog"></i> Shaxsiy kabinet
                        </h3>
                        <div style="display: flex; align-items: center; gap: 0.6rem; padding: 0.6rem; border-radius: var(--radius); cursor: pointer; transition: all var(--transition);" 
                             onclick="changeName()">
                            <div style="width: 32px; height: 32px; background: var(--primary-light); border-radius: var(--radius); display: flex; align-items: center; justify-content: center; color: var(--primary);">
                                <i class="fas fa-exchange-alt"></i>
                            </div>
                            <div style="flex: 1;">
                                <div style="font-weight: 600; font-size: 0.9rem;">Ismni o'zgartirish</div>
                                <small style="color: var(--gray-500); font-size: 0.8rem;">Yangi ism kiriting</small>
                            </div>
                        </div>
                    </div>
                    
                    <div style="background: var(--white); border-radius: var(--radius); padding: 0.875rem; box-shadow: var(--shadow);">
                        <div style="display: flex; align-items: center; gap: 0.6rem; padding: 0.6rem; border-radius: var(--radius); cursor: pointer; transition: all var(--transition); 
                             color: var(--danger);"
                             onclick="logout()">
                            <div style="width: 32px; height: 32px; background: rgba(239,71,111,0.1); border-radius: var(--radius); display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-sign-out-alt"></i>
                            </div>
                            <div style="flex: 1;">
                                <div style="font-weight: 600; font-size: 0.9rem;">Chiqish</div>
                                <small style="font-size: 0.8rem;">Hisobdan chiqish</small>
                            </div>
                        </div>
                    </div>
                </div>

            <?php
                break;
                
                case 'orders':
                    $user_orders = isLoggedIn() ? getUserOrders(isset($_SESSION['user']['username']) ? $_SESSION['user']['username'] : 'guest') : [];
            ?>
                <!-- ORDERS PAGE -->
                <div class="page active">
                    <div style="margin-bottom: 1rem;">
                        <button class="btn btn-outline" onclick="showPage('profile')" style="padding: 0.5rem;">
                            <i class="fas fa-arrow-left"></i> Profilga qaytish
                        </button>
                        <h2 style="margin-top: 1rem; color: var(--gray-800); font-size: 1.25rem;">
                            <i class="fas fa-shopping-bag"></i> Buyurtmalar tarixi
                        </h2>
                    </div>
                    
                    <?php if (empty($user_orders)): ?>
                        <div class="empty-state">
                            <i class="fas fa-box-open"></i>
                            <p>Hali buyurtmalaringiz yo'q</p>
                            <button onclick="showPage('home')" class="btn btn-primary" style="margin-top: 0.875rem; padding: 0.6rem;">
                                <i class="fas fa-shopping-cart"></i> Xarid qilishni boshlash
                            </button>
                        </div>
                    <?php else: ?>
                        <?php foreach (array_reverse($user_orders) as $order): ?>
                        <div class="order-card <?php echo strtolower($order['status']); ?>">
                            <div class="order-header">
                                <div>
                                    <div style="font-weight: 700; color: var(--gray-800); font-size: 0.95rem;"><?php echo $order['id']; ?></div>
                                    <div style="font-size: 0.85rem; color: var(--gray-600);"><?php echo $order['created_at']; ?></div>
                                </div>
                                <div class="order-status <?php echo strtolower($order['status']); ?>">
                                    <?php echo $order['status']; ?>
                                </div>
                            </div>
                            
                            <div style="margin: 0.6rem 0;">
                                <div style="font-size: 0.85rem; color: var(--gray-600);">
                                    <?php echo count($order['items']); ?> ta mahsulot
                                </div>
                                <div style="font-size: 1rem; font-weight: 700; color: var(--primary); margin-top: 0.2rem;">
                                    $<?php echo number_format($order['total'], 2); ?>
                                </div>
                            </div>
                            
                            <div style="font-size: 0.85rem; color: var(--gray-600);">
                                <i class="fas fa-map-marker-alt"></i> <?php echo $order['address']; ?>
                            </div>
                            
                            <div style="display: flex; gap: 0.4rem; margin-top: 0.875rem;">
                                <button onclick="viewOrderDetails('<?php echo $order['id']; ?>')" class="btn btn-outline" style="flex: 1; padding: 0.4rem; font-size: 0.75rem;">
                                    <i class="fas fa-eye"></i> Batafsil
                                </button>
                                <?php if ($order['status'] == 'Yangi'): ?>
                                <button onclick="cancelOrder('<?php echo $order['id']; ?>')" class="btn btn-danger" style="flex: 1; padding: 0.4rem; font-size: 0.75rem;">
                                    <i class="fas fa-times"></i> Bekor qilish
                                </button>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

            <?php
                break;
                
                case 'favorites':
                    $favorite_products = getFavoriteProducts();
            ?>
                <!-- FAVORITES PAGE -->
                <div class="page active">
                    <div style="margin-bottom: 1rem;">
                        <button class="btn btn-outline" onclick="showPage('profile')" style="padding: 0.5rem;">
                            <i class="fas fa-arrow-left"></i> Profilga qaytish
                        </button>
                        <h2 style="margin-top: 1rem; color: var(--gray-800); font-size: 1.25rem;">
                            <i class="fas fa-heart"></i> Sevimli mahsulotlar
                        </h2>
                    </div>
                    
                    <?php if (empty($favorite_products)): ?>
                        <div class="empty-state">
                            <i class="fas fa-heart-broken"></i>
                            <p>Sevimlilar ro'yxati bo'sh</p>
                            <button onclick="showPage('home')" class="btn btn-primary" style="margin-top: 0.875rem; padding: 0.6rem;">
                                <i class="fas fa-shopping-cart"></i> Mahsulotlar sahifasiga o'tish
                            </button>
                        </div>
                    <?php else: ?>
                        <div class="products-grid">
                            <?php foreach ($favorite_products as $product): ?>
                            <div class="product-card" onclick="showProductDetail('<?php echo $product['id']; ?>')">
                                <div class="product-image" style="height: 120px; background: url('<?php echo $product['image']; ?>') center/cover;">
                                    <?php if ($product['discount'] > 0): ?>
                                    <div class="product-badge">-<?php echo $product['discount']; ?>%</div>
                                    <?php endif; ?>
                                </div>
                                <div class="product-info">
                                    <div class="product-title"><?php echo $product['name']; ?></div>
                                    <div class="product-price">$<?php echo number_format($product['price'] * (1 - $product['discount']/100), 2); ?></div>
                                    <div class="product-actions">
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" name="add_to_cart" class="btn btn-primary btn-small">
                                                <i class="fas fa-cart-plus"></i>
                                            </button>
                                        </form>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                            <button type="submit" name="remove_from_favorites" class="btn btn-danger btn-small">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

            <?php
                break;
                
                case 'viewed':
                    $viewed_products = getViewedProducts();
            ?>
                <!-- VIEWED PRODUCTS PAGE -->
                <div class="page active">
                    <div style="margin-bottom: 1rem;">
                        <button class="btn btn-outline" onclick="showPage('profile')" style="padding: 0.5rem;">
                            <i class="fas fa-arrow-left"></i> Profilga qaytish
                        </button>
                        <h2 style="margin-top: 1rem; color: var(--gray-800); font-size: 1.25rem;">
                            <i class="fas fa-eye"></i> Oxirgi ko'rilganlar
                        </h2>
                    </div>
                    
                    <?php if (empty($viewed_products)): ?>
                        <div class="empty-state">
                            <i class="fas fa-eye-slash"></i>
                            <p>Hali hech qanday mahsulot ko'rilmagan</p>
                            <button onclick="showPage('home')" class="btn btn-primary" style="margin-top: 0.875rem; padding: 0.6rem;">
                                <i class="fas fa-shopping-cart"></i> Mahsulotlar sahifasiga o'tish
                            </button>
                        </div>
                    <?php else: ?>
                        <div class="products-grid">
                            <?php foreach ($viewed_products as $product): ?>
                            <div class="product-card" onclick="showProductDetail('<?php echo $product['id']; ?>')">
                                <div class="product-image" style="height: 120px; background: url('<?php echo $product['image']; ?>') center/cover;">
                                    <?php if ($product['discount'] > 0): ?>
                                    <div class="product-badge">-<?php echo $product['discount']; ?>%</div>
                                    <?php endif; ?>
                                </div>
                                <div class="product-info">
                                    <div class="product-title"><?php echo $product['name']; ?></div>
                                    <div class="product-price">$<?php echo number_format($product['price'] * (1 - $product['discount']/100), 2); ?></div>
                                    <div class="product-actions">
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" name="add_to_cart" class="btn btn-primary btn-small">
                                                <i class="fas fa-cart-plus"></i>
                                            </button>
                                        </form>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                            <button type="submit" name="add_to_favorites" class="btn btn-outline btn-small">
                                                <i class="fas fa-heart<?php echo in_array($product['id'], $_SESSION['favorites']) ? ' text-danger' : ''; ?>"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

            <?php
                break;
                
                case 'notifications':
                    if (!isAdmin() && !isAgent()) {
                        header('Location: ?page=profile');
                        exit;
                    }
                    
                    $notifications = getUserNotifications();
            ?>
                <!-- NOTIFICATIONS PAGE -->
                <div class="page active">
                    <div style="margin-bottom: 1rem;">
                        <button class="btn btn-outline" onclick="showPage('profile')" style="padding: 0.5rem;">
                            <i class="fas fa-arrow-left"></i> Profilga qaytish
                        </button>
                        <h2 style="margin-top: 1rem; color: var(--gray-800); font-size: 1.25rem;">
                            <i class="fas fa-bell" style="color: var(--notification-color);"></i> Xabarlar
                        </h2>
                    </div>
                    
                    <div class="notifications-section">
                        <?php if (empty($notifications)): ?>
                            <div class="empty-state">
                                <i class="fas fa-bell-slash"></i>
                                <p>Hozircha xabarlar yo'q</p>
                            </div>
                        <?php else: ?>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.875rem;">
                                <div>
                                    <span style="font-weight: 600; color: var(--gray-700);">Jami xabarlar: <?php echo count($notifications); ?></span>
                                    <span style="color: var(--notification-color); font-weight: 600; margin-left: 1rem;">
                                        Yangi: <?php echo $_SESSION['unread_notifications']; ?>
                                    </span>
                                </div>
                                <form method="POST">
                                    <button type="submit" name="mark_all_as_read" class="btn btn-notification" style="padding: 0.4rem 0.8rem; font-size: 0.75rem;">
                                        <i class="fas fa-check-double"></i> Barchasini o'qilgan qilish
                                    </button>
                                </form>
                            </div>
                            
                            <?php foreach ($notifications as $notification): 
                                $is_read = false;
                                $user_id = isset($_SESSION['user']['username']) ? $_SESSION['user']['username'] : 'guest';
                                if (isset($notification['read_by']) && in_array($user_id, $notification['read_by'])) {
                                    $is_read = true;
                                }
                            ?>
                            <div class="notification-card <?php echo $is_read ? 'read' : 'unread'; ?>" onclick="viewNotification('<?php echo $notification['id']; ?>', '<?php echo $notification['order_id']; ?>')">
                                <div class="notification-header">
                                    <div class="notification-title">
                                        <?php 
                                        $icon = 'fa-bell';
                                        if ($notification['type'] == 'new_order') $icon = 'fa-shopping-cart';
                                        elseif ($notification['type'] == 'order_accepted') $icon = 'fa-user-check';
                                        elseif ($notification['type'] == 'order_completed') $icon = 'fa-check-circle';
                                        ?>
                                        <i class="fas <?php echo $icon; ?>"></i>
                                        <?php echo $notification['title']; ?>
                                    </div>
                                    <div class="notification-time">
                                        <?php echo date('H:i, d.m.Y', strtotime($notification['created_at'])); ?>
                                    </div>
                                </div>
                                
                                <div class="notification-message">
                                    <?php echo $notification['message']; ?>
                                </div>
                                
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 0.4rem;">
                                    <div>
                                        <span class="notification-type <?php echo $notification['type']; ?>">
                                            <?php 
                                            if ($notification['type'] == 'new_order') echo 'Yangi buyurtma';
                                            elseif ($notification['type'] == 'order_accepted') echo 'Buyurtma qabul qilindi';
                                            elseif ($notification['type'] == 'order_completed') echo 'Buyurtma yakunlandi';
                                            else echo $notification['type'];
                                            ?>
                                        </span>
                                        <?php if ($notification['order_id']): ?>
                                        <span style="font-size: 0.75rem; color: var(--gray-600); margin-left: 0.4rem;">
                                            Buyurtma: <?php echo $notification['order_id']; ?>
                                        </span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <?php if (!$is_read): ?>
                                    <form method="POST" onclick="event.stopPropagation();">
                                        <input type="hidden" name="notification_id" value="<?php echo $notification['id']; ?>">
                                        <button type="submit" name="mark_as_read" class="btn btn-success" style="padding: 0.2rem 0.4rem; font-size: 0.65rem;">
                                            <i class="fas fa-check"></i> O'qildi
                                        </button>
                                    </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

            <?php
                break;
                
                default:
                    header('Location: ?page=home');
                    exit;
            endswitch;
            ?>
        </div>

        <!-- Bottom Navigation -->
        <div class="bottom-nav">
            <button class="nav-item <?php echo $page == 'home' ? 'active' : ''; ?>" onclick="showPage('home')">
                <div class="nav-icon"><i class="fas fa-home"></i></div>
                <span class="nav-label">Bosh sahifa</span>
            </button>
            <button class="nav-item <?php echo $page == 'products' ? 'active' : ''; ?>" onclick="showPage('products')">
                <div class="nav-icon"><i class="fas fa-th-large"></i></div>
                <span class="nav-label">Katalog</span>
            </button>
            <button class="nav-item <?php echo $page == 'cart' ? 'active' : ''; ?>" onclick="showPage('cart')">
                <div class="nav-icon"><i class="fas fa-shopping-cart"></i>
                    <?php if (getCartCount() > 0): ?>
                    <span class="nav-badge"><?php echo getCartCount(); ?></span>
                    <?php endif; ?>
                </div>
                <span class="nav-label">Savatcha</span>
            </button>
            <button class="nav-item <?php echo $page == 'profile' ? 'active' : ''; ?>" onclick="showPage('profile')">
                <div class="nav-icon"><i class="fas fa-user"></i>
                    <?php if ((isAdmin() || isAgent()) && $_SESSION['unread_notifications'] > 0): ?>
                    <span class="notification-badge"><?php echo $_SESSION['unread_notifications']; ?></span>
                    <?php endif; ?>
                </div>
                <span class="nav-label">Profil</span>
            </button>
        </div>
    </div>

    <!-- MODALS -->
    <!-- Change Name Modal -->
    <div id="nameModal" class="modal">
        <div class="modal-content">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.875rem;">
                <h3 style="font-size: 1.125rem;">Ismni o'zgartirish</h3>
                <button onclick="closeModal('nameModal')" style="background: none; border: none; font-size: 1.25rem; cursor: pointer; color: var(--gray-500);">&times;</button>
            </div>
            <form method="POST">
                <div class="form-group">
                    <label>Yangi ism</label>
                    <input type="text" name="new_name" required style="padding: 0.6rem;">
                </div>
                <button type="submit" name="change_name" class="btn btn-primary" style="width: 100%; padding: 0.6rem;">
                    Saqlash
                </button>
            </form>
        </div>
    </div>

    <!-- Admin Product Detail Modal -->
    <div id="adminProductModal" class="modal">
        <div class="modal-content">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.875rem;">
                <h3 style="font-size: 1.125rem;">Mahsulot tafsilotlari</h3>
                <button onclick="closeModal('adminProductModal')" style="background: none; border: none; font-size: 1.25rem; cursor: pointer; color: var(--gray-500);">&times;</button>
            </div>
            <div id="adminProductContent">
                <!-- Mahsulot ma'lumotlari bu yerga yuklanadi -->
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    <div id="toastContainer" style="position: fixed; top: 20px; right: 20px; z-index: 2000;"></div>

    <!-- Message Display -->
    <?php if ($message): ?>
    <div class="notification-alert <?php echo $message_type; ?>" id="messageBox">
        <i class="fas fa-<?php echo $message_type == 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
        <span><?php echo $message; ?></span>
    </div>
    <script>
        setTimeout(() => {
            const messageBox = document.getElementById('messageBox');
            if (messageBox) {
                messageBox.style.opacity = '0';
                setTimeout(() => messageBox.remove(), 300);
            }
        }, 3000);
    </script>
    <?php endif; ?>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet@1.2.0/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-geosearch@3.0.0/dist/geosearch.min.js"></script>
    <!-- Yandex Maps Leaflet Plugin -->
    <script src="https://unpkg.com/leaflet-yandex@1.0.1/dist/leaflet-yandex.js"></script>
    
    <script>
        // JavaScript Functions
        let map = null;
        let marker = null;
        let currentMethod = 'manual';
        let hasLocationPermission = false;

        function showToast(message, type = 'info', title = '') {
            const toastContainer = document.getElementById('toastContainer');
            const toast = document.createElement('div');
            toast.className = `toast ${type}`;
            
            const icon = type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle';
            
            toast.innerHTML = `
                <div class="toast-icon">
                    <i class="fas fa-${icon}"></i>
                </div>
                <div class="toast-content">
                    ${title ? `<div class="toast-title">${title}</div>` : ''}
                    <div class="toast-message">${message}</div>
                </div>
            `;
            
            toastContainer.appendChild(toast);
            
            setTimeout(() => {
                toast.classList.add('show');
            }, 100);
            
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 300);
            }, 5000);
        }

        function showPage(page) {
            window.location.href = '?page=' + page;
        }

        function showCategory(category) {
            window.location.href = '?page=products&category=' + encodeURIComponent(category);
        }

        function showProductDetail(productId) {
            window.location.href = '?page=product&id=' + productId;
        }

        function showAdminProductDetail(productId) {
            fetch(`?ajax=get_product_details&id=${productId}`)
                .then(response => response.text())
                .then(data => {
                    document.getElementById('adminProductContent').innerHTML = data;
                    document.getElementById('adminProductModal').style.display = 'flex';
                })
                .catch(error => {
                    console.error('Error loading product details:', error);
                    showToast('Mahsulot ma\'lumotlarini yuklashda xatolik', 'error');
                });
        }

        function showCheckoutPage() {
            if (<?php echo getCartCount(); ?> === 0) {
                showToast('Savat bo\'sh!', 'error');
                return;
            }
            showPage('checkout');
        }

        function selectMethod(method) {
            currentMethod = method;
            document.querySelectorAll('.method-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            const manualBtn = document.getElementById('manualMethodBtn');
            const mapBtn = document.getElementById('mapMethodBtn');
            
            if (method === 'manual') {
                if (manualBtn) manualBtn.classList.add('active');
                document.getElementById('addressType').value = 'manual';
            } else {
                if (mapBtn) mapBtn.classList.add('active');
                document.getElementById('addressType').value = 'map';
            }
            
            document.getElementById('manualForm').style.display = method === 'manual' ? 'block' : 'none';
            document.getElementById('mapForm').style.display = method === 'map' ? 'block' : 'none';
            
            if (method === 'map' && !map) {
                setTimeout(initMap, 100);
            }
        }

        function showLocationPermissionModal() {
            document.getElementById('locationPermissionModal').style.display = 'flex';
        }

        function hideLocationPermissionModal() {
            document.getElementById('locationPermissionModal').style.display = 'none';
        }

        function requestLocationPermission() {
            if (!navigator.geolocation) {
                showToast("Geolocation qo'llab-quvvatlanmaydi", 'error');
                hideLocationPermissionModal();
                return;
            }
            
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    hasLocationPermission = true;
                    hideLocationPermissionModal();
                    getCurrentLocation(position);
                    
                    const locateBtn = document.getElementById('locateButton');
                    if (locateBtn) {
                        locateBtn.innerHTML = '<i class="fas fa-check-circle"></i> Joylashuv aniqlandi';
                        locateBtn.style.background = 'var(--primary-light)';
                        locateBtn.style.borderColor = 'var(--primary)';
                        locateBtn.style.color = 'var(--primary)';
                    }
                    
                    const locationStatus = document.getElementById('locationStatus');
                    if (locationStatus) {
                        locationStatus.style.display = 'flex';
                    }
                    
                    showToast('Joylashuv muvaffaqiyatli aniqlandi', 'success');
                },
                function(error) {
                    hideLocationPermissionModal();
                    let errorMessage = "Joylashuvni olishda xatolik: ";
                    if (error.code === error.PERMISSION_DENIED) {
                        errorMessage = "GPS ruxsati rad etildi. Iltimos, brauzer sozlamalaridan ruxsat bering.";
                    } else if (error.code === error.POSITION_UNAVAILABLE) {
                        errorMessage = "Joylashuv ma'lumotlari mavjud emas.";
                    } else if (error.code === error.TIMEOUT) {
                        errorMessage = "Joylashuvni olish vaqti tugadi.";
                    }
                    showToast(errorMessage, 'error');
                },
                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                }
            );
        }

        function getCurrentLocation(position = null) {
            if (position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                
                if (map) {
                    map.setView([lat, lng], 15);
                    if (marker) {
                        marker.setLatLng([lat, lng]);
                    } else {
                        marker = L.marker([lat, lng], {draggable: true}).addTo(map);
                    }
                    
                    document.getElementById('latitude').value = lat;
                    document.getElementById('longitude').value = lng;
                    updateAddressFromCoords(lat, lng);
                }
            } else {
                showLocationPermissionModal();
            }
        }

        function initMap() {
            // Yandex Maps bilan map yaratish
            map = L.map('mapContainer').setView([41.311081, 69.240562], 12);
            
            // Yandex Maps tile layer
            if (typeof L.yandex !== 'undefined') {
                L.yandex({
                    type: 'map',
                    lang: 'uz_UZ'
                }).addTo(map);
            } else {
                // Fallback to OpenStreetMap
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(map);
            }
            
            // O'zbekistondagi asosiy shaharlar markerlari
            const cities = <?php echo json_encode($db['locations']); ?>;
            Object.entries(cities).forEach(([city, coords]) => {
                L.marker([coords.lat, coords.lng])
                    .bindPopup(`<b>${city}</b><br>Hydroline yetkazib berish punkti`)
                    .addTo(map);
            });
            
            // Dragable marker
            marker = L.marker([41.311081, 69.240562], {
                draggable: true
            }).addTo(map);
            
            marker.bindPopup('<b>Sizning manzilingiz</b><br>Marker joylashuvini o\'zgartirishingiz mumkin').openPopup();
            
            marker.on('dragend', function(e) {
                const latlng = marker.getLatLng();
                document.getElementById('latitude').value = latlng.lat;
                document.getElementById('longitude').value = latlng.lng;
                updateAddressFromCoords(latlng.lat, latlng.lng);
                
                // Markerni yangilash
                marker.bindPopup('<b>Sizning manzilingiz</b><br>' + 
                               latlng.lat.toFixed(6) + ', ' + latlng.lng.toFixed(6)).openPopup();
            });
            
            // Map click event
            map.on('click', function(e) {
                const latlng = e.latlng;
                marker.setLatLng(latlng);
                document.getElementById('latitude').value = latlng.lat;
                document.getElementById('longitude').value = latlng.lng;
                updateAddressFromCoords(latlng.lat, latlng.lng);
                
                marker.bindPopup('<b>Sizning manzilingiz</b><br>' + 
                               latlng.lat.toFixed(6) + ', ' + latlng.lng.toFixed(6)).openPopup();
            });
            
            document.getElementById('latitude').value = 41.311081;
            document.getElementById('longitude').value = 69.240562;
            
            // Xarita yuklagandan keyin xabar
            setTimeout(() => {
                showToast('Xarita muvaffaqiyatli yuklandi', 'success', 'Xarita tayyor');
            }, 1000);
        }

        function updateAddressFromCoords(lat, lng) {
            // Yandex Geocoder yoki OpenStreetMap orqali manzilni olish
            fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=16&addressdetails=1`)
                .then(response => response.json())
                .then(data => {
                    if (data.display_name) {
                        const mapAddress = document.getElementById('mapAddress');
                        if (mapAddress) {
                            mapAddress.value = data.display_name;
                        }
                        
                        // Yandex Maps havolasini yaratish
                        const yandexMapUrl = `https://yandex.uz/maps/?ll=${lng},${lat}&z=15&pt=${lng},${lat}`;
                        const yandexLink = document.createElement('a');
                        yandexLink.href = yandexMapUrl;
                        yandexLink.target = '_blank';
                        yandexLink.innerHTML = 'Yandex Maps da ochish';
                        yandexLink.style.display = 'block';
                        yandexLink.style.marginTop = '5px';
                        yandexLink.style.color = 'var(--primary)';
                        
                        // Eski havolani o'chirish va yangisini qo'shish
                        const existingLink = document.getElementById('yandexMapLink');
                        if (existingLink) existingLink.remove();
                        
                        const mapLinkContainer = document.createElement('div');
                        mapLinkContainer.id = 'yandexMapLink';
                        mapLinkContainer.innerHTML = `<i class="fas fa-map-marked-alt"></i> `;
                        mapLinkContainer.appendChild(yandexLink);
                        
                        const locationStatus = document.getElementById('locationStatus');
                        if (locationStatus) {
                            locationStatus.appendChild(mapLinkContainer);
                        }
                    }
                })
                .catch(() => {
                    const mapAddress = document.getElementById('mapAddress');
                    if (mapAddress) {
                        mapAddress.value = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
                    }
                });
        }

        function updateDistricts() {
            const regionSelect = document.getElementById('regionSelect');
            const districtSelect = document.getElementById('districtSelect');
            const districts = <?php echo json_encode($regions); ?>;
            
            if (regionSelect && districtSelect && regionSelect.value && districts[regionSelect.value]) {
                const region = regionSelect.value;
                districtSelect.innerHTML = '<option value="">Tuman/Shahar tanlang</option>';
                districts[region].forEach(district => {
                    districtSelect.innerHTML += `<option value="${district}">${district}</option>`;
                });
                districtSelect.disabled = false;
            } else if (districtSelect) {
                districtSelect.innerHTML = '<option value="">Avval viloyatni tanlang</option>';
                districtSelect.disabled = true;
            }
        }

        function changeName() {
            document.getElementById('nameModal').style.display = 'flex';
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.style.display = 'none';
            }
        }

        function logout() {
            if (confirm('Hisobdan chiqishni istaysizmi?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = '<input type="hidden" name="logout_action" value="1">';
                document.body.appendChild(form);
                form.submit();
            }
        }

        function clearCart() {
            if (confirm('Savatni tozalashni istaysizmi?')) {
                window.location.href = '?action=clear_cart';
            }
        }

        function viewOrderDetails(orderId) {
            showToast('Buyurtma ID: ' + orderId, 'info', 'Buyurtma tafsilotlari');
        }

        function viewNotification(notificationId, orderId) {
            showPage('notifications');
        }

        function cancelOrder(orderId) {
            if (confirm('Bu buyurtmani bekor qilishni istaysizmi?')) {
                showToast('Buyurtma bekor qilindi: ' + orderId, 'success');
            }
        }

        function searchProducts(query) {
            if (query.trim()) {
                showToast('Qidiruv natijalari: ' + query, 'info');
            }
        }

        // Document ready
        document.addEventListener('DOMContentLoaded', function() {
            <?php if ($page == 'checkout'): ?>
                setTimeout(initMap, 100);
                // Viloyat selectorini sozlash
                const regionSelect = document.getElementById('regionSelect');
                if (regionSelect) {
                    regionSelect.addEventListener('change', updateDistricts);
                }
            <?php endif; ?>
            
            const message = document.getElementById('messageBox');
            if (message) {
                setTimeout(() => {
                    message.style.opacity = '0';
                    setTimeout(() => message.remove(), 300);
                }, 3000);
            }
            
            // Form validation for checkout
            const checkoutForm = document.getElementById('checkoutForm');
            if (checkoutForm) {
                checkoutForm.addEventListener('submit', function(e) {
                    const regionSelect = document.getElementById('regionSelect');
                    const districtSelect = document.getElementById('districtSelect');
                    const fullAddress = document.getElementById('fullAddress');
                    const phone = this.querySelector('input[name="phone"]');
                    
                    if (currentMethod === 'manual') {
                        if (!regionSelect.value) {
                            e.preventDefault();
                            showToast('Iltimos, viloyatni tanlang', 'error');
                            regionSelect.focus();
                            return;
                        }
                        
                        if (!districtSelect.value) {
                            e.preventDefault();
                            showToast('Iltimos, tuman/shaharni tanlang', 'error');
                            districtSelect.focus();
                            return;
                        }
                        
                        if (!fullAddress.value.trim()) {
                            e.preventDefault();
                            showToast('Iltimos, to\'liq manzilni kiriting', 'error');
                            fullAddress.focus();
                            return;
                        }
                    }
                    
                    if (!phone.value.trim()) {
                        e.preventDefault();
                        showToast('Iltimos, telefon raqamingizni kiriting', 'error');
                        phone.focus();
                        return;
                    }
                    
                    // Phone number validation
                    const phoneRegex = /^\+998\d{9}$/;
                    if (!phoneRegex.test(phone.value.trim())) {
                        e.preventDefault();
                        showToast('Iltimos, to\'g\'ri telefon raqam kiriting (masalan: +998901234567)', 'error');
                        phone.focus();
                        return;
                    }
                });
            }
            
            // Yandex Maps leaflet-yandex plugin mavjudligini tekshirish
            if (typeof L.yandex === 'undefined') {
                console.warn('Yandex Maps plugin yuklanmadi! Iltimos, internet aloqasini tekshiring.');
                // Alternativ map yuklash - OpenStreetMap
                if (document.getElementById('mapContainer') && !map) {
                    map = L.map('mapContainer').setView([41.311081, 69.240562], 12);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '© OpenStreetMap contributors'
                    }).addTo(map);
                }
            }
        });
    </script>
</body>
</html>
<?php ob_end_flush(); ?>
