// ========================================================
// TEMBAKU ID - Frontend Application Logic & State
// Sesuai Alur & Desain Figma (Tembaku v1.0)
// ========================================================

const state = {
  currentUser: {
    name: "Bapak Suhartono",
    company_name: "PR Sinar Mas",
    email: "suhartono@sinarmas.id",
    role: "buyer",
    address: "Jl. Industri No. 12, Surabaya, Jawa Timur"
  },
  currentTab: 'dashboard',
  deviceMode: 'desktop',
  products: [],
  marketPrices: [],
  orders: [],
  selectedProduct: null,
  activeOrder: null,
  pendingCheckout: null,
  activePaymentMethod: 'QRIS',
  selectedBank: 'BCA',
  filterVariety: 'Semua',
  unreadNotifications: 2
};

// ==================== INITIALIZATION ====================
document.addEventListener('DOMContentLoaded', async () => {
  setLiveDate();
  startQrisTimer();
  await loadAllData();
  
  // Set default delivery date to +3 days from now
  const defDate = new Date();
  defDate.setDate(defDate.getDate() + 3);
  const dateInput = document.getElementById('order-delivery-date');
  if (dateInput) {
    dateInput.value = defDate.toISOString().split('T')[0];
  }

  // Close notifications dropdown on outside click
  document.addEventListener('click', (e) => {
    const panel = document.getElementById('notifications-panel');
    if (panel && !panel.classList.contains('hidden')) {
      const notifWrapper = panel.parentElement;
      if (notifWrapper && !notifWrapper.contains(e.target)) {
        panel.classList.add('hidden');
      }
    }
  });

  // Close modals / dropdowns on Escape key
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      closePaymentModal();
      closeOrderDetailModal();
      closeProductModal();
      closeInvoiceModal();
      const panel = document.getElementById('notifications-panel');
      if (panel) panel.classList.add('hidden');
    }
  });

  // Close modals when clicking on dark backdrop
  [
    ['payment-method-modal', closePaymentModal],
    ['order-detail-modal', closeOrderDetailModal],
    ['product-modal', closeProductModal],
    ['invoice-modal', closeInvoiceModal]
  ].forEach(([id, closeFn]) => {
    const el = document.getElementById(id);
    if (el) {
      el.addEventListener('click', (e) => {
        if (e.target === el) closeFn();
      });
    }
  });
});

function setLiveDate() {
  const options = { day: 'numeric', month: 'long', year: 'numeric' };
  const today = new Date().toLocaleDateString('id-ID', options);
  const headerDate = document.getElementById('live-date-header');
  const priceDate = document.getElementById('price-last-updated');
  if (headerDate) headerDate.innerText = today;
  if (priceDate) priceDate.innerText = `${today} • 08:30 WIB`;
}

// Load all primary data from backend API
async function loadAllData() {
  try {
    await Promise.all([
      fetchStats(),
      fetchMarketPrices(),
      fetchProducts(),
      loadDashboardOrders(),
      fetchNotifications()
    ]);
  } catch (err) {
    console.error('Error loading initial data:', err);
  }
}

// ==================== NAVIGATION & TABS ====================
function switchTab(tabId) {
  state.currentTab = tabId;

  // Hide all tab contents
  document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));

  // Show active tab
  const targetTab = document.getElementById(`tab-${tabId}`);
  if (targetTab) {
    targetTab.classList.remove('hidden');
  }

  // Update desktop navigation item styles
  document.querySelectorAll('.nav-item').forEach(btn => {
    btn.classList.remove('bg-brand-800', 'text-white');
    btn.classList.add('text-emerald-100');
  });
  const activeNav = document.getElementById(`nav-${tabId}`);
  if (activeNav) {
    activeNav.classList.add('bg-brand-800', 'text-white');
    activeNav.classList.remove('text-emerald-100');
  }

  // Update mobile bottom navigation
  document.querySelectorAll('.mobile-nav-btn').forEach(btn => {
    if (btn.dataset.tab === tabId) {
      btn.classList.add('text-emerald-800', 'font-bold');
      btn.classList.remove('text-gray-500');
    } else {
      btn.classList.remove('text-emerald-800', 'font-bold');
      btn.classList.add('text-gray-500');
    }
  });

  // Re-render icons for newly displayed view
  setTimeout(() => lucide.createIcons(), 50);

  // Tab specific refreshes
  if (tabId === 'orders') {
    loadHistoryOrders();
  } else if (tabId === 'admin') {
    loadAdminOrdersDropdown();
  } else if (tabId === 'dashboard') {
    fetchStats();
    loadDashboardOrders();
  }
}

// ==================== DEVICE MODE SWITCHER ====================
function setDeviceMode(mode) {
  state.deviceMode = mode;
  const container = document.getElementById('viewport-container');
  
  // Remove all mode classes
  container.classList.remove('mode-desktop', 'mode-tablet', 'mode-mobile');
  container.classList.add(`mode-${mode}`);

  // Update buttons state
  ['desktop', 'tablet', 'mobile'].forEach(m => {
    const btn = document.getElementById(`btn-mode-${m}`);
    if (m === mode) {
      btn.classList.add('bg-brand-800', 'text-white');
      btn.classList.remove('text-emerald-200');
    } else {
      btn.classList.remove('bg-brand-800', 'text-white');
      btn.classList.add('text-emerald-200');
    }
  });

  showToast(`Beralih ke mode tampilan ${mode.toUpperCase()} (Figma preview)`);
  setTimeout(() => lucide.createIcons(), 50);
}

// ==================== DASHBOARD STATS & PRICES ====================
async function fetchStats() {
  try {
    const res = await fetch('/api/dashboard/stats');
    if (!res.ok) return;
    const stats = await res.json();
    
    document.getElementById('stat-active-orders').innerText = stats.active_orders;
    document.getElementById('stat-total-revenue').innerText = stats.total_revenue_display;
    document.getElementById('stat-shipping-count').innerText = stats.shipping_count;
    document.getElementById('stat-total-stock').innerText = `${stats.total_stock_kg.toLocaleString('id-ID')} kg`;

    const activeSub = document.getElementById('stat-active-sub');
    if (activeSub) {
      activeSub.innerHTML = `<i data-lucide="trending-up" class="w-3.5 h-3.5"></i> ${stats.active_orders} transaksi tercatat lunas`;
    }
    const stockSub = document.getElementById('stat-stock-sub');
    if (stockSub) {
      stockSub.innerHTML = `<i data-lucide="archive" class="w-3.5 h-3.5"></i> Siap kirim dari ${stats.total_products || 6} varietas sentra`;
    }
    lucide.createIcons();
  } catch (err) {
    console.error('Failed to fetch stats:', err);
  }
}

async function fetchMarketPrices() {
  try {
    const res = await fetch('/api/market-prices');
    if (!res.ok) return;
    state.marketPrices = await res.json();
    
    const container = document.getElementById('market-prices-container');
    container.innerHTML = state.marketPrices.map(item => {
      const isUp = item.trend === 'up';
      const isDown = item.trend === 'down';
      const badgeColor = isUp ? 'text-emerald-600 bg-emerald-100/70' : (isDown ? 'text-rose-600 bg-rose-100/70' : 'text-gray-600 bg-gray-100');
      const arrowIcon = isUp ? '▲' : (isDown ? '▼' : '●');
      
      return `
        <div class="bg-white p-3 rounded-xl border border-amber-200/50 shadow-sm flex flex-col justify-between hover:border-amber-400 transition cursor-pointer" onclick="quickFilterFromPrice('${item.variety}')">
          <div>
            <div class="flex items-center justify-between">
              <span class="text-[10px] font-bold text-gray-500 uppercase tracking-tight">${item.grade}</span>
              <span class="text-[9px] font-bold px-1.5 py-0.5 rounded-full ${badgeColor}">
                ${arrowIcon} ${Math.abs(item.change_pct)}%
              </span>
            </div>
            <h4 class="font-bold text-xs text-gray-900 mt-0.5 line-clamp-1">${item.variety}</h4>
          </div>
          <div class="mt-2 pt-1 border-t border-gray-100">
            <span class="text-xs sm:text-sm font-extrabold text-brand-900 font-mono">
              Rp ${item.current_price.toLocaleString('id-ID')}
            </span>
            <span class="text-[10px] text-gray-400 font-normal">/kg</span>
          </div>
        </div>
      `;
    }).join('');
    lucide.createIcons();
  } catch (err) {
    console.error('Failed to fetch market prices:', err);
  }
}

