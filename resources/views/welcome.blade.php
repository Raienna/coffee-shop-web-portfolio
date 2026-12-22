<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - Coffee Shop</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>
<body class="bg-gray-100">
  <nav class="fixed top-0 left-0 w-full shadow z-50 p-4 flex justify-between items-center bg-yellow-800">
    <div class="text-2xl font-bold text-white">Coffee Shop</div>
    <div class="space-x-4">
      <a href="dashboard-bar.html" class="text-white">Bar</a>
      <a href="dashboard-kitchen.html" class="text-white">Kitchen</a>
      <a href="admin.html" class="text-white font-bold">Admin</a>
      <a href="index.html" class="text-white">Home</a>
      <a href="dashboard-user.html" class="text-white">User</a>
    </div>
  </nav>
  <main class="max-w-5xl mx-auto pt-24">
    <h1 class="text-3xl font-bold mb-8 text-brown-800">DASHBOARD ADMIN</h1>
    <!-- QR Manajemen Section -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
      <div>
        <div>
          <h3 class="text-lg font-semibold mb-2 text-yellow-900">Manajemen QR Meja</h3>
          <form id="qrMejaForm" class="flex flex-col md:flex-row gap-2 mb-4">
            <input type="number" id="qrMejaInput" min="1" placeholder="Nomor Meja" class="border border-yellow-600 rounded p-2 w-24" />
            <input type="text" id="qrMejaLokasiInput" placeholder="Lokasi (misal: Dekat Jendela)" class="border border-yellow-600 rounded p-2 w-40" />
            <input type="number" id="qrMejaKapasitasInput" min="1" placeholder="Kapasitas" class="border border-yellow-600 rounded p-2 w-24" />
            <button id="qrMejaSubmitBtn" type="submit" class="bg-yellow-600 text-white px-4 py-2 rounded hover:bg-yellow-700">Tambah</button>
            <button type="button" id="qrMejaCancelBtn" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500 hidden">Batal Edit</button>
          </form>
        </div>


        <div class="flex items-center justify-between mb-2">
          <h2 class="text-md font-semibold text-yellow-900">QR Meja (Untuk Pemesanan Setiap Meja)</h2>
          <div class="flex gap-2">
            <button id="qrGridViewBtn" class="px-3 py-1 rounded border border-yellow-600 text-yellow-700 bg-white hover:bg-yellow-100 focus:bg-yellow-200" title="Grid View">
              <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
            </button>
            <button id="qrListViewBtn" class="px-3 py-1 rounded border border-yellow-600 text-yellow-700 bg-yellow-100 hover:bg-yellow-200 focus:bg-yellow-200" title="List View">
              <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="4" y="5" width="16" height="3"/><rect x="4" y="10.5" width="16" height="3"/><rect x="4" y="16" width="16" height="3"/></svg>
            </button>
          </div>
        </div>
        <div id="qrMejaViewContainer"></div>
        <!-- CRUD QR Meja Section -->
        </div>
      </div>
    </div>
    <script>
      // CRUD QR Meja
      let qrMejaList = Array.from({length: 10}, (_, i) => ({ no: i+1, lokasi: '', kapasitas: 4 }));
      let qrMejaEditIdx = null;
      let qrMejaViewMode = 'list';
      function renderQrMejaTable() {
        const container = document.getElementById('qrMejaViewContainer');
        if(qrMejaViewMode === 'list') {
          container.innerHTML = `
            <div class="overflow-x-auto">
              <table class="min-w-full text-sm">
                <thead>
                  <tr class="bg-yellow-100 text-yellow-800">
                    <th class="p-2 text-left">No</th>
                    <th class="p-2 text-left">QR Code</th>
                    <th class="p-2 text-left">Nomor Meja</th>
                    <th class="p-2 text-left">Lokasi</th>
                    <th class="p-2 text-left">Kapasitas</th>
                    <th class="p-2 text-left">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  ${qrMejaList.map((m, i) => `
                    <tr class="border-b">
                      <td class="p-2">${i+1}</td>
                      <td class="p-2"><img src='https://api.qrserver.com/v1/create-qr-code/?size=60x60&data=https://coffeeshop.com/meja/${m.no}' alt='QR Meja ${m.no}' class='w-12 h-12 rounded border border-yellow-400'></td>
                      <td class="p-2">Meja ${m.no}</td>
                      <td class="p-2">${m.lokasi || '-'}</td>
                      <td class="p-2">${m.kapasitas || '-'}</td>
                      <td class="p-2 flex gap-2">
                        <button class="bg-blue-500 text-white px-2 py-1 rounded hover:bg-blue-600" onclick="editQrMeja(${i})">Edit</button>
                        <button class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600" onclick="deleteQrMeja(${i})">Hapus</button>
                      </td>
                    </tr>
                  `).join('')}
                </tbody>
              </table>
            </div>
          `;
        } else {
          container.innerHTML = `
            <div class="grid grid-cols-2 md:grid-cols-5 gap-6">
              ${qrMejaList.map((m, i) => `
                <div class="flex flex-col items-center bg-yellow-50 rounded-lg shadow p-3">
                  <img src='https://api.qrserver.com/v1/create-qr-code/?size=120x120&data=https://coffeeshop.com/meja/${m.no}' alt='QR Meja ${m.no}' class='w-24 h-24 mb-1 rounded border border-yellow-400'>
                  <span class="text-xs text-gray-700 font-semibold mb-1">Meja ${m.no}</span>
                  <span class="text-xs text-gray-500 mb-1">${m.lokasi || '-'}</span>
                  <span class="text-xs text-gray-500 mb-2">Kapasitas: ${m.kapasitas || '-'}</span>
                  <div class="flex gap-2">
                    <button class="bg-blue-500 text-white px-2 py-1 rounded hover:bg-blue-600" onclick="editQrMeja(${i})">Edit</button>
                    <button class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600" onclick="deleteQrMeja(${i})">Hapus</button>
                  </div>
                </div>
              `).join('')}
            </div>
          `;
        }
        // Highlight tombol aktif
        document.getElementById('qrGridViewBtn').classList.toggle('bg-yellow-100', qrMejaViewMode==='grid');
        document.getElementById('qrListViewBtn').classList.toggle('bg-yellow-100', qrMejaViewMode==='list');
      }
      function addOrEditQrMeja(e) {
        e.preventDefault();
        const input = document.getElementById('qrMejaInput');
        const lokasiInput = document.getElementById('qrMejaLokasiInput');
        const kapasitasInput = document.getElementById('qrMejaKapasitasInput');
        const submitBtn = document.getElementById('qrMejaSubmitBtn');
        const no = parseInt(input.value, 10);
        const lokasi = lokasiInput.value.trim();
        const kapasitas = parseInt(kapasitasInput.value, 10);
        if (!no || no < 1) { alert('Nomor meja harus valid!'); return; }
        if (!kapasitas || kapasitas < 1) { alert('Kapasitas harus valid!'); return; }
        if (qrMejaEditIdx !== null) {
          // Cek duplikat nomor meja jika diedit
          if (qrMejaList.some((m, idx) => m.no === no && idx !== qrMejaEditIdx)) { alert('Nomor meja sudah ada!'); return; }
          qrMejaList[qrMejaEditIdx] = { no, lokasi, kapasitas };
          qrMejaEditIdx = null;
          document.getElementById('qrMejaCancelBtn').classList.add('hidden');
          submitBtn.textContent = 'Tambah';
        } else {
          if (qrMejaList.some(m => m.no === no)) { alert('Nomor meja sudah ada!'); return; }
          qrMejaList.push({ no, lokasi, kapasitas });
        }
        input.value = '';
        lokasiInput.value = '';
        kapasitasInput.value = '';
        submitBtn.textContent = 'Tambah';
        renderQrMejaTable();
      }
      function editQrMeja(idx) {
        document.getElementById('qrMejaInput').value = qrMejaList[idx].no;
        document.getElementById('qrMejaLokasiInput').value = qrMejaList[idx].lokasi;
        document.getElementById('qrMejaKapasitasInput').value = qrMejaList[idx].kapasitas;
        qrMejaEditIdx = idx;
        document.getElementById('qrMejaCancelBtn').classList.remove('hidden');
        document.getElementById('qrMejaSubmitBtn').textContent = 'Simpan';
      }
      function deleteQrMeja(idx) {
        if (confirm('Hapus QR Meja ini?')) {
          qrMejaList.splice(idx, 1);
          renderQrMejaTable();
        }
      }
      document.getElementById('qrMejaForm').onsubmit = addOrEditQrMeja;
      document.getElementById('qrMejaCancelBtn').onclick = function() {
        qrMejaEditIdx = null;
        document.getElementById('qrMejaInput').value = '';
        document.getElementById('qrMejaLokasiInput').value = '';
        document.getElementById('qrMejaKapasitasInput').value = '';
        document.getElementById('qrMejaSubmitBtn').textContent = 'Tambah';
        this.classList.add('hidden');
      };
      document.getElementById('qrGridViewBtn').onclick = function() {
        qrMejaViewMode = 'grid';
        renderQrMejaTable();
      };
      document.getElementById('qrListViewBtn').onclick = function() {
        qrMejaViewMode = 'list';
        renderQrMejaTable();
      };
      renderQrMejaTable();
    </script>
    <div class="bg-white rounded-lg shadow p-6 mb-8">
      <!-- Form Edit Menu (hidden by default) -->
      <h2 id="editMenuTitle" class="text-xl font-semibold mb-4 hidden">Edit Menu</h2>
      <form id="editMenuForm" class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start bg-yellow-50 p-4 rounded-lg border border-yellow-200 mt-4 hidden">
        <!-- Kolom Gambar -->
        <div class="flex flex-col items-center w-full">
          <label for="editMenuImg" class="block font-semibold mb-1 text-yellow-900 w-full">Gambar Produk</label>
          <label for="editMenuImg" class="relative w-full h-40 flex items-center justify-center border-2 border-dashed border-yellow-400 rounded-lg cursor-pointer bg-yellow-50 hover:bg-yellow-100 transition mb-2">
            <img id="editImgPreview" src="" alt="Preview" class="absolute inset-0 w-full h-full object-cover rounded-lg hidden" />
            <span id="editImgPlaceholder" class="text-yellow-400 text-center flex flex-col items-center justify-center hidden">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a4 4 0 004 4h10a4 4 0 004-4V7a4 4 0 00-4-4H7a4 4 0 00-4 4z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11l4 4 4-4m-4 4V3" /></svg>
              <span class="text-sm">Pilih Gambar</span>
            </span>
            <input type="file" id="editMenuImg" accept="image/*" class="absolute inset-0 opacity-0 w-full h-full cursor-pointer" />
          </label>
        </div>
        <!-- Kolom Form Detail -->
        <div class="flex flex-col gap-4 w-full">
          <div>
            <label for="editMenuName" class="block font-semibold mb-1 text-yellow-900">Nama Produk</label>
            <input type="text" id="editMenuName" placeholder="Nama Menu" class="border border-yellow-600 rounded p-2 w-full" />
          </div>
          <div>
            <label for="editMenuCategory" class="block font-semibold mb-1 text-yellow-900">Kategori</label>
            <input type="text" id="editMenuCategory" placeholder="Kategori (Main Course, Dessert, dll)" class="border border-yellow-600 rounded p-2 w-full" />
          </div>
          <div>
            <label for="editMenuPrice" class="block font-semibold mb-1 text-yellow-900">Harga</label>
            <input type="number" id="editMenuPrice" placeholder="Harga" class="border border-yellow-600 rounded p-2 w-full" />
          </div>
          <div class="flex justify-end">
            <button id="editCancelBtn" type="button" class="bg-gray-400 text-white px-6 py-2 rounded shadow hover:bg-gray-500">Batal</button>
            <button id="editSaveBtn" type="button" class="bg-yellow-600 text-white px-6 py-2 rounded shadow hover:bg-yellow-700">Simpan</button>
          </div>
        </div>
      </form>
      <h2 class="text-xl font-semibold mb-4">Tambah Menu</h2>
      <form id="menuForm" class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
        <!-- Kolom Gambar -->
        <div class="flex flex-col items-center w-full">
          <label for="menuImg" class="block font-semibold mb-1 text-yellow-900 w-full">Gambar Produk</label>
          <label for="menuImg" class="relative w-full h-40 flex items-center justify-center border-2 border-dashed border-yellow-400 rounded-lg cursor-pointer bg-yellow-50 hover:bg-yellow-100 transition mb-2">
            <img id="imgPreview" src="" alt="Preview" class="absolute inset-0 w-full h-full object-cover rounded-lg hidden" />
            <span id="imgPlaceholder" class="text-yellow-400 text-center flex flex-col items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a4 4 0 004 4h10a4 4 0 004-4V7a4 4 0 00-4-4H7a4 4 0 00-4 4z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11l4 4 4-4m-4 4V3" /></svg>
              <span class="text-sm">Pilih Gambar</span>
            </span>
            <input type="file" id="menuImg" accept="image/*" class="absolute inset-0 opacity-0 w-full h-full cursor-pointer" />
          </label>
        </div>
        <!-- Kolom Form Detail -->
        <div class="flex flex-col gap-4 w-full">
          <div>
            <label for="menuName" class="block font-semibold mb-1 text-yellow-900">Nama Produk</label>
            <input type="text" id="menuName" placeholder="Nama Menu" class="border border-yellow-600 rounded p-2 w-full" />
          </div>
          <div>
            <label for="menuDesc" class="block font-semibold mb-1 text-yellow-900">Deskripsi</label>
            <textarea id="menuDesc" placeholder="Deskripsi menu" class="border border-yellow-600 rounded p-2 w-full" rows="2"></textarea>
          </div>
          <div>
            <label for="menuCustom" class="block font-semibold mb-1 text-yellow-900">Customisasi</label>
            <input type="text" id="menuCustom" placeholder="Contoh: Level pedas, topping, dll" class="border border-yellow-600 rounded p-2 w-full" />
          </div>
          <div>
            <label for="menuCategory" class="block font-semibold mb-1 text-yellow-900">Kategori</label>
            <input type="text" id="menuCategory" placeholder="Kategori (Main Course, Dessert, dll)" class="border border-yellow-600 rounded p-2 w-full" />
          </div>
          <div>
            <label for="menuPrice" class="block font-semibold mb-1 text-yellow-900">Harga</label>
            <input type="number" id="menuPrice" placeholder="Harga" class="border border-yellow-600 rounded p-2 w-full" />
          </div>
          <div class="flex justify-end">
            <button id="submitBtn" type="button" class="bg-yellow-600 text-white px-6 py-2 rounded shadow hover:bg-yellow-700">Tambah</button>
          </div>
        </div>
      </form>
    </div>
    <div class="bg-white rounded-lg shadow p-6 mb-8">
      <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-semibold">Daftar Menu</h2>
        <div class="flex gap-2">
          <button id="gridViewBtn" class="px-3 py-1 rounded border border-yellow-600 text-yellow-700 bg-white hover:bg-yellow-100 focus:bg-yellow-200" title="Grid View">
            <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
          </button>
          <button id="listViewBtn" class="px-3 py-1 rounded border border-yellow-600 text-yellow-700 bg-yellow-100 hover:bg-yellow-200 focus:bg-yellow-200" title="List View">
            <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="4" y="5" width="16" height="3"/><rect x="4" y="10.5" width="16" height="3"/><rect x="4" y="16" width="16" height="3"/></svg>
          </button>
        </div>
      </div>
      <div id="menuListContainer" class="overflow-x-auto"></div>
    </div>

    <!-- Manajemen Order -->
    <div class="bg-white rounded-lg shadow p-6">
      <h2 class="text-xl font-semibold mb-4">Manajemen Order</h2>
      <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
          <thead>
            <tr class="bg-yellow-100 text-yellow-800">
              <th class="p-2 text-left">No</th>
              <th class="p-2 text-left">Nama</th>
              <th class="p-2 text-left">Produk</th>
              <th class="p-2 text-left">Qty</th>
              <th class="p-2 text-left">Total</th>
              <th class="p-2 text-left">Note</th>
              <th class="p-2 text-left">Custom</th>
              <th class="p-2 text-left">Status</th>
            </tr>
          </thead>
          <tbody id="orderTableBody">
            <!-- Order rows will be injected here -->
          </tbody>
        </table>
      </div>
    </div>

  <script>
    // Data order dummy
    let orders = [
      { name: 'Budi', produk: 'Americano, Chicken Steak', qty: 2, total: 67000, note: 'Tanpa gula, tanpa saus', custom: 'Tidak Pedas, Pedas', status: 'Dibatalkan' },
      { name: 'Sari', produk: 'Chocolate Cake', qty: 1, total: 28000, note: 'Extra coklat', custom: 'Tidak Pedas', status: 'Diproses' },
      { name: 'Andi', produk: 'Chicken Steak', qty: 3, total: 135000, note: '', custom: 'Pedas', status: 'Selesai' }
    ];

    function renderOrderTable() {
      const tbody = document.getElementById('orderTableBody');
      tbody.innerHTML = orders.map((o, i) => `
        <tr class="border-b">
          <td class="p-2">${i+1}</td>
          <td class="p-2">${o.name}</td>
          <td class="p-2">${o.produk}</td>
          <td class="p-2">${o.qty || 1}</td>
          <td class="p-2">Rp ${o.total.toLocaleString('id-ID')}</td>
          <td class="p-2">${o.note || '-'}</td>
          <td class="p-2">${o.custom || '-'}</td>
          <td class="p-2">
            <span class="px-2 py-1 rounded-full text-xs font-bold ${o.status==='Selesai' ? 'bg-green-200 text-green-800' : o.status==='Diproses' ? 'bg-yellow-200 text-yellow-800' : 'bg-red-600 text-white '}">${o.status}</span>
          </td>
        </tr>
      `).join('');
    }

    function changeOrderStatus(idx) {
      const statusList = ['Menunggu', 'Diproses', 'Selesai'];
      const o = orders[idx];
      let next = statusList.indexOf(o.status) + 1;
      if(next >= statusList.length) next = 0;
      o.status = statusList[next];
      renderOrderTable();
    }


    // Data menu dummy
    let menus = [
      { name: 'Chicken Steak', desc: 'Steak ayam dengan saus lada hitam.', custom: 'Spicy, no vegetables', category: 'Main Course', price: 45000, img: 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=60&q=80' },
      { name: 'Chocolate Cake', desc: 'Kue coklat lembut dan moist.', custom: 'Extra Chocolate', category: 'Dessert', price: 28000, img: 'https://images.unsplash.com/photo-1505250469679-203ad9ced0cb?auto=format&fit=crop&w=60&q=80' },
      { name: 'Americano', desc: 'Kopi hitam klasik tanpa gula.', custom: 'Extra ice, extra sugar', category: 'Coffee', price: 22000, img: 'https://images.unsplash.com/photo-1511920170033-f8396924c348?auto=format&fit=crop&w=60&q=80' }
    ];
    let editIndex = null;

    // Mode tampilan: 'list' atau 'grid'
    let menuViewMode = 'list';

    function renderTable() {
      const container = document.getElementById('menuListContainer');
      if(menuViewMode === 'list') {
        container.innerHTML = `
          <table class="min-w-full text-sm">
            <thead>
              <tr class="bg-yellow-100 text-yellow-800">
                <th class="p-2 text-left">Gambar</th>
                <th class="p-2 text-left">Nama Menu</th>
                <th class="p-2 text-left">Deskripsi</th>
                <th class="p-2 text-left">Customisasi</th>
                <th class="p-2 text-left">Kategori</th>
                <th class="p-2 text-left">Harga</th>
                <th class="p-2 text-left">Aksi</th>
              </tr>
            </thead>
            <tbody>
              ${menus.map((m, i) => `
                <tr class="border-b">
                  <td class="p-2"><img src="${m.img}" alt="${m.name}" class="w-12 h-12 object-cover rounded" /></td>
                  <td class="p-2">${m.name}</td>
                  <td class="p-2">${m.desc || '-'}</td>
                  <td class="p-2">${m.custom || '-'}</td>
                  <td class="p-2">${m.category}</td>
                  <td class="p-2">Rp ${m.price.toLocaleString('id-ID')}</td>
                  <td class="p-2 flex gap-2">
                    <button class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600" onclick="editMenu(${i})">Edit</button>
                    <button class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600" onclick="deleteMenu(${i})">Hapus</button>
                  </td>
                </tr>
              `).join('')}
            </tbody>
          </table>
        `;
      } else {
        container.innerHTML = `
          <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            ${menus.map((m, i) => `
              <div class="bg-yellow-50 rounded-lg shadow p-4 flex flex-col items-center">
                <img src="${m.img}" alt="${m.name}" class="w-24 h-24 object-cover rounded mb-2" />
                <div class="font-bold text-lg mb-1 text-yellow-900 text-center">${m.name}</div>
                <div class="text-gray-700 text-sm mb-1 text-center">${m.desc || '-'}</div>
                <div class="text-xs text-gray-500 mb-1 text-center">${m.custom || '-'}</div>
                <div class="text-xs text-gray-500 mb-1 text-center">${m.category}</div>
                <div class="font-bold text-yellow-700 mb-2">Rp ${m.price.toLocaleString('id-ID')}</div>
                <div class="flex gap-2">
                  <button class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600" onclick="editMenu(${i})">Edit</button>
                  <button class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600" onclick="deleteMenu(${i})">Hapus</button>
                </div>
              </div>
            `).join('')}
          </div>
        `;
      }
      // Highlight tombol aktif
      document.getElementById('gridViewBtn').classList.toggle('bg-yellow-100', menuViewMode==='grid');
      document.getElementById('listViewBtn').classList.toggle('bg-yellow-100', menuViewMode==='list');
    }

    function resetForm() {
      document.getElementById('menuName').value = '';
      document.getElementById('menuCategory').value = '';
      document.getElementById('menuPrice').value = '';
      document.getElementById('menuImg').value = '';
      document.getElementById('imgPreview').src = '';
      document.getElementById('imgPreview').classList.add('hidden');
      document.getElementById('imgPlaceholder').classList.remove('hidden');
      document.getElementById('submitBtn').textContent = 'Tambah';
      editIndex = null;
      // Sembunyikan form edit jika ada
      document.getElementById('editMenuForm').classList.add('hidden');
      // Tampilkan form tambah
      document.getElementById('menuForm').classList.remove('hidden');
      // Judul
      document.getElementById('editMenuTitle').classList.add('hidden');
      document.querySelector('h2.text-xl.font-semibold.mb-4:not([id])').classList.remove('hidden');
    }

    function editMenu(idx) {
      const m = menus[idx];
      // Sembunyikan form tambah, tampilkan form edit
      document.getElementById('menuForm').classList.add('hidden');
      document.getElementById('editMenuForm').classList.remove('hidden');
      // Judul
      document.getElementById('editMenuTitle').classList.remove('hidden');
      document.querySelector('h2.text-xl.font-semibold.mb-4:not([id])').classList.add('hidden');
      // Isi data ke form edit
      document.getElementById('editMenuName').value = m.name;
      document.getElementById('editMenuCategory').value = m.category;
      document.getElementById('editMenuPrice').value = m.price;
      document.getElementById('editMenuImg').value = '';
      document.getElementById('editImgPreview').src = m.img;
      document.getElementById('editImgPreview').classList.remove('hidden');
      document.getElementById('editImgPlaceholder').classList.add('hidden');
      editIndex = idx;
    }
    // Event handler untuk tombol Simpan pada form edit
    document.getElementById('editSaveBtn').onclick = function() {
      const name = document.getElementById('editMenuName').value.trim();
      const category = document.getElementById('editMenuCategory').value.trim();
      const price = parseInt(document.getElementById('editMenuPrice').value, 10);
      const imgInput = document.getElementById('editMenuImg');
      const imgPreview = document.getElementById('editImgPreview');
      let imgData = imgPreview.src && imgPreview.src !== window.location.href ? imgPreview.src : '';
      if(imgInput.files && imgInput.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
          imgData = e.target.result;
          saveEdit();
        };
        reader.readAsDataURL(imgInput.files[0]);
        return;
      }
      saveEdit();
      function saveEdit() {
        if(!name || !category || !price || !imgData) {
          alert('Semua field harus diisi!');
          return;
        }
        if(editIndex !== null) {
          menus[editIndex] = { name, category, price, img: imgData };
        }
        renderTable();
        resetForm();
      }
    };

    // Event handler untuk tombol Batal pada form edit
    document.getElementById('editCancelBtn').onclick = function() {
      resetForm();
    };

    // Preview gambar pada form edit
    document.getElementById('editMenuImg').addEventListener('change', function(e) {
      const file = e.target.files[0];
      const imgPreview = document.getElementById('editImgPreview');
      const imgPlaceholder = document.getElementById('editImgPlaceholder');
      if(file) {
        const reader = new FileReader();
        reader.onload = function(ev) {
          imgPreview.src = ev.target.result;
          imgPreview.classList.remove('hidden');
          imgPlaceholder.classList.add('hidden');
        };
        reader.readAsDataURL(file);
      } else {
        imgPreview.src = '';
        imgPreview.classList.add('hidden');
        imgPlaceholder.classList.remove('hidden');
      }
    });

    function deleteMenu(idx) {
      if(confirm('Yakin ingin menghapus menu ini?')) {
        menus.splice(idx, 1);
        renderTable();
        resetForm();
      }
    }

    document.getElementById('submitBtn').onclick = function() {
      const name = document.getElementById('menuName').value.trim();
      const desc = document.getElementById('menuDesc').value.trim();
      const custom = document.getElementById('menuCustom').value.trim();
      const category = document.getElementById('menuCategory').value.trim();
      const price = parseInt(document.getElementById('menuPrice').value, 10);
      const imgInput = document.getElementById('menuImg');
      const imgPreview = document.getElementById('imgPreview');
      let imgData = imgPreview.src && imgPreview.src !== window.location.href ? imgPreview.src : '';
      if(imgInput.files && imgInput.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
          imgData = e.target.result;
          saveMenu();
        };
        reader.readAsDataURL(imgInput.files[0]);
        return;
      }
      saveMenu();
      function saveMenu() {
        if(!name || !desc || !custom || !category || !price || !imgData) {
          alert('Semua field harus diisi!');
          return;
        }
        if(editIndex !== null) {
          menus[editIndex] = { name, desc, custom, category, price, img: imgData };
        } else {
          menus.push({ name, desc, custom, category, price, img: imgData });
        }
        renderTable();
        resetForm();
      }
    };

    document.getElementById('menuImg').addEventListener('change', function(e) {
      const file = e.target.files[0];
      const imgPreview = document.getElementById('imgPreview');
      const imgPlaceholder = document.getElementById('imgPlaceholder');
      if(file) {
        const reader = new FileReader();
        reader.onload = function(ev) {
          imgPreview.src = ev.target.result;
          imgPreview.classList.remove('hidden');
          imgPlaceholder.classList.add('hidden');
        };
        reader.readAsDataURL(file);
      } else {
        imgPreview.src = '';
        imgPreview.classList.add('hidden');
        imgPlaceholder.classList.remove('hidden');
      }
    });

    // Inisialisasi
    // Event tombol switch tampilan
    document.getElementById('gridViewBtn').onclick = function() {
      menuViewMode = 'grid';
      renderTable();
    };
    document.getElementById('listViewBtn').onclick = function() {
      menuViewMode = 'list';
      renderTable();
    };

    renderTable();
    renderOrderTable();
  </script>
        </table>
      </div>
    </div>
  </main>

  <!-- Footer dengan Jam Operasional & Lokasi -->
  <footer class="bg-amber-900 border-t mt-12 p-0 text-white">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 py-8 px-8">
      <!-- Kiri: Logo, Alamat, Email, Telepon, Sosmed -->
      <div class="flex flex-col gap-3 items-start">
        <div class="flex items-center gap-2 mb-2">
          <img src="https://img.icons8.com/ios-filled/50/ffffff/coffee.png" alt="Logo" class="w-8 h-8">
          <span class="text-2xl font-bold">Coffee Shop</span>
        </div>
        <div class="flex items-start gap-2">
          <svg class="w-5 h-5 text-yellow-400 mt-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/><circle cx="12" cy="10" r="3"/></svg>
          <span class="text-gray-300">Jl. Kopi No. 123, Jakarta</span>
        </div>
        <div class="flex items-center gap-2">
          <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 12v1a4 4 0 01-8 0v-1m8 0a4 4 0 00-8 0m8 0V8a4 4 0 00-8 0v4m8 0H8"/></svg>
          <a href="mailto:info@coffeeshop.com" class="text-gray-300 hover:text-white">info@coffeeshop.com</a>
        </div>
        <div class="flex items-center gap-2">
          <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H5a2 2 0 01-2-2V5zm0 8a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H5a2 2 0 01-2-2v-2zm8-8a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zm0 8a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
          <a href="tel:+6281234567890" class="text-gray-300 hover:text-white">+62 812-3456-7890</a>
        </div>
        <div class="flex gap-3 mt-2">
          <a href="mailto:info@coffeeshop.com" title="Email" class="hover:text-yellow-400"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M2.01 6.81A2 2 0 014 5h16a2 2 0 011.99 1.81l-9.99 6.24-9.99-6.24z"/><path d="M22 8.24v8.01A2 2 0 0120 18H4a2 2 0 01-2-1.75V8.24l9.99 6.24L22 8.24z"/></svg></a>
          <a href="https://wa.me/6281234567890" target="_blank" title="WhatsApp" class="hover:text-green-400"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.52 3.48A12 12 0 003.48 20.52l-1.32 4.84a1 1 0 001.22 1.22l4.84-1.32A12 12 0 1020.52 3.48zm-8.52 17a10 10 0 1110-10 10 10 0 01-10 10zm4.29-7.71l-1.06-1.06a1 1 0 00-1.41 0l-.71.71a6.93 6.93 0 01-3.29-3.29l.71-.71a1 1 0 000-1.41l-1.06-1.06a1 1 0 00-1.41 0A4.93 4.93 0 007 12a8 8 0 008 8 4.93 4.93 0 001.41-1.41 1 1 0 000-1.41z"/></svg></a>
          <a href="https://instagram.com/yourcoffeeshop" target="_blank" title="Instagram" class="hover:text-pink-400"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M7.75 2h8.5A5.75 5.75 0 0122 7.75v8.5A5.75 5.75 0 0116.25 22h-8.5A5.75 5.75 0 012 16.25v-8.5A5.75 5.75 0 017.75 2zm0 1.5A4.25 4.25 0 003.5 7.75v8.5A4.25 4.25 0 007.75 20.5h8.5a4.25 4.25 0 004.25-4.25v-8.5A4.25 4.25 0 0016.25 3.5zm4.25 2.75a5 5 0 11-5 5 5 5 0 015-5zm0 1.5a3.5 3.5 0 103.5 3.5 3.5 3.5 0 00-3.5-3.5zm5.25.75a1 1 0 11-1 1 1 1 0 011-1z"/></svg></a>
          <a href="https://tiktok.com/@yourcoffeeshop" target="_blank" title="TikTok" class="hover:text-gray-200"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.75 2v14.25a2.25 2.25 0 11-2.25-2.25h.75V12h-.75a4.5 4.5 0 104.5 4.5V7.5h2.25A4.5 4.5 0 0021 3V2z"/></svg></a>
          <a href="https://facebook.com/yourcoffeeshop" target="_blank" title="Facebook" class="hover:text-blue-400"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12a10 10 0 10-11.5 9.95v-7.05h-2.1v-2.9h2.1V9.5c0-2.07 1.23-3.22 3.12-3.22.9 0 1.84.16 1.84.16v2.02h-1.04c-1.03 0-1.35.64-1.35 1.3v1.56h2.3l-.37 2.9h-1.93v7.05A10 10 0 0022 12z"/></svg></a>
          <a href="https://x.com/yourcoffeeshop" target="_blank" title="X" class="hover:text-white"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.53 2H6.47A4.47 4.47 0 002 6.47v11.06A4.47 4.47 0 006.47 22h11.06A4.47 4.47 0 0022 17.53V6.47A4.47 4.47 0 0017.53 2zM8.94 17.06H7.47l3.06-4.12-2.94-3.94h1.47l2.12 2.88 2.06-2.88h1.47l-2.94 3.94 3.06 4.12h-1.47l-2.12-2.88-2.12 2.88z"/></svg></a>
        </div>
      </div>
      <!-- Tengah: Jam Operasional -->
      <div class="flex flex-col items-center justify-stRT">
        <h2 class="text-xl font-bold mb-2">Jam Operasional</h2>
        <ul class="text-gray-300 mb-4">
          <li>Senin - Jumat: 08.00 - 22.00</li>
          <li>Sabtu - Minggu: 09.00 - 23.00</li>
        </ul>
      </div>
      <!-- Kanan: Maps -->
      <div class="flex flex-col items-end justify-center">
        <iframe class="rounded-lg w-full h-40 md:h-56" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.262019857934!2d106.8166663153706!3d-6.211544995498998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e7e2b1b1b1%3A0x2e0b0b0b0b0b0b0b!2sJakarta!5e0!3m2!1sen!2sid!4v1620000000000!5m2!1sen!2sid" allowfullscreen="" loading="lazy"></iframe>
      </div>
    </div>
    <div class="text-center border-t bg-amber-950 py-4">
      <div class="space-x-2">
        <a href="faq.html" class="hover:text-white">FAQ</a>
        <span>|</span>
        <a href="review.html" class="hover:text-white">Ulasan</a>
        <span>|</span>
        <a href="history.html" class="hover:text-white">Riwayat Pesanan</a>
      </div>
      <div class="mb-2">&copy; 2025 Coffee Shop. All rights reserved.</div>      
    </div>
  </footer>
</body>
</html>