<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERP-Lite - Professional Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { font-family: 'Inter', sans-serif; }
        .sidebar-item { border-left: 3px solid transparent; transition: all 0.2s; }
        .sidebar-item:hover { background: linear-gradient(90deg, rgba(59, 130, 246, 0.1) 0%, transparent 100%); border-left-color: #3b82f6; }
        .sidebar-item.active { background: linear-gradient(90deg, rgba(59, 130, 246, 0.15) 0%, transparent 100%); border-left-color: #3b82f6; font-weight: 600; color: #1d4ed8; }
        .stat-card { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); }
        .notification-item { border-left: 3px solid transparent; transition: all 0.2s; }
        .notification-item:hover { background: #f9fafb; border-left-color: #3b82f6; }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Login Screen -->
    <div id="login-screen" class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 via-white to-indigo-50 px-4">
        <div class="max-w-md w-full bg-white p-10 rounded-2xl shadow-xl">
            <div class="text-center">
                <div class="mx-auto h-16 w-16 bg-gradient-to-br from-teal-500 to-teal-600 rounded-2xl flex items-center justify-center mb-4 shadow-lg">
                    <i class="fas fa-cube text-3xl text-white"></i>
                </div>
                <h2 class="text-3xl font-bold text-gray-900">ERP-Lite</h2>
                <p class="mt-2 text-sm text-gray-600">Multi-Warehouse Supplier ERP</p>
            </div>
            <form id="login-form" class="mt-8 space-y-6">
                <div class="space-y-4">
                    <div>
                        <label class="text-sm font-medium text-gray-700 block mb-2">Email</label>
                        <input id="email" type="email" required value="admin@erp-lite.test"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700 block mb-2">Password</label>
                        <input id="password" type="password" required value="password"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                    </div>
                </div>
                <div id="login-error" class="hidden p-4 bg-red-50 border-l-4 border-red-500 rounded-lg">
                    <p class="text-sm text-red-700"></p>
                </div>
                <button type="submit"
                    class="w-full py-3 px-4 rounded-lg text-white bg-gradient-to-r from-teal-600 to-teal-500 hover:from-teal-700 hover:to-teal-600 font-medium transition-all">
                    <span id="login-text">Sign In</span>
                    <span id="login-spinner" class="hidden"><i class="fas fa-spinner fa-spin ml-2"></i></span>
                </button>
            </form>
        </div>
    </div>

    <!-- Dashboard -->
    <div id="dashboard" class="hidden min-h-screen flex">
        <!-- Sidebar -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-gray-200 transform -translate-x-full transition-transform lg:translate-x-0">
            <div class="h-full flex flex-col">
                <!-- Logo -->
                <div class="h-16 flex items-center justify-between px-6 border-b border-gray-200 bg-gradient-to-r from-teal-600 to-teal-500">
                    <div class="flex items-center space-x-3">
                        <div class="h-10 w-10 bg-white rounded-xl flex items-center justify-center shadow">
                            <i class="fas fa-cube text-xl text-teal-600"></i>
                        </div>
                        <span class="text-xl font-bold text-white">ERP-Lite</span>
                    </div>
                    <button id="sidebar-close" class="lg:hidden text-white">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 overflow-y-auto py-4">
                    <div class="px-3 space-y-1">
                        <div class="px-3 py-2 text-xs font-semibold text-gray-500 uppercase">Home</div>
                        <a href="#" class="sidebar-item active flex items-center px-4 py-3 rounded-lg">
                            <i class="fas fa-tachometer-alt w-5"></i>
                            <span class="ml-3">Dashboard</span>
                        </a>
                    </div>

                    <div class="px-3 mt-6 space-y-1">
                        <div class="px-3 py-2 text-xs font-semibold text-gray-500 uppercase">Modules</div>
                        <a href="#" class="sidebar-item flex items-center px-4 py-3 text-gray-700 rounded-lg">
                            <i class="fas fa-warehouse w-5"></i>
                            <span class="ml-3">Warehouses</span>
                        </a>
                        <a href="#" class="sidebar-item flex items-center px-4 py-3 text-gray-700 rounded-lg">
                            <i class="fas fa-box w-5"></i>
                            <span class="ml-3">Products</span>
                        </a>
                        <a href="#" class="sidebar-item flex items-center px-4 py-3 text-gray-700 rounded-lg">
                            <i class="fas fa-truck w-5"></i>
                            <span class="ml-3">Suppliers</span>
                        </a>
                        <a href="#" class="sidebar-item flex items-center px-4 py-3 text-gray-700 rounded-lg">
                            <i class="fas fa-dolly w-5"></i>
                            <span class="ml-3">Deliveries</span>
                        </a>
                        <a href="#" class="sidebar-item flex items-center px-4 py-3 text-gray-700 rounded-lg">
                            <i class="fas fa-users w-5"></i>
                            <span class="ml-3">Customers</span>
                        </a>
                        <a href="#" class="sidebar-item flex items-center px-4 py-3 text-gray-700 rounded-lg">
                            <i class="fas fa-file-invoice-dollar w-5"></i>
                            <span class="ml-3">Invoices</span>
                        </a>
                        <a href="#" class="sidebar-item flex items-center px-4 py-3 text-gray-700 rounded-lg">
                            <i class="fas fa-money-bill-wave w-5"></i>
                            <span class="ml-3">Payments</span>
                        </a>
                        <a href="#" class="sidebar-item flex items-center px-4 py-3 text-gray-700 rounded-lg">
                            <i class="fas fa-file-alt w-5"></i>
                            <span class="ml-3">Quotations</span>
                        </a>
                    </div>

                    <div class="px-3 mt-6 space-y-1">
                        <div class="px-3 py-2 text-xs font-semibold text-gray-500 uppercase">Reports</div>
                        <a href="#" class="sidebar-item flex items-center px-4 py-3 text-gray-700 rounded-lg">
                            <i class="fas fa-chart-bar w-5"></i>
                            <span class="ml-3">Analytics</span>
                        </a>
                        <a href="#" class="sidebar-item flex items-center px-4 py-3 text-gray-700 rounded-lg">
                            <i class="fas fa-history w-5"></i>
                            <span class="ml-3">Audit Trail</span>
                        </a>
                    </div>
                </nav>

                <!-- User Profile -->
                <div class="p-4 border-t border-gray-200">
                    <div class="flex items-center space-x-3">
                        <div class="h-10 w-10 rounded-full bg-gradient-to-br from-teal-500 to-teal-600 flex items-center justify-center text-white font-semibold">
                            <span id="user-avatar"></span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 truncate" id="sidebar-user-name"></p>
                            <p class="text-xs text-gray-500 truncate" id="sidebar-user-email"></p>
                        </div>
                        <button id="logout-btn" class="text-gray-400 hover:text-red-500">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Mobile Overlay -->
        <div id="sidebar-overlay" class="hidden fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden"></div>

        <!-- Main Content -->
        <div class="flex-1 lg:ml-64">
            <!-- Header -->
            <header class="bg-white border-b border-gray-200 sticky top-0 z-30">
                <div class="px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                    <button id="sidebar-toggle" class="lg:hidden text-gray-500">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <h1 class="text-2xl font-bold text-gray-900 hidden sm:block">Dashboard</h1>
                    <div class="flex items-center space-x-4">
                        <button class="relative text-gray-500 hover:text-gray-700">
                            <i class="fas fa-bell text-xl"></i>
                            <span class="absolute -top-1 -right-1 h-5 w-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">0</span>
                        </button>
                        <div class="hidden sm:flex items-center space-x-3 pl-4 border-l">
                            <div class="h-10 w-10 rounded-full bg-gradient-to-br from-teal-500 to-teal-600 flex items-center justify-center text-white font-semibold">
                                <span id="header-avatar"></span>
                            </div>
                            <div>
                                <p class="text-sm font-medium" id="header-name"></p>
                                <p class="text-xs text-gray-500">Administrator</p>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="p-4 sm:p-6 lg:p-8">
                <!-- Stats -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="stat-card bg-white rounded-xl shadow-sm p-6 border">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Invoices</p>
                                <h3 class="text-3xl font-bold mt-2" id="stat-invoices">0</h3>
                                <p class="text-sm text-teal-600 mt-2">
                                    <i class="fas fa-arrow-up mr-1"></i><span id="trend-invoices">0 this month</span>
                                </p>
                            </div>
                            <div class="h-12 w-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-shopping-cart text-xl text-blue-600"></i>
                            </div>
                        </div>
                    </div>

                    <div class="stat-card bg-white rounded-xl shadow-sm p-6 border">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Revenue</p>
                                <h3 class="text-3xl font-bold mt-2" id="stat-revenue">₱0</h3>
                                <p class="text-sm text-teal-600 mt-2">
                                    <i class="fas fa-arrow-up mr-1"></i><span id="trend-revenue">+0%</span>
                                </p>
                            </div>
                            <div class="h-12 w-12 bg-orange-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-dollar-sign text-xl text-orange-600"></i>
                            </div>
                        </div>
                    </div>

                    <div class="stat-card bg-white rounded-xl shadow-sm p-6 border">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Customers</p>
                                <h3 class="text-3xl font-bold mt-2" id="stat-customers">0</h3>
                                <p class="text-sm text-teal-600 mt-2">
                                    <i class="fas fa-arrow-up mr-1"></i><span id="trend-customers">0 new</span>
                                </p>
                            </div>
                            <div class="h-12 w-12 bg-cyan-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-users text-xl text-cyan-600"></i>
                            </div>
                        </div>
                    </div>

                    <div class="stat-card bg-white rounded-xl shadow-sm p-6 border">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Deliveries</p>
                                <h3 class="text-3xl font-bold mt-2" id="stat-deliveries">0</h3>
                                <p class="text-sm text-blue-600 mt-2">
                                    <i class="fas fa-clock mr-1"></i><span id="trend-deliveries">0 pending</span>
                                </p>
                            </div>
                            <div class="h-12 w-12 bg-purple-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-truck text-xl text-purple-600"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Left: 2/3 -->
                    <div class="lg:col-span-2 space-y-8">
                        <!-- Recent Invoices -->
                        <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
                            <div class="p-6 border-b">
                                <div class="flex justify-between">
                                    <h2 class="text-lg font-bold">Recent Invoices</h2>
                                    <button class="text-sm text-teal-600 font-medium">View All</button>
                                </div>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Invoice</th>
                                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Customer</th>
                                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Amount</th>
                                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                                            <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="invoices-table" class="divide-y">
                                        <tr><td colspan="5" class="px-6 py-12 text-center text-gray-500">No invoices yet</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Revenue Chart -->
                        <div class="bg-white rounded-xl shadow-sm border p-6">
                            <h2 class="text-lg font-bold mb-6">Revenue Stream</h2>
                            <div style="position:relative; height:300px">
                                <canvas id="revenueChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Right: 1/3 -->
                    <div class="space-y-8">
                        <!-- Notifications -->
                        <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
                            <div class="p-6 border-b">
                                <h2 class="text-lg font-bold">Notifications</h2>
                            </div>
                            <div class="divide-y">
                                <div class="p-4">
                                    <p class="text-xs font-semibold text-gray-500 uppercase mb-3">Today</p>
                                    <div class="notification-item flex space-x-3 p-3 rounded-lg">
                                        <div class="h-10 w-10 bg-teal-100 rounded-full flex items-center justify-center flex-shrink-0">
                                            <i class="fas fa-check text-teal-600"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium">Dashboard loaded</p>
                                            <p class="text-xs text-gray-500">System is ready</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Top Products -->
                        <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
                            <div class="p-6 border-b flex justify-between">
                                <h2 class="text-lg font-bold">Top Products</h2>
                                <i class="fas fa-ellipsis-v text-gray-400"></i>
                            </div>
                            <div id="top-products" class="p-6">
                                <p class="text-sm text-gray-500 text-center py-4">No data available</p>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        const API = 'http://localhost:9000/api';
        let token = localStorage.getItem('auth_token');
        let user = null;

        axios.defaults.baseURL = API;
        axios.interceptors.request.use(config => {
            if (token) config.headers.Authorization = `Bearer ${token}`;
            return config;
        });

        if (token) fetchUser();
        else document.getElementById('login-screen').classList.remove('hidden');

        // Login
        document.getElementById('login-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const btn = e.target.querySelector('button');
            btn.disabled = true;
            document.getElementById('login-text').textContent = 'Signing in...';
            document.getElementById('login-spinner').classList.remove('hidden');

            try {
                const { data } = await axios.post('/auth/login', { email, password });
                token = data.data.token;
                localStorage.setItem('auth_token', token);
                await fetchUser();
            } catch (error) {
                document.getElementById('login-error').classList.remove('hidden');
                document.getElementById('login-error').querySelector('p').textContent = error.response?.data?.message || 'Login failed';
                btn.disabled = false;
                document.getElementById('login-text').textContent = 'Sign In';
                document.getElementById('login-spinner').classList.add('hidden');
            }
        });

        async function fetchUser() {
            try {
                const { data } = await axios.get('/auth/me');
                user = data.data;
                const initials = user.name.split(' ').map(n => n[0]).join('').toUpperCase();
                document.getElementById('user-avatar').textContent = initials;
                document.getElementById('header-avatar').textContent = initials;
                document.getElementById('sidebar-user-name').textContent = user.name;
                document.getElementById('sidebar-user-email').textContent = user.email;
                document.getElementById('header-name').textContent = user.name;
                
                document.getElementById('login-screen').classList.add('hidden');
                document.getElementById('dashboard').classList.remove('hidden');
                loadDashboard();
            } catch (error) {
                localStorage.removeItem('auth_token');
                token = null;
                document.getElementById('login-screen').classList.remove('hidden');
            }
        }

        async function loadDashboard() {
            try {
                const [inv, cust, deliv, prod] = await Promise.all([
                    axios.get('/invoices'),
                    axios.get('/customers'),
                    axios.get('/supplier-deliveries'),
                    axios.get('/products')
                ]);

                document.getElementById('stat-invoices').textContent = inv.data.data.total || 0;
                document.getElementById('stat-customers').textContent = cust.data.data.total || 0;
                document.getElementById('stat-deliveries').textContent = deliv.data.data.total || 0;
                
                const pending = deliv.data.data.data?.filter(d => d.status === 'pending').length || 0;
                document.getElementById('trend-deliveries').textContent = `${pending} pending`;

                const revenue = inv.data.data.data?.reduce((s, i) => s + parseFloat(i.total || 0), 0) || 0;
                document.getElementById('stat-revenue').textContent = `₱${revenue.toLocaleString('en-PH', {minimumFractionDigits:2})}`;

                loadInvoices(inv.data.data.data || []);
                initChart();
                loadTopProducts(prod.data.data.data || []);
            } catch (e) {
                console.error(e);
            }
        }

        function loadInvoices(invoices) {
            const tbody = document.getElementById('invoices-table');
            if (!invoices.length) return;

            tbody.innerHTML = invoices.slice(0,5).map(inv => `
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium">${inv.invoice_number}</div>
                        <div class="text-xs text-gray-500">${new Date(inv.invoice_date).toLocaleDateString()}</div>
                    </td>
                    <td class="px-6 py-4 text-sm">${inv.customer?.name || 'N/A'}</td>
                    <td class="px-6 py-4 text-sm font-semibold">₱${parseFloat(inv.total||0).toLocaleString()}</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 text-xs font-semibold rounded-full ${
                            inv.status==='paid' ? 'bg-green-100 text-green-800' :
                            inv.status==='partial' ? 'bg-yellow-100 text-yellow-800' :
                            'bg-red-100 text-red-800'
                        }">${inv.status||'unpaid'}</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <button class="text-teal-600 hover:text-teal-800"><i class="fas fa-eye"></i></button>
                    </td>
                </tr>
            `).join('');
        }

        function initChart() {
            new Chart(document.getElementById('revenueChart'), {
                type: 'bar',
                data: {
                    labels: ['Q1', 'Q2', 'Q3', 'Q4'],
                    datasets: [{
                        label: 'Invoices',
                        data: [12000, 19000, 15000, 22000],
                        backgroundColor: 'rgba(20, 184, 166, 0.8)'
                    }, {
                        label: 'Payments',
                        data: [8000, 15000, 12000, 18000],
                        backgroundColor: 'rgba(34, 197, 94, 0.8)'
                    }, {
                        label: 'Deliveries',
                        data: [5000, 8000, 10000, 12000],
                        backgroundColor: 'rgba(168, 85, 247, 0.8)'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'top' } },
                    scales: {
                        x: { stacked: true },
                        y: { stacked: true, beginAtZero: true, ticks: { callback: v => '₱'+v.toLocaleString() } }
                    }
                }
            });
        }

        function loadTopProducts(products) {
            const container = document.getElementById('top-products');
            if (!products.length) return;

            const colors = ['orange', 'teal', 'purple'];
            container.innerHTML = products.slice(0,3).map((p,i) => {
                const progress = Math.random()*100;
                const color = colors[i%3];
                return `
                    <div class="mb-4">
                        <div class="flex justify-between mb-2">
                            <span class="text-sm font-medium">${p.name}</span>
                            <span class="text-sm font-semibold text-${color}-600">₱${parseFloat(p.selling_price||0).toLocaleString()}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-${color}-500 h-2 rounded-full" style="width:${progress}%"></div>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">${p.category||'General'}</p>
                    </div>
                `;
            }).join('');
        }

        // Logout
        document.getElementById('logout-btn').addEventListener('click', async () => {
            try { await axios.post('/auth/logout'); } catch(e) {}
            localStorage.removeItem('auth_token');
            location.reload();
        });

        // Sidebar toggle
        const toggle = document.getElementById('sidebar-toggle');
        const close = document.getElementById('sidebar-close');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');

        toggle?.addEventListener('click', () => {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
        });

        [close, overlay].forEach(el => el?.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        }));
    </script>
</body>
</html>