function quickFilterFromPrice(variety) {
  switchTab('catalog');
  let simpleVariety = variety.replace('Tembakau ', '');
  if (simpleVariety.toLowerCase() === 'srinthil') {
    simpleVariety = 'Temanggung';
  }
  setVarietyFilter(simpleVariety);
}

// ==================== DASHBOARD ORDERS TABLE ====================
async function loadDashboardOrders() {
  try {
    const statusFilter = document.getElementById('dashboard-filter-status').value;
    const url = statusFilter === 'SEMUA' ? '/api/orders' : `/api/orders?status=${statusFilter}`;
    const res = await fetch(url);
    if (!res.ok) return;
    const orders = await res.json();
    
    // Store in state
    state.orders = orders;

    // Set first order as active if none
    if (!state.activeOrder && orders.length > 0) {
      state.activeOrder = orders[0];
      renderPaymentOrder(state.activeOrder);
    }

    const tbody = document.getElementById('dashboard-orders-table');
    if (orders.length === 0) {
      tbody.innerHTML = `
        <tr>
          <td colspan="6" class="py-8 text-center text-gray-400">Tidak ada pesanan aktif dengan status ini.</td>
        </tr>
      `;
      lucide.createIcons();
      return;
    }

    tbody.innerHTML = orders.map(o => {
      const statusBadge = getStatusBadge(o.order_status);
      return `
        <tr class="hover:bg-gray-50/80 transition cursor-pointer" onclick="viewOrderDetail('${o.id}')">
          <td class="py-3 px-3">
            <div class="font-bold text-gray-900 text-xs">${o.product_name}</div>
            <div class="text-[10px] text-gray-500 font-medium">${o.grade} • ID: ${o.id}</div>
          </td>
          <td class="py-3 px-3">
            <div class="text-xs font-semibold text-gray-800">${o.customer_name}</div>
            <div class="text-[10px] text-emerald-700">${o.customer_company}</div>
          </td>
          <td class="py-3 px-3 font-mono font-medium text-gray-700">
            ${o.quantity_kg.toLocaleString('id-ID')} kg
          </td>
          <td class="py-3 px-3 font-mono font-bold text-brand-900">
            Rp ${o.total_amount.toLocaleString('id-ID')}
          </td>
          <td class="py-3 px-3">
            ${statusBadge}
          </td>
          <td class="py-3 px-3 text-right space-x-1" onclick="event.stopPropagation()">
            <button onclick="viewOrderDetail('${o.id}')" class="px-2.5 py-1 text-[11px] font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 rounded-lg transition">
              Detail
            </button>
          </td>
        </tr>
      `;
    }).join('');

    lucide.createIcons();
  } catch (err) {
    console.error('Failed to load dashboard orders:', err);
  }
}

function getStatusBadge(status) {
  switch (status.toUpperCase()) {
    case 'MENUNGGU':
      return `<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>Menunggu</span>`;
    case 'DIKONFIRMASI':
      return `<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800"><span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>Dikonfirmasi</span>`;
    case 'DIPROSES':
      return `<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-indigo-100 text-indigo-800"><span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>Diproses</span>`;
    case 'DALAM_PENGIRIMAN':
      return `<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-purple-100 text-purple-800"><span class="w-1.5 h-1.5 rounded-full bg-purple-500 animate-pulse"></span>Dikirim Truk</span>`;
    case 'SELESAI':
      return `<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Selesai</span>`;
    case 'DIBATALKAN':
      return `<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800">Dibatalkan</span>`;
    default:
      return `<span class="px-2 py-0.5 rounded text-[10px] bg-gray-100 text-gray-700">${status}</span>`;
  }
}

// ==================== PRODUCTS & KATALOG ====================
async function fetchProducts() {
  try {
    const res = await fetch('/api/products');
    if (!res.ok) return;
    state.products = await res.json();
    
    renderCatalogGrid(state.products);
    populateProductSelect(state.products);
    renderQuickCatalog(state.products);

    // Set first product as default selected
    if (state.products.length > 0 && !state.selectedProduct) {
      state.selectedProduct = state.products[0];
      updateSelectedProductUI(state.products[0]);
    }
  } catch (err) {
    console.error('Failed to fetch products:', err);
  }
}

function renderCatalogGrid(products) {
  const grid = document.getElementById('catalog-grid');
  if (products.length === 0) {
    grid.innerHTML = `
      <div class="col-span-full py-16 text-center text-gray-400 space-y-2">
        <i data-lucide="package-search" class="w-12 h-12 mx-auto text-gray-300"></i>
        <p class="font-bold text-gray-600">Tidak ada produk tembakau yang cocok dengan filter.</p>
        <p class="text-xs">Coba ganti kata kunci pencarian atau pilih varietas lain.</p>
      </div>
    `;
    lucide.createIcons();
    return;
  }

  grid.innerHTML = products.map(p => `
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col group">
      
      <!-- Artwork / Image -->
      <div class="relative h-44 bg-brand-950 overflow-hidden cursor-pointer" onclick="openProductModal('${p.id}')">
        <img src="${p.image_url}" alt="${p.name}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
        
        <!-- Badges -->
        <span class="absolute top-3 left-3 bg-brand-900/90 text-emerald-300 backdrop-blur-sm text-[10px] font-extrabold px-2.5 py-1 rounded-full border border-emerald-500/30">
          ${p.grade}
        </span>
        <span class="absolute top-3 right-3 bg-amber-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow">
          ${p.badge || 'Unggulan'}
        </span>
      </div>

      <!-- Card Body -->
      <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
        <div>
          <div class="flex items-center justify-between text-[11px] text-gray-400 mb-1">
            <span class="flex items-center gap-1 text-gray-600 font-medium">
              <i data-lucide="map-pin" class="w-3 h-3 text-amber-600"></i> ${p.origin}
            </span>
            <span class="font-semibold text-amber-800 flex items-center gap-1">
              ★ ${p.rating} (${p.reviews_count})
            </span>
          </div>

          <h3 class="font-extrabold text-base text-brand-900 group-hover:text-emerald-700 transition">
            ${p.name}
          </h3>
          <p class="text-xs text-gray-500 line-clamp-2 mt-1 leading-relaxed">
            ${p.description}
          </p>

          <!-- Specifications Tags -->
          <div class="flex flex-wrap gap-1.5 mt-3">
            <span class="px-2 py-0.5 rounded-md bg-gray-100 text-gray-600 text-[10px] font-medium">Kadar Air: ${p.moisture}%</span>
            <span class="px-2 py-0.5 rounded-md bg-gray-100 text-gray-600 text-[10px] font-medium">${p.cut_type}</span>
            <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-800 text-[10px] font-bold">Stok: ${p.stock_kg.toLocaleString('id-ID')} kg</span>
          </div>
        </div>

        <!-- Price & CTA -->
        <div class="pt-3 border-t border-gray-100 flex items-center justify-between">
          <div>
            <span class="text-[10px] text-gray-400 block font-semibold">Harga Petani / Pengepul</span>
            <span class="text-lg font-black text-brand-900 font-mono">
              Rp ${p.price_per_kg.toLocaleString('id-ID')}
            </span>
            <span class="text-[10px] text-gray-400 font-normal">/kg</span>
          </div>

          <div class="flex items-center gap-1.5">
            <button onclick="openProductModal('${p.id}')" class="px-3 py-2 text-xs font-bold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-xl transition">
              Detail
            </button>
            <button onclick="selectProductForOrder('${p.id}')" class="px-3.5 py-2 text-xs font-bold text-white bg-emerald-700 hover:bg-emerald-600 rounded-xl shadow-sm hover:shadow transition flex items-center gap-1">
              Pesan
            </button>
          </div>
        </div>

      </div>

    </div>
  `).join('');

  lucide.createIcons();
}

function populateProductSelect(products) {
  const select = document.getElementById('order-product-select');
  if (select) {
    select.innerHTML = products.map(p => `
      <option value="${p.id}">${p.name} (${p.grade}) - Rp ${p.price_per_kg.toLocaleString('id-ID')}/kg [Stok: ${p.stock_kg} kg]</option>
    `).join('');
  }

  const restockSelect = document.getElementById('admin-restock-product-select');
  if (restockSelect) {
    restockSelect.innerHTML = products.map(p => `
      <option value="${p.id}">${p.name} (${p.grade}) [Stok saat ini: ${p.stock_kg.toLocaleString('id-ID')} kg]</option>
    `).join('');
  }
}

