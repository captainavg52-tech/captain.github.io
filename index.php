<!DOCTYPE html>
<html lang="hi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fabroli Enterprises | Premium Bed Linens Store</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@1,600&family=Montserrat:wght@300;400;600;800&display=swap');
        
        body { 
            font-family: 'Montserrat', sans-serif; 
            background: linear-gradient(135deg, #f1f5f1 0%, #fdfbf6 100%);
            color: #1a1a1a; 
            overflow-x: hidden; 
        }
        .font-luxury { font-family: 'Cormorant Garamond', serif; }
        
        header {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(197, 160, 89, 0.1);
        }

        .admin-login-btn {
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #001f3f;
            border: 1px solid #001f3f;
            padding: 8px 16px;
            border-radius: 4px;
            transition: all 0.3s ease;
        }
        .admin-login-btn:hover {
            background: #001f3f;
            color: #c5a059;
        }

        .secret-overlay { 
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
            background: #000; z-index: 10000; flex-direction: column; align-items: center; justify-content: center;
        }

        .product-card {
            background: rgba(255, 255, 255, 0.9);
            transition: all 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
            border: 1px solid rgba(197, 160, 89, 0.1);
        }
        .product-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 40px 70px rgba(0,31,63,0.1);
            border-color: #c5a059;
        }
        
        .img-zoom img { transition: transform 1.2s ease; filter: grayscale(30%); }
        .product-card:hover img { transform: scale(1.08); filter: grayscale(0%); }

        .wa-button { 
            background: #001f3f; color: white; transition: 0.4s;
        }
        .wa-button:hover { background: #c5a059; color: #001f3f; }
    </style>
</head>
<body>

    <header class="sticky top-0 z-[100] px-8 py-5 flex justify-between items-center">
        <div class="flex items-center gap-5">
            <img src="https://m.media-amazon.com/images/S/al-eu-726f4d26-7fdb/56e61caf-ddb3-4ff4-8fbb-9aa15036c904._CR0%2C0%2C1000%2C1000_SX1000_.png" class="h-12 w-12 grayscale hover:grayscale-0 transition duration-700">
            <div>
                <h1 class="text-3xl font-extrabold tracking-[4px] text-[#001f3f] uppercase leading-none">Fabroli<span class="text-[#c5a059]">®</span></h1>
                <p class="text-[9px] font-bold text-gray-400 tracking-[3px] uppercase mt-1">Fabroli Enterprises Official Store</p>
            </div>
        </div>
        
        <div class="flex items-center gap-4">
            <button id="logoutBtn" onclick="exitAdmin()" class="hidden text-red-600 text-[10px] font-bold underline mr-4">LOGOUT SESSION</button>
            <button id="loginBtn" class="admin-login-btn" onclick="openSecret()">Admin Panel</button>
        </div>
    </header>

    <div id="secretUI" class="secret-overlay">
        <p class="text-[#c5a059] tracking-[5px] text-[10px] mb-4 font-bold uppercase">Administrative Access Only</p>
        <input type="password" id="adminPass" placeholder="PASSCODE" class="bg-transparent border-b border-[#c5a059] text-white text-center p-4 outline-none tracking-[8px] w-64 mb-6">
        <div class="flex gap-4">
            <button onclick="verifyPass()" class="text-white text-[10px] font-bold border border-white/20 px-8 py-2 hover:bg-white hover:text-black transition">VERIFY</button>
            <button onclick="closeSecret()" class="text-gray-500 text-[10px] font-bold hover:text-white transition">CANCEL</button>
        </div>
    </div>

    <div id="realDashboard" class="hidden fixed inset-0 bg-white z-[10001] p-10 overflow-y-auto">
        <div class="max-w-5xl mx-auto">
            <div class="flex justify-between items-center mb-8 border-b pb-4">
                <h2 class="text-3xl font-bold tracking-tighter">Fabroli Enterprises - Inventory</h2>
                <button onclick="exitAdmin()" class="bg-red-500 text-white px-4 py-2 rounded text-xs font-bold uppercase">Exit Dashboard</button>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-12">
                <div class="bg-slate-50 p-6 rounded-2xl border">
                    <p class="text-[10px] font-bold text-slate-400 mb-2 uppercase">Store Visitors</p>
                    <h4 id="sViews" class="text-3xl font-bold text-slate-800">0</h4>
                </div>
                <div class="bg-amber-50 p-6 rounded-2xl border border-amber-100">
                    <p class="text-[10px] font-bold text-amber-600 mb-2 uppercase">WA Leads</p>
                    <h4 id="sClicks" class="text-3xl font-bold text-amber-700">0</h4>
                </div>
                <div class="bg-slate-50 p-6 rounded-2xl border">
                    <p class="text-[10px] font-bold text-slate-400 mb-2 uppercase">Catalog Items</p>
                    <h4 id="sItems" class="text-3xl font-bold text-slate-800">0</h4>
                </div>
                <div class="bg-slate-50 p-6 rounded-2xl border">
                    <p class="text-[10px] font-bold text-slate-400 mb-2 uppercase">Conv. Rate</p>
                    <h4 id="sRate" class="text-3xl font-bold text-slate-800">0%</h4>
                </div>
            </div>

            <div class="bg-slate-900 p-10 rounded-3xl text-white shadow-2xl">
                <h3 class="text-xs font-bold uppercase tracking-[3px] mb-8 text-amber-500">List New Product</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                    <input type="text" id="n" placeholder="ITEM NAME" class="bg-transparent border-b border-white/20 p-2 outline-none focus:border-[#c5a059]">
                    <input type="number" id="p" placeholder="PRICE (₹)" class="bg-transparent border-b border-white/20 p-2 outline-none focus:border-[#c5a059]">
                    <input type="text" id="i" placeholder="IMAGE URL" class="bg-transparent border-b border-white/20 p-2 outline-none focus:border-[#c5a059]">
                </div>
                <button onclick="push()" class="bg-[#c5a059] text-black px-12 py-4 rounded-full font-bold text-xs tracking-widest uppercase hover:bg-white transition">Update Catalog</button>
            </div>
        </div>
    </div>

    <section class="py-24 bg-[#001f3f] text-center px-6">
        <div class="relative z-10">
            <h2 class="text-6xl md:text-8xl font-luxury italic text-[#c5a059] mb-4 tracking-tight">The Sage Collection</h2>
            <p class="text-white tracking-[5px] text-xs uppercase font-bold opacity-70">Official Authorized Retailer & Wholesaler</p>
        </div>
    </section>

    <main class="container mx-auto px-6 py-24">
        <div id="catalogGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-12"></div>
    </main>

    <footer class="bg-[#001f3f] text-white py-24 px-10 border-t border-white/5">
        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-16 text-left">
            <div>
                <h5 class="text-[#c5a059] font-bold uppercase text-xs tracking-widest mb-6">Store Location</h5>
                <p class="text-sm opacity-60 leading-relaxed">
                    <strong>Fabroli Enterprises</strong><br>
                    Proprietor: <strong>Kuldeep Bairwa</strong><br>
                    D 26, Malviya Nagar, Alwar<br>
                    Rajasthan 301001
                </p>
            </div>
            <div>
                <h5 class="text-[#c5a059] font-bold uppercase text-xs tracking-widest mb-6">About Us</h5>
                <p class="text-sm opacity-60 leading-relaxed">Sourcing 100% Pure Cotton Jaipuri Prints and Super King 108x108 Bed Linens directly for you.</p>
            </div>
            <div class="md:text-right">
                <h5 class="text-[#c5a059] font-bold uppercase text-xs tracking-widest mb-6">Quick Contact</h5>
                <p class="text-3xl font-bold">+91 97828 74845</p>
                <p class="text-[10px] mt-2 opacity-40 uppercase tracking-[5px]">Fabroli Enterprises - Customer Care</p>
            </div>
        </div>
        <div class="mt-20 pt-10 border-t border-white/5 text-center text-[10px] tracking-[4px] opacity-30 uppercase font-bold">
            © 2026 Fabroli Enterprises®. Official Online Store Managed by Kuldeep Bairwa.
        </div>
    </footer>

    <script>
        const PASS = "vivek1411";
        const PHONE = "919782874845";

        let catalog = JSON.parse(localStorage.getItem('fb_trader_inv')) || [
            { name: "Jaipuri Prints Super King 108x108", price: "1499", img: "https://m.media-amazon.com/images/I/91rWehTNNXL._SX679_.jpg" },
            { name: "Luxury Floral Cotton King", price: "1599", img: "https://m.media-amazon.com/images/I/A1-MBW37hML._SL1500_.jpg" },
            { name: "Traditional Rajasthani Ethnic", price: "1299", img: "https://m.media-amazon.com/images/I/413eth+IIML._SY300_SX300_QL70_FMwebp_.jpg" }
        ];
        
        let stats = JSON.parse(localStorage.getItem('fb_trader_stat')) || { v: 0, c: 0 };
        let isEdit = false;

        if (!sessionStorage.getItem('trader_v')) {
            stats.v++; sessionStorage.setItem('trader_v', '1'); sync();
        }

        function sync() {
            localStorage.setItem('fb_trader_inv', JSON.stringify(catalog));
            localStorage.setItem('fb_trader_stat', JSON.stringify(stats));
            updateUI();
        }

        function updateUI() {
            if(isEdit){
                document.getElementById('sViews').innerText = stats.v;
                document.getElementById('sClicks').innerText = stats.c;
                document.getElementById('sItems').innerText = catalog.length;
                document.getElementById('sRate').innerText = stats.v > 0 ? ((stats.c / stats.v) * 100).toFixed(1) + '%' : '0%';
            }
        }

        function renderGrid() {
            const grid = document.getElementById('catalogGrid');
            grid.innerHTML = '';
            catalog.forEach((item, idx) => {
                grid.innerHTML += `
                    <div class="product-card group flex flex-col">
                        <div class="img-zoom h-[420px] relative overflow-hidden">
                            <img src="${item.img}" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-[#001f3f]/10 group-hover:bg-transparent transition duration-500"></div>
                        </div>
                        <div class="p-8 flex-grow flex flex-col justify-between">
                            <h3 class="text-sm font-bold uppercase tracking-widest text-[#001f3f] mb-4">${item.name}</h3>
                            <div class="flex items-center gap-4 mb-8">
                                <span class="text-2xl font-bold text-[#001f3f]">₹${item.price}</span>
                                <span class="text-xs text-slate-300 line-through">₹${parseInt(item.price)+900}</span>
                            </div>
                            <button onclick="orderWA('${item.name}')" class="wa-button w-full py-4 text-[10px] font-bold uppercase tracking-[2px] transition active:scale-95">
                                WhatsApp Inquiry
                            </button>
                            ${isEdit ? `<button onclick="removeItem(${idx})" class="mt-4 text-red-500 text-[10px] font-bold underline uppercase">Remove Product</button>` : ''}
                        </div>
                    </div>`;
            });
            updateUI();
        }

        function openSecret() { document.getElementById('secretUI').style.display = 'flex'; }
        function closeSecret() { document.getElementById('secretUI').style.display = 'none'; }

        function verifyPass() {
            if (document.getElementById('adminPass').value === PASS) {
                isEdit = true; closeSecret();
                document.getElementById('realDashboard').classList.remove('hidden');
                document.getElementById('logoutBtn').classList.remove('hidden');
                document.getElementById('loginBtn').classList.add('hidden');
                renderGrid();
            } else { 
                alert("गलत पासवर्ड! कृपया सही पासवर्ड डालें।"); 
                document.getElementById('adminPass').value = '';
            }
        }

        function exitAdmin() {
            isEdit = false;
            document.getElementById('realDashboard').classList.add('hidden');
            document.getElementById('logoutBtn').classList.add('hidden');
            document.getElementById('loginBtn').classList.remove('hidden');
            renderGrid();
        }

        function push() {
            const n = document.getElementById('n').value, p = document.getElementById('p').value, i = document.getElementById('i').value;
            if (n && p && i) { 
                catalog.unshift({ name: n, price: p, img: i }); sync(); renderGrid(); 
                document.getElementById('n').value = ''; document.getElementById('p').value = ''; document.getElementById('i').value = ''; 
            }
        }

        function removeItem(idx) { if (confirm("Delete product?")) { catalog.splice(idx, 1); sync(); renderGrid(); } }

        function orderWA(name) {
            stats.c++; sync();
            const msg = encodeURIComponent(`नमस्ते Fabroli Enterprises, मुझे इसके बारे में जानकारी चाहिए: ${name}`);
            window.open(`https://wa.me/${PHONE}?text=${msg}`);
        }

        window.onload = renderGrid;
    </script>
</body>
</html>