function renderQuickCatalog(products) {
  const container = document.getElementById('quick-catalog-list');
  if (!container) return;
  container.innerHTML = products.slice(0, 4).map(p => `
    <div class="flex items-center justify-between p-2.5 rounded-xl hover:bg-gray-50 border border-gray-100 transition cursor-pointer" onclick="openProductModal('${p.id}')">
      <div class="flex items-center gap-2.5">
        <img src="${p.image_url}" class="w-10 h-10 rounded-lg object-cover bg-brand-900" alt="">
        <div>
          <h5 class="text-xs font-bold text-gray-900 line-clamp-1">${p.name}</h5>
          <span class="text-[10px] text-emerald-700 font-semibold">${p.grade} • Rp ${p.price_per_kg.toLocaleString('id-ID')}/kg</span>
        </div>
      </div>
      <button onclick="event.stopPropagation(); selectProductForOrder('${p.id}')" class="px-2.5 py-1 text-[10px] font-bold bg-emerald-50 text-emerald-700 rounded-lg hover:bg-emerald-100 transition">
        Pesan
      </button>
    </div>
  `).join('');
  lucide.createIcons();
}

// Filter Catalog handler
function filterCatalog() {
  const search = document.getElementById('catalog-search').value.toLowerCase();
  const grade = document.getElementById('catalog-grade-filter').value;
  const sort = document.getElementById('catalog-sort').value;

  let filtered = state.products.filter(p => {
    const varietyLower = state.filterVariety.toLowerCase();
    const matchVariety = state.filterVariety === 'Semua' || 
      p.variety.toLowerCase().includes(varietyLower) ||
      p.origin.toLowerCase().includes(varietyLower) ||
      p.name.toLowerCase().includes(varietyLower);

    const matchGrade = grade === 'Semua' || p.grade === grade;
    const matchSearch = !search || 
      p.name.toLowerCase().includes(search) || 
      p.variety.toLowerCase().includes(search) || 
      p.origin.toLowerCase().includes(search) || 
      p.description.toLowerCase().includes(search);
    return matchVariety && matchGrade && matchSearch;
  });

  // Sort
  if (sort === 'price_asc') {
    filtered.sort((a, b) => a.price_per_kg - b.price_per_kg);
  } else if (sort === 'price_desc') {
    filtered.sort((a, b) => b.price_per_kg - a.price_per_kg);
  } else if (sort === 'stock') {
    filtered.sort((a, b) => b.stock_kg - a.stock_kg);
  }

  renderCatalogGrid(filtered);
}

function setVarietyFilter(variety) {
  state.filterVariety = variety;
  document.querySelectorAll('.filter-variety').forEach(btn => {
    if (btn.dataset.variety === variety) {
      btn.classList.add('bg-brand-900', 'text-white');
      btn.classList.remove('bg-gray-100', 'text-gray-700');
    } else {
      btn.classList.remove('bg-brand-900', 'text-white');
      btn.classList.add('bg-gray-100', 'text-gray-700');
    }
  });
  filterCatalog();
}

// ==================== PRODUCT DETAIL MODAL & CALCULATOR ====================
function openProductModal(productId) {
  const p = state.products.find(item => item.id === productId);
  if (!p) return;
  
  state.selectedProduct = p;
  
  document.getElementById('modal-title').innerText = p.name;
  document.getElementById('modal-badge').innerText = p.grade;
  document.getElementById('modal-supplier').innerText = `Pengepul Resmi: ${p.supplier_name}`;
  document.getElementById('modal-img').src = p.image_url;
  document.getElementById('modal-price').innerText = `Rp ${p.price_per_kg.toLocaleString('id-ID')}`;
  document.getElementById('modal-stock').innerText = `${p.stock_kg.toLocaleString('id-ID')} kg`;
  document.getElementById('modal-moisture').innerText = `${p.moisture}%`;
  document.getElementById('modal-cut').innerText = p.cut_type;
  document.getElementById('modal-desc').innerText = `${p.description} Aroma: ${p.aroma}. Warna daun: ${p.color}. Panen dari daerah ${p.origin}.`;

  // Calculator slider setup
  const slider = document.getElementById('modal-calc-slider');
  slider.max = p.stock_kg;
  slider.value = Math.min(500, p.stock_kg);
  updateModalCalculator();

  document.getElementById('product-modal').classList.remove('hidden');
  lucide.createIcons();
}

function closeProductModal() {
  document.getElementById('product-modal').classList.add('hidden');
}

function updateModalCalculator() {
  if (!state.selectedProduct) return;
  const slider = document.getElementById('modal-calc-slider');
  const qty = parseInt(slider.value, 10);
  const total = qty * state.selectedProduct.price_per_kg;
  document.getElementById('modal-calc-label').innerText = `${qty.toLocaleString('id-ID')} kg = Rp ${total.toLocaleString('id-ID')}`;
}

function orderFromModal() {
  if (!state.selectedProduct) return;
  const slider = document.getElementById('modal-calc-slider');
  const qty = parseInt(slider.value, 10);
  closeProductModal();
  selectProductForOrder(state.selectedProduct.id, qty);
}

// ==================== FORM BUAT PESANAN ====================
function openNewOrderModal() {
  switchTab('order-form');
}

function selectProductForOrder(productId, defaultQty = 500) {
  const p = state.products.find(item => item.id === productId);
  if (!p) return;
  
  state.selectedProduct = p;
  
  // Select in dropdown
  const select = document.getElementById('order-product-select');
  if (select) select.value = productId;
  
  const qtyInput = document.getElementById('order-qty');
  if (qtyInput) qtyInput.value = defaultQty;

  updateSelectedProductUI(p);
  calculateOrderCost();
  switchTab('order-form');
}

function onOrderProductChanged() {
  const select = document.getElementById('order-product-select');
  const p = state.products.find(item => item.id === select.value);
  if (p) {
    state.selectedProduct = p;
    updateSelectedProductUI(p);
    calculateOrderCost();
  }
}

function updateSelectedProductUI(p) {
  document.getElementById('selected-product-name').innerText = p.name;
  document.getElementById('selected-product-grade').innerText = `${p.grade} • ${p.cut_type}`;
  document.getElementById('selected-product-origin').innerHTML = `<i data-lucide="map-pin" class="w-3.5 h-3.5 text-amber-400"></i> ${p.origin}`;
  document.getElementById('selected-product-img').src = p.image_url;
  document.getElementById('selected-product-price').innerHTML = `Rp ${p.price_per_kg.toLocaleString('id-ID')} <span class="text-xs font-normal text-gray-300">/kg</span>`;
  document.getElementById('selected-product-stock').innerText = `${p.stock_kg.toLocaleString('id-ID')} kg`;
  document.getElementById('selected-product-badge').innerText = p.badge || 'Pilihan';
  lucide.createIcons();
}

function setQtyPreset(kg) {
  const input = document.getElementById('order-qty');
  input.value = kg;
  calculateOrderCost();
}

function calculateOrderCost() {
  if (!state.selectedProduct) return;
  
  const qtyInput = document.getElementById('order-qty');
  const rawQty = parseInt(qtyInput.value, 10);
  const qty = isNaN(rawQty) || rawQty < 1 ? 0 : rawQty;
  
  if (qty > state.selectedProduct.stock_kg) {
    showToast(`Perhatian: Jumlah melebihi stok tersedia (${state.selectedProduct.stock_kg.toLocaleString('id-ID')} kg)`, false);
  }

  const pricePerKg = state.selectedProduct.price_per_kg;
  const subtotal = qty * pricePerKg;
  
  // Industrial freight: Rp 1.000 / kg (minimum Rp 300.000 when qty > 0)
  const shipping = qty > 0 ? Math.max(300000, qty * 1000) : 0;
  const total = subtotal + shipping;

  document.getElementById('cost-product-title').innerText = `${state.selectedProduct.name} (${state.selectedProduct.grade})`;
  document.getElementById('cost-qty-label').innerText = `${qty.toLocaleString('id-ID')} kg × Rp ${pricePerKg.toLocaleString('id-ID')}`;
  document.getElementById('cost-subtotal').innerText = `Rp ${subtotal.toLocaleString('id-ID')}`;
  document.getElementById('cost-shipping').innerText = `Rp ${shipping.toLocaleString('id-ID')}`;
  document.getElementById('cost-total').innerText = `Rp ${total.toLocaleString('id-ID')}`;
}

function proceedToPayment() {
  if (!state.selectedProduct) {
    showToast('Silakan pilih produk tembakau', false);
    return;
  }

  const qty = parseInt(document.getElementById('order-qty').value, 10);
  const customerName = document.getElementById('order-customer-name').value.trim();
  const customerCompany = document.getElementById('order-company').value.trim();
  const deliveryDate = document.getElementById('order-delivery-date').value;
  const deliveryAddress = document.getElementById('order-address').value.trim();
  const notes = document.getElementById('order-notes').value.trim();

  if (!qty || qty < 10) {
    showToast('Masukkan jumlah pesanan yang valid (minimal 10 kg)', false);
    return;
  }
  if (!customerName || !customerCompany) {
    showToast('Nama PIC dan nama pabrik/perusahaan harus diisi', false);
    return;
  }
  if (!deliveryDate) {
    showToast('Pilih tanggal pengiriman yang diharapkan', false);
    return;
  }
  if (!deliveryAddress || deliveryAddress.length < 5) {
    showToast('Alamat pengiriman gudang pabrik harus diisi lengkap', false);
    return;
  }
  if (qty > state.selectedProduct.stock_kg) {
    showToast(`Stok tidak mencukupi. Tersedia: ${state.selectedProduct.stock_kg.toLocaleString('id-ID')} kg`, false);
    return;
  }

  const pricePerKg = state.selectedProduct.price_per_kg;
  const subtotal = qty * pricePerKg;
  const shipping = Math.max(300000, qty * 1000);
  const total = subtotal + shipping;

  // Client-side pending checkout (NOT saved in database yet!)
  state.pendingCheckout = {
    product_id: state.selectedProduct.id,
    product_name: state.selectedProduct.name,
    grade: state.selectedProduct.grade,
    supplier_name: state.selectedProduct.supplier_name,
    image_url: state.selectedProduct.image_url,
    quantity_kg: qty,
    price_per_kg: pricePerKg,
    subtotal: subtotal,
    shipping_cost: shipping,
    total_amount: total,
    customer_name: customerName,
    customer_company: customerCompany,
    customer_phone: '081234567890',
    delivery_date: deliveryDate,
    delivery_address: deliveryAddress,
    notes: notes,
    payment_method: 'QRIS'
  };
  state.activeOrder = null;

  renderPendingCheckout(state.pendingCheckout);
  openPaymentModal();
  showToast('Silakan pilih metode pembayaran QRIS, Transfer Bank, atau E-Wallet.');
}

// Backward-compatible alias
const submitNewOrder = proceedToPayment;

// =============================================
// SHARED BANK VA NUMBERS & MODAL STATE
// =============================================
const VA_NUMBERS = {
  'BCA':        '8029 9821 0039 1284',
  'Mandiri':    '8890 8219 4430 1928',
  'BRI':        '1029 0081 2938 4712',
  'BNI':        '9881 2930 1928 3491',
  'BSI':        '7016 0019 2938 4001',
  'Permata':    '8521 0019 3827 4651',
  'CIMB Niaga': '7098 2819 0012 3844',
  'Danamon':    '6029 1829 3041 8820',
  'BTN':        '5029 0918 2834 1990',
  'BNC':        '4029 1839 0012 8829'
};

let _qrisTimerInterval = null;
let _isSubmittingPayment = false;

function openPaymentModal() {
  const modal = document.getElementById('payment-method-modal');
  if (!modal) { console.error('payment-method-modal not found'); return; }

  // Populate header & all 3 payment method amounts with pending checkout info
  const co = state.pendingCheckout;
  if (co) {
    const name = document.getElementById('modal-pay-product-name');
    const total = document.getElementById('modal-pay-total');
    const qrisAmt = document.getElementById('modal-qris-amount');
    const vaAmt = document.getElementById('modal-va-amount');
    const ewAmt = document.getElementById('modal-ewallet-amount');

    if (name) name.innerText = `${co.product_name} (${co.grade}) — ${co.quantity_kg.toLocaleString('id-ID')} kg`;
    const totalFmt = `Rp ${co.total_amount.toLocaleString('id-ID')}`;
    if (total) total.innerText = totalFmt;
    if (qrisAmt) qrisAmt.innerText = totalFmt;
    if (vaAmt) vaAmt.innerText = totalFmt;
    if (ewAmt) ewAmt.innerText = totalFmt;
  }

  // Show modal using style.display (avoids Tailwind hidden/flex conflict)
  modal.style.display = 'flex';
  document.body.style.overflow = 'hidden';

  // Ensure default bank is pre-selected & start with QRIS tab
  state.selectedBank = state.selectedBank || 'BCA';
  selectModalBank(state.selectedBank);
  setModalPaymentMethod('qris');
  startQrisTimer();

  try { lucide.createIcons(); } catch (e) {}
}

function closePaymentModal() {
  const modal = document.getElementById('payment-method-modal');
  if (modal) modal.style.display = 'none';
  document.body.style.overflow = '';
  if (_qrisTimerInterval) { clearInterval(_qrisTimerInterval); _qrisTimerInterval = null; }
}

function startQrisTimer() {
  if (_qrisTimerInterval) clearInterval(_qrisTimerInterval);
  let seconds = 15 * 60; // 15 minutes

  function tick() {
    const modalEl = document.getElementById('modal-qris-timer');
    const tabEl = document.getElementById('qris-timer');
    const text = seconds <= 0
      ? '00:00 (Kedaluwarsa)'
      : `${String(Math.floor(seconds / 60)).padStart(2, '0')}:${String(seconds % 60).padStart(2, '0')}`;

    if (modalEl) modalEl.innerText = text;
    if (tabEl) tabEl.innerText = text;

    if (seconds <= 0) {
      clearInterval(_qrisTimerInterval);
      _qrisTimerInterval = null;
      return;
    }
    seconds--;
  }

  tick();
  _qrisTimerInterval = setInterval(tick, 1000);
}

function setModalPaymentMethod(method) {
  ['qris', 'va', 'ewallet'].forEach(m => {
    const btn = document.getElementById(`modal-pay-tab-${m}`);
    const view = document.getElementById(`modal-payment-view-${m}`);
    if (!btn || !view) return;
    if (m === method) {
      btn.classList.add('border-2', 'border-emerald-600', 'bg-emerald-50', 'text-emerald-900');
      btn.classList.remove('border', 'border-gray-200', 'bg-white', 'text-gray-700');
      view.classList.remove('hidden');
    } else {
      btn.classList.remove('border-2', 'border-emerald-600', 'bg-emerald-50', 'text-emerald-900');
      btn.classList.add('border', 'border-gray-200', 'bg-white', 'text-gray-700');
      view.classList.add('hidden');
    }
  });

  if (method === 'qris') {
    state.activePaymentMethod = 'QRIS';
  } else if (method === 'va') {
    selectModalBank(state.selectedBank || 'BCA');
  } else {
    state.activePaymentMethod = 'E-Wallet';
  }
}

function selectModalBank(bank) {
  state.selectedBank = bank;
  const label = document.getElementById('modal-va-bank-label');
  const number = document.getElementById('modal-va-number');
  const payBtn = document.getElementById('modal-va-pay-btn');

  if (label) label.innerText = `Nomor Virtual Account ${bank}`;
  if (number) number.innerText = VA_NUMBERS[bank] || VA_NUMBERS['BCA'];
  if (payBtn) payBtn.innerHTML = `<i data-lucide="check-circle-2" class="w-4 h-4"></i> Saya Sudah Transfer (${bank})`;

  state.activePaymentMethod = `Bank Transfer – ${bank}`;

  // Highlight selected pill uniformly
  document.querySelectorAll('.modal-bank-pill').forEach(el => {
    const labelText = el.innerText.trim();
    const isSelected = labelText === bank || (labelText === 'CIMB' && bank === 'CIMB Niaga');
    if (isSelected) {
      el.classList.add('border-emerald-600', 'bg-emerald-50', 'text-emerald-800', 'border-2');
      el.classList.remove('border-gray-200', 'bg-white', 'text-gray-700', 'border');
    } else {
      el.classList.remove('border-emerald-600', 'bg-emerald-50', 'text-emerald-800', 'border-2');
      el.classList.add('border-gray-200', 'bg-white', 'text-gray-700', 'border');
    }
  });

  try { lucide.createIcons(); } catch (e) {}
}

function copyVANumber() {
  const el = document.getElementById('modal-va-number');
  if (!el) return;
  const text = el.innerText.replace(/\s/g, '');
  copyToClipboard(text, 'Nomor Virtual Account berhasil disalin!');
}

async function confirmModalPayment(explicitMethod) {
  if (_isSubmittingPayment) return;
  if (explicitMethod) {
    state.activePaymentMethod = explicitMethod;
  }

  _isSubmittingPayment = true;
  const btns = document.querySelectorAll('.modal-confirm-btn');
  btns.forEach(b => { b.disabled = true; b.classList.add('opacity-60', 'cursor-wait'); });

  try {
    await simulateSuccessfulPayment();
  } finally {
    _isSubmittingPayment = false;
    btns.forEach(b => { b.disabled = false; b.classList.remove('opacity-60', 'cursor-wait'); });
  }
}

function confirmTabEwallet(walletName) {
  state.activePaymentMethod = `E-Wallet – ${walletName}`;
  simulateSuccessfulPayment();
}


function renderPendingCheckout(checkout) {
  if (!checkout) return;

  // Show status banner: Belum dicatat di DB
  const pendingBanner = document.getElementById('payment-status-banner');
  const successBanner = document.getElementById('payment-success-banner');
  if (pendingBanner) pendingBanner.classList.remove('hidden');
  if (successBanner) successBanner.classList.add('hidden');

  document.getElementById('payment-order-id').innerText = 'DRAFT (Belum Bayar)';
  document.getElementById('pay-detail-product').innerText = `${checkout.product_name} ${checkout.grade}`;
  document.getElementById('pay-detail-qty').innerText = `${checkout.quantity_kg.toLocaleString('id-ID')} kg @ Rp ${checkout.price_per_kg.toLocaleString('id-ID')}/kg`;
  document.getElementById('pay-detail-supplier').innerText = checkout.supplier_name;
  document.getElementById('pay-detail-subtotal').innerText = `Rp ${checkout.subtotal.toLocaleString('id-ID')}`;
  document.getElementById('pay-detail-shipping').innerText = `Rp ${checkout.shipping_cost.toLocaleString('id-ID')}`;
  document.getElementById('pay-detail-total').innerText = `Rp ${checkout.total_amount.toLocaleString('id-ID')}`;

  const prod = state.products.find(p => p.id === checkout.product_id);
  if (prod) {
    document.getElementById('pay-detail-img').src = prod.image_url;
  }

  // Stepper for pending
  const dot2 = document.getElementById('step-dot-2');
  const label2 = document.getElementById('step-label-2');
  const dot3 = document.getElementById('step-dot-3');

  if (dot2) {
    dot2.className = 'w-4 h-4 rounded-full bg-amber-500 text-white flex items-center justify-center font-bold text-[9px] animate-pulse';
    dot2.innerText = '•';
  }
  if (label2) {
    label2.className = 'font-semibold text-amber-800';
    label2.innerText = 'Menunggu Pembayaran (Wajib)';
  }
  if (dot3) {
    dot3.className = 'w-4 h-4 rounded-full bg-gray-200 flex items-center justify-center text-[9px] text-gray-500';
    dot3.innerText = '3';
  }
}

// ==================== PEMBAYARAN GATEWAY ====================
function renderPaymentOrder(order) {
  if (!order) return;
  state.activeOrder = order;
  state.pendingCheckout = null;

  document.getElementById('payment-order-id').innerText = order.id;
  document.getElementById('pay-detail-product').innerText = `${order.product_name} ${order.grade}`;
  document.getElementById('pay-detail-qty').innerText = `${order.quantity_kg.toLocaleString('id-ID')} kg @ Rp ${order.price_per_kg.toLocaleString('id-ID')}/kg`;
  document.getElementById('pay-detail-supplier').innerText = order.supplier_name;
  document.getElementById('pay-detail-subtotal').innerText = `Rp ${order.subtotal.toLocaleString('id-ID')}`;
  document.getElementById('pay-detail-shipping').innerText = `Rp ${order.shipping_cost.toLocaleString('id-ID')}`;
  document.getElementById('pay-detail-total').innerText = `Rp ${order.total_amount.toLocaleString('id-ID')}`;

  // Update image
  const prod = state.products.find(p => p.id === order.product_id);
  if (prod) {
    document.getElementById('pay-detail-img').src = prod.image_url;
  }

  const pendingBanner = document.getElementById('payment-status-banner');
  const successBanner = document.getElementById('payment-success-banner');
  
  if (order.payment_status === 'LUNAS') {
    if (pendingBanner) pendingBanner.classList.add('hidden');
    if (successBanner) {
      successBanner.classList.remove('hidden');
      const succId = document.getElementById('success-order-id');
      if (succId) succId.innerText = order.id;
    }
  } else {
    if (pendingBanner) pendingBanner.classList.remove('hidden');
    if (successBanner) successBanner.classList.add('hidden');
  }

  // Update stepper based on status
  updatePaymentStepper(order);
}

function updatePaymentStepper(order) {
  const isPaid = order.payment_status === 'LUNAS';
  const status = order.order_status;

  const dot2 = document.getElementById('step-dot-2');
  const label2 = document.getElementById('step-label-2');
  const dot3 = document.getElementById('step-dot-3');
  const dot4 = document.getElementById('step-dot-4');
  const dot5 = document.getElementById('step-dot-5');

  if (isPaid) {
    dot2.className = 'w-4 h-4 rounded-full bg-emerald-600 text-white flex items-center justify-center font-bold text-[9px]';
    dot2.innerText = '✓';
    label2.className = 'font-semibold text-emerald-800';
    label2.innerText = 'Pembayaran Lunas & Masuk Database';
  } else {
    dot2.className = 'w-4 h-4 rounded-full bg-amber-500 text-white flex items-center justify-center font-bold text-[9px] animate-pulse';
    dot2.innerText = '•';
    label2.className = 'font-semibold text-amber-800';
    label2.innerText = 'Menunggu Pembayaran';
  }

  if (['DIPROSES', 'DIKONFIRMASI', 'DALAM_PENGIRIMAN', 'SELESAI'].includes(status)) {
    dot3.className = 'w-4 h-4 rounded-full bg-emerald-600 text-white flex items-center justify-center font-bold text-[9px]';
    dot3.innerText = '⚙️';
  }

  if (['DALAM_PENGIRIMAN', 'SELESAI'].includes(status)) {
    dot4.className = 'w-4 h-4 rounded-full bg-purple-600 text-white flex items-center justify-center font-bold text-[9px] animate-pulse';
    dot4.innerText = '🚚';
  }

  if (status === 'SELESAI') {
    dot5.className = 'w-4 h-4 rounded-full bg-emerald-600 text-white flex items-center justify-center font-bold text-[9px]';
    dot5.innerText = '✓';
  }
}

function setPaymentMethod(method) {
  state.activePaymentMethod = method;

  // Toggle button tabs
  ['qris', 'va', 'ewallet'].forEach(m => {
    const btn = document.getElementById(`pay-tab-${m}`);
    const view = document.getElementById(`payment-view-${m}`);
    if (m === method.toLowerCase()) {
      btn.className = 'pay-method-btn p-3 rounded-xl border-2 border-emerald-600 bg-emerald-50 text-emerald-900 font-bold text-xs flex flex-col items-center gap-1 transition';
      view.classList.remove('hidden');
    } else {
      btn.className = 'pay-method-btn p-3 rounded-xl border border-gray-200 bg-white text-gray-700 hover:bg-gray-50 font-bold text-xs flex flex-col items-center gap-1 transition';
      view.classList.add('hidden');
    }
  });

  lucide.createIcons();
}

function selectBank(bank) {
  state.selectedBank = bank;

  document.querySelectorAll('.bank-pill').forEach(el => {
    if (el.innerText.trim() === bank) {
      el.className = 'bank-pill p-2 rounded-xl border-2 border-emerald-600 bg-emerald-50 text-xs font-bold text-emerald-800 transition';
    } else {
      el.className = 'bank-pill p-2 rounded-xl border border-gray-200 bg-white text-xs font-medium text-gray-700 hover:bg-gray-50 transition';
    }
  });

  state.activePaymentMethod = `Bank Transfer – ${bank}`;
  document.getElementById('va-bank-label').innerText = `Nomor Virtual Account ${bank}`;
  document.getElementById('va-number').innerText = VA_NUMBERS[bank] || VA_NUMBERS['BCA'];
}

async function simulateSuccessfulPayment() {
  // 1. Skenario Utama: Pembayaran Checkout Pending (Baru akan dicatat di database setelah bayar)
  if (state.pendingCheckout) {
    const payload = {
      product_id: state.pendingCheckout.product_id,
      quantity_kg: state.pendingCheckout.quantity_kg,
      customer_name: state.pendingCheckout.customer_name,
      customer_company: state.pendingCheckout.customer_company,
      customer_phone: state.pendingCheckout.customer_phone,
      delivery_date: state.pendingCheckout.delivery_date,
      delivery_address: state.pendingCheckout.delivery_address,
      notes: state.pendingCheckout.notes,
      payment_method: state.activePaymentMethod || 'QRIS'
    };

    try {
      const res = await fetch('/api/orders', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });

      if (!res.ok) {
        const err = await res.json();
        showToast(err.detail || 'Pembayaran gagal diverifikasi', false);
        return false;
      }

      const createdOrder = await res.json();
      state.activeOrder = createdOrder;
      state.pendingCheckout = null;

      // Confetti celebration
      if (window.confetti) {
        window.confetti({ particleCount: 130, spread: 80, origin: { y: 0.6 } });
      }

      // Tutup modal pembayaran & tampilkan bukti pembayaran sukses
      closePaymentModal();
      renderPaymentOrder(createdOrder);
      switchTab('payment');

      showToast(`Pembayaran Berhasil! Pesanan ${createdOrder.id} resmi dicatat di database & produk segera diproses.`);

      await Promise.all([
        fetchProducts(),
        fetchStats(),
        loadDashboardOrders(),
        fetchNotifications()
      ]);
      return true;
    } catch (err) {
      console.error('Error confirming payment and recording order:', err);
      showToast('Gagal memverifikasi pembayaran ke server', false);
      return false;
    }
  }

  // 2. Skenario Pesanan yang sudah ada di database
  if (state.activeOrder) {
    try {
      const res = await fetch(`/api/orders/${state.activeOrder.id}/pay`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          payment_method: state.activePaymentMethod || 'QRIS',
          reference_number: `SIM-PAY-${Date.now()}`
        })
      });

      if (!res.ok) {
        showToast('Gagal memproses pembayaran', false);
        return false;
      }

      const updated = await res.json();
      state.activeOrder = updated;

      if (window.confetti) {
        window.confetti({ particleCount: 120, spread: 70, origin: { y: 0.6 } });
      }

      closePaymentModal();
      renderPaymentOrder(updated);
      showToast(`Pembayaran Rp ${updated.total_amount.toLocaleString('id-ID')} Berhasil! Produk segera diproses.`);
      await Promise.all([fetchStats(), loadDashboardOrders(), fetchNotifications()]);
      return true;
    } catch (err) {
      console.error('Payment error:', err);
      showToast('Terjadi kesalahan verifikasi pembayaran', false);
      return false;
    }
  } else {
    showToast('Silakan pilih produk tembakau dan tentukan kuantitas terlebih dahulu', false);
    return false;
  }
}

function viewPaymentForOrder(orderId) {
  const o = state.orders.find(item => item.id === orderId);
  if (o) {
    renderPaymentOrder(o);
    switchTab('payment');
  }
}

// ==================== ORDER DETAIL MODAL & KPI FILTERS ====================
async function viewOrderDetail(orderId) {
  let order = state.orders.find(item => item.id === orderId);
  if (!order) {
    try {
      const res = await fetch(`/api/orders/${orderId}`);
      if (res.ok) order = await res.json();
    } catch (err) {
      console.error('Failed to fetch order detail:', err);
    }
  }

  if (!order) {
    showToast('Detail pesanan tidak ditemukan', false);
    return;
  }

  state.activeOrder = order;

  // Populate Order Detail Modal Elements
  const idEl = document.getElementById('detail-modal-id');
  const badgeEl = document.getElementById('detail-modal-status-badge');
  const dateEl = document.getElementById('detail-modal-date');
  const imgEl = document.getElementById('detail-modal-img');
  const prodEl = document.getElementById('detail-modal-product');
  const supEl = document.getElementById('detail-modal-supplier');
  const qtyEl = document.getElementById('detail-modal-qty');
  const totalEl = document.getElementById('detail-modal-total');
  const payStatusEl = document.getElementById('detail-modal-payment-status');
  const locEl = document.getElementById('detail-modal-location');
  const progEl = document.getElementById('detail-modal-progress');
  const driverEl = document.getElementById('detail-modal-driver');
  const phoneEl = document.getElementById('detail-modal-driver-phone');
  const truckEl = document.getElementById('detail-modal-truck');
  const courierEl = document.getElementById('detail-modal-courier');
  const trackEl = document.getElementById('detail-modal-tracking');
  const custEl = document.getElementById('detail-modal-customer');
  const picEl = document.getElementById('detail-modal-pic');
  const targetDateEl = document.getElementById('detail-modal-target-date');
  const addrEl = document.getElementById('detail-modal-address');
  const notesEl = document.getElementById('detail-modal-notes');

  if (idEl) idEl.innerText = order.id;
  if (badgeEl) badgeEl.innerHTML = getStatusBadge(order.order_status);
  if (dateEl) dateEl.innerText = order.created_at || 'Hari ini';
  
  const product = state.products.find(p => p.id === order.product_id);
  if (imgEl) imgEl.src = (product && product.image_url) ? product.image_url : '/static/img/virginia_a.svg';
  
  if (prodEl) prodEl.innerText = `${order.product_name} (${order.grade})`;
  if (supEl) supEl.innerText = order.supplier_name;
  if (qtyEl) qtyEl.innerText = `${order.quantity_kg.toLocaleString('id-ID')} kg @ Rp ${order.price_per_kg.toLocaleString('id-ID')}/kg`;
  if (totalEl) totalEl.innerText = `Rp ${order.total_amount.toLocaleString('id-ID')}`;
  
  if (payStatusEl) {
    if (order.payment_status === 'LUNAS') {
      payStatusEl.className = 'inline-block mt-0.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800';
      payStatusEl.innerText = 'LUNAS (' + (order.payment_method || 'QRIS') + ')';
    } else {
      payStatusEl.className = 'inline-block mt-0.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 animate-pulse';
      payStatusEl.innerText = 'BELUM LUNAS';
    }
  }

  if (locEl) locEl.innerText = getShipmentLocation(order.order_status);
  if (progEl) progEl.style.width = `${getShipmentProgress(order.order_status)}%`;
  if (driverEl) driverEl.innerText = order.driver_name || 'Pak Joko Widodo';
  if (phoneEl) phoneEl.innerText = order.driver_phone || '0813-9988-7766';
  if (truckEl) truckEl.innerText = order.truck_plate || 'L 9283 UX';
  if (courierEl) courierEl.innerText = order.courier_name || 'Kargo Tembakau Nusantara';
  if (trackEl) trackEl.innerText = order.tracking_number || 'TRK-TMB-98210';
  if (custEl) custEl.innerText = order.customer_company || 'PR Sinar Mas';
  if (picEl) picEl.innerText = `PIC: ${order.customer_name || 'Bapak Suhartono'}`;
  if (targetDateEl) targetDateEl.innerText = `Jadwal Pengiriman: ${order.delivery_date}`;
  if (addrEl) addrEl.innerText = order.delivery_address;
  if (notesEl) notesEl.innerText = order.notes ? `Catatan Khusus: ${order.notes}` : '';

  const modal = document.getElementById('order-detail-modal');
  if (modal) modal.classList.remove('hidden');
  lucide.createIcons();
}

function closeOrderDetailModal() {
  const modal = document.getElementById('order-detail-modal');
  if (modal) modal.classList.add('hidden');
}

function goToPaymentFromDetail() {
  closeOrderDetailModal();
  if (state.activeOrder) {
    renderPaymentOrder(state.activeOrder);
  }
  switchTab('payment');
}

function goToInvoiceFromDetail() {
  closeOrderDetailModal();
  if (state.activeOrder) {
    openInvoiceModal();
  }
}

function filterOrdersFromKpi(status) {
  switchTab('orders');
  const sel = document.getElementById('order-history-status');
  if (sel) sel.value = status;
  loadHistoryOrders();
  showToast(`Menampilkan pesanan dengan status ${status}`);
}

// ==================== INVOICE & NOTA PEMESANAN ====================
function openInvoiceModal() {
  const o = state.activeOrder;
  if (!o) return;

  document.getElementById('inv-id').innerText = o.id;
  document.getElementById('inv-buyer').innerText = o.customer_company;
  document.getElementById('inv-pic').innerText = `${o.customer_name} (${o.customer_phone || '081234567890'})`;
  document.getElementById('inv-address').innerText = o.delivery_address;
  document.getElementById('inv-supplier').innerText = o.supplier_name;
  
  document.getElementById('inv-product').innerText = o.product_name;
  document.getElementById('inv-grade').innerText = `${o.grade} • Pengiriman: ${o.delivery_date}`;
  document.getElementById('inv-qty').innerText = `${o.quantity_kg.toLocaleString('id-ID')} kg`;
  document.getElementById('inv-rate').innerText = `Rp ${o.price_per_kg.toLocaleString('id-ID')}`;
  document.getElementById('inv-subtotal').innerText = `Rp ${o.subtotal.toLocaleString('id-ID')}`;
  document.getElementById('inv-shipping').innerText = `Rp ${o.shipping_cost.toLocaleString('id-ID')}`;
  document.getElementById('inv-total').innerText = `Rp ${o.total_amount.toLocaleString('id-ID')}`;
  
  const invPayStatus = document.getElementById('inv-payment-status');
  if (invPayStatus) {
    invPayStatus.innerText = `Status: ${o.payment_status} (${o.payment_method || 'QRIS'})`;
    invPayStatus.className = o.payment_status === 'LUNAS'
      ? 'text-emerald-700 font-bold text-[11px] mt-1'
      : 'text-amber-700 font-bold text-[11px] mt-1';
  }

  document.getElementById('inv-tracking').innerText = `No Resi: ${o.tracking_number || 'TRK-TMB-98210'} | Driver: ${o.driver_name || 'Pak Joko Widodo'} | Truk: ${o.truck_plate || 'L 9283 UX'}`;

  document.getElementById('invoice-modal').classList.remove('hidden');
  lucide.createIcons();
}

function closeInvoiceModal() {
  document.getElementById('invoice-modal').classList.add('hidden');
}

// ==================== RIWAYAT & PELACAKAN TRUK ====================
async function loadHistoryOrders() {
  try {
    const status = document.getElementById('order-history-status').value;
    const search = document.getElementById('order-history-search').value;
    
    let url = '/api/orders?';
    if (status && status !== 'SEMUA') url += `status=${status}&`;
    if (search) url += `search=${encodeURIComponent(search)}`;

    const res = await fetch(url);
    if (!res.ok) return;
    const orders = await res.json();

    const list = document.getElementById('order-history-list');
    if (orders.length === 0) {
      list.innerHTML = `
        <div class="py-12 text-center text-gray-400">
          <i data-lucide="package-x" class="w-10 h-10 mx-auto text-gray-300 mb-2"></i>
          <p class="font-bold text-gray-600">Tidak ada riwayat pengiriman.</p>
        </div>
      `;
      lucide.createIcons();
      return;
    }

    list.innerHTML = orders.map(o => `
      <div class="p-5 bg-gray-50 rounded-2xl border border-gray-200 hover:border-emerald-500 transition space-y-4">
        
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-gray-200">
          <div>
            <div class="flex items-center gap-2">
              <span class="font-mono font-bold text-sm text-brand-900">${o.id}</span>
              ${getStatusBadge(o.order_status)}
            </div>
            <p class="text-xs text-gray-500 mt-0.5">Dipesan pada: ${o.created_at}</p>
          </div>

          <div class="text-right">
            <span class="text-xs text-gray-400 block">Total Tagihan</span>
            <span class="font-mono font-black text-brand-900 text-base">Rp ${o.total_amount.toLocaleString('id-ID')}</span>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
          <div>
            <span class="text-gray-400 text-[10px] uppercase font-bold block">Komoditas Tembakau</span>
            <p class="font-bold text-gray-900">${o.product_name} (${o.grade})</p>
            <p class="text-gray-600">${o.quantity_kg.toLocaleString('id-ID')} kg</p>
          </div>
          <div>
            <span class="text-gray-400 text-[10px] uppercase font-bold block">Tujuan Pengiriman</span>
            <p class="font-semibold text-gray-800 line-clamp-1">${o.delivery_address}</p>
            <p class="text-gray-500 text-[11px]">Jadwal: ${o.delivery_date}</p>
          </div>
          <div>
            <span class="text-gray-400 text-[10px] uppercase font-bold block">Armada Pengiriman</span>
            <p class="font-bold text-emerald-800 flex items-center gap-1">
              <i data-lucide="truck" class="w-3.5 h-3.5"></i> ${o.driver_name || 'Pak Joko Widodo'} (${o.truck_plate || 'L 9283 UX'})
            </p>
            <p class="text-[10px] font-mono text-gray-500">Resi: ${o.tracking_number || 'TRK-TMB-98210'}</p>
          </div>
        </div>

        <!-- Interactive Shipment Tracking Timeline -->
        <div class="pt-3 border-t border-gray-200">
          <div class="flex items-center justify-between text-[11px] font-medium text-gray-600 mb-1.5">
            <span class="flex items-center gap-1 text-emerald-700 font-bold">
              <i data-lucide="navigation" class="w-3 h-3"></i> Posisi: ${getShipmentLocation(o.order_status)}
            </span>
            <span class="text-gray-400 font-mono">GPS Aktif</span>
          </div>
          
          <div class="w-full bg-gray-200 h-2 rounded-full overflow-hidden">
            <div class="bg-gradient-to-r from-emerald-600 to-brand-800 h-full rounded-full transition-all duration-500" style="width: ${getShipmentProgress(o.order_status)}%"></div>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-wrap items-center justify-end gap-2 pt-1">
          <button onclick="viewOrderDetail('${o.id}')" class="px-3 py-1.5 text-xs font-bold bg-white border border-gray-200 text-gray-700 hover:bg-gray-100 rounded-xl transition flex items-center gap-1">
            <i data-lucide="map-pin" class="w-3.5 h-3.5 text-emerald-700"></i> Detail & Lacak
          </button>
          <button onclick="viewPaymentForOrder('${o.id}')" class="px-3 py-1.5 text-xs font-bold bg-white border border-gray-200 text-gray-700 hover:bg-gray-100 rounded-xl transition">
            Lihat Pembayaran
          </button>
          <button onclick="openInvoiceForOrder('${o.id}')" class="px-3 py-1.5 text-xs font-bold bg-emerald-700 hover:bg-emerald-600 text-white rounded-xl shadow-sm transition">
            Cetak Surat Jalan
          </button>
        </div>

      </div>
    `).join('');

    lucide.createIcons();
  } catch (err) {
    console.error('Failed to load history orders:', err);
  }
}

function getShipmentLocation(status) {
  switch (status.toUpperCase()) {
    case 'MENUNGGU': return 'Menunggu Antrian Gudang Pengepul';
    case 'DIKONFIRMASI': return 'Tahap Penimbangan & Quality Inspection';
    case 'DIPROSES': return 'Pemuatan ke Truk Tronton Box';
    case 'DALAM_PENGIRIMAN': return 'Melintasi Tol Trans Jawa / Jalur Pantura';
    case 'SELESAI': return 'Telah Sampai & Dibongkar di Gudang Pabrik';
    default: return 'Gudang Ekspedisi';
  }
}

function getShipmentProgress(status) {
  switch (status.toUpperCase()) {
    case 'MENUNGGU': return 15;
    case 'DIKONFIRMASI': return 35;
    case 'DIPROSES': return 55;
    case 'DALAM_PENGIRIMAN': return 80;
    case 'SELESAI': return 100;
    default: return 10;
  }
}

function openInvoiceForOrder(orderId) {
  const o = state.orders.find(item => item.id === orderId);
  if (o) {
    state.activeOrder = o;
    openInvoiceModal();
  }
}

// ==================== PANEL ADMIN / PENGEPUL ====================
function loadAdminOrdersDropdown() {
  const select = document.getElementById('admin-order-select');
  if (!select) return;
  select.innerHTML = state.orders.map(o => `
    <option value="${o.id}">${o.id} - ${o.product_name} (${o.quantity_kg}kg) [${o.order_status}]</option>
  `).join('');
  onAdminOrderSelected();
}

function onAdminOrderSelected() {
  const select = document.getElementById('admin-order-select');
  if (!select || !select.value) return;
  const order = state.orders.find(o => o.id === select.value);
  if (!order) return;

  const statusSel = document.getElementById('admin-new-status');
  const driverInput = document.getElementById('admin-driver-name');
  const plateInput = document.getElementById('admin-truck-plate');
  if (statusSel && order.order_status) statusSel.value = order.order_status;
  if (driverInput && order.driver_name) driverInput.value = order.driver_name;
  if (plateInput && order.truck_plate) plateInput.value = order.truck_plate;
}

async function adminUpdateOrderStatus() {
  const orderId = document.getElementById('admin-order-select').value;
  const newStatus = document.getElementById('admin-new-status').value;
  const driver = document.getElementById('admin-driver-name').value;
  const plate = document.getElementById('admin-truck-plate').value;

  if (!orderId) {
    showToast('Pilih pesanan yang akan diubah', false);
    return;
  }

  try {
    const res = await fetch(`/api/orders/${orderId}/status`, {
      method: 'PATCH',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        order_status: newStatus,
        driver_name: driver,
        truck_plate: plate
      })
    });

    if (!res.ok) {
      showToast('Gagal memperbarui status pesanan', false);
      return;
    }

    const updated = await res.json();
    showToast(`Status pesanan ${orderId} berhasil diubah ke ${newStatus}!`);
    await loadAllData();
    loadAdminOrdersDropdown();
  } catch (err) {
    console.error('Admin update order status error:', err);
    showToast('Terjadi kesalahan update status', false);
  }
}

async function adminUpdateMarketPrice() {
  const variety = document.getElementById('admin-price-variety').value;
  const grade = document.getElementById('admin-price-grade').value;
  const newPrice = parseInt(document.getElementById('admin-new-price').value, 10);

  if (!newPrice || newPrice <= 0) {
    showToast('Masukkan harga yang valid', false);
    return;
  }

  try {
    const res = await fetch('/api/market-prices/update', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        variety: variety,
        grade: grade,
        new_price: newPrice
      })
    });

    if (!res.ok) {
      showToast('Gagal memperbarui harga pasar', false);
      return;
    }

    showToast(`Harga pasar resmi ${variety} ${grade} sukses dipublikasikan!`);
    await fetchMarketPrices();
    await fetchNotifications();
  } catch (err) {
    console.error('Admin update price error:', err);
    showToast('Terjadi kesalahan update harga', false);
  }
}

async function adminRestockProduct() {
  const select = document.getElementById('admin-restock-product-select');
  const qtyInput = document.getElementById('admin-restock-qty');
  if (!select || !qtyInput) return;

  const productId = select.value;
  const qty = parseInt(qtyInput.value, 10);

  if (!productId) {
    showToast('Pilih produk tembakau yang akan di-restock', false);
    return;
  }
  if (!qty || qty <= 0) {
    showToast('Masukkan jumlah kilogram restock yang valid', false);
    return;
  }

  try {
    const res = await fetch(`/api/products/${productId}/restock`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        product_id: productId,
        additional_stock: qty
      })
    });

    if (!res.ok) {
      const err = await res.json();
      showToast(err.detail || 'Gagal menambah stok', false);
      return;
    }

    const data = await res.json();
    showToast(`Sukses! ${data.name} ditambah ${qty.toLocaleString('id-ID')} kg. Total stok sekarang: ${data.new_stock_kg.toLocaleString('id-ID')} kg.`);

    await fetchProducts();
    await fetchStats();
    await fetchNotifications();
  } catch (err) {
    console.error('Error restocking product:', err);
    showToast('Terjadi kesalahan menghubungi server', false);
  }
}

// ==================== NOTIFICATIONS ====================
async function fetchNotifications() {
  try {
    const res = await fetch('/api/notifications');
    if (!res.ok) return;
    const notifs = await res.json();

    const unread = notifs.filter(n => n.is_read === 0).length;
    state.unreadNotifications = unread;
    const badge = document.getElementById('unread-badge');
    if (badge) {
      badge.innerText = unread;
      badge.style.display = unread > 0 ? 'flex' : 'none';
    }

    // Dropdown list
    const list = document.getElementById('notifications-list');
    if (list) {
      list.innerHTML = notifs.map(n => `
        <div class="p-3 hover:bg-gray-50 transition cursor-pointer ${n.is_read === 0 ? 'bg-emerald-50/40' : ''}">
          <div class="flex items-center justify-between mb-0.5">
            <span class="font-bold text-gray-900">${n.title}</span>
            <span class="text-[9px] text-gray-400">${n.created_at.split(' ')[1] || ''}</span>
          </div>
          <p class="text-[11px] text-gray-600">${n.message}</p>
        </div>
      `).join('');
    }

    // Dashboard quick stream
    const quickList = document.getElementById('quick-notifications-list');
    if (quickList) {
      quickList.innerHTML = notifs.slice(0, 3).map(n => `
        <div class="p-2.5 rounded-xl bg-gray-50 border border-gray-100">
          <div class="flex items-center justify-between mb-1">
            <span class="font-bold text-gray-800 text-xs">${n.title}</span>
            <span class="text-[9px] text-gray-400">${n.created_at.split(' ')[0]}</span>
          </div>
          <p class="text-[11px] text-gray-500 leading-snug">${n.message}</p>
        </div>
      `).join('');
    }
    lucide.createIcons();
  } catch (err) {
    console.error('Failed to fetch notifications:', err);
  }
}

function toggleNotifications() {
  const panel = document.getElementById('notifications-panel');
  panel.classList.toggle('hidden');
}

async function markAllNotificationsRead() {
  try {
    await fetch('/api/notifications/read-all', { method: 'POST' });
    state.unreadNotifications = 0;
    const badge = document.getElementById('unread-badge');
    if (badge) badge.style.display = 'none';
    await fetchNotifications();
  } catch (err) {
    console.error('Error marking read:', err);
  }
}

// ==================== TOAST & CLIPBOARD HELPER ====================
let _toastTimer = null;

function showToast(message, isSuccess = true) {
  const toast = document.getElementById('toast');
  const toastBox = document.getElementById('toast-box');
  const toastMsg = document.getElementById('toast-message');
  const toastIcon = document.getElementById('toast-icon');

  if (!toast || !toastMsg) return;

  if (_toastTimer) clearTimeout(_toastTimer);

  toastMsg.innerText = message;
  if (toastBox) {
    toastBox.className = isSuccess
      ? 'bg-brand-900 text-white px-5 py-3.5 rounded-2xl shadow-2xl border border-brand-700 flex items-center gap-3 text-xs font-semibold max-w-sm'
      : 'bg-rose-950 text-white px-5 py-3.5 rounded-2xl shadow-2xl border border-rose-600 flex items-center gap-3 text-xs font-semibold max-w-sm';
  }
  if (toastIcon) {
    toastIcon.setAttribute('data-lucide', isSuccess ? 'check-circle' : 'alert-circle');
    toastIcon.className = isSuccess ? 'w-4 h-4 text-emerald-400 flex-shrink-0' : 'w-4 h-4 text-rose-400 flex-shrink-0';
    try { lucide.createIcons(); } catch (e) {}
  }

  toast.classList.remove('translate-y-24', 'opacity-0');
  toast.classList.add('translate-y-0', 'opacity-100');

  _toastTimer = setTimeout(() => {
    toast.classList.remove('translate-y-0', 'opacity-100');
    toast.classList.add('translate-y-24', 'opacity-0');
  }, 3500);
}

function copyToClipboard(text, msg) {
  navigator.clipboard.writeText(text).then(() => {
    showToast(msg || 'Berhasil disalin ke clipboard!');
  }).catch(() => {
    showToast('Teks disalin: ' + text);
  });
}
