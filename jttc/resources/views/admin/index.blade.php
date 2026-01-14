<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - CRUD Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-tasks me-2"></i>Kelola Pesanan Masuk</h2>
            <div id="status-msg"></div>
        </div>

        <div class="table-responsive bg-white p-4 rounded-4 shadow-sm border-0">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Pelanggan</th>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr id="row-{{ $order->id }}">
                        <td>
                            <strong>{{ $order->nama_pemesan }}</strong><br>
                            <small class="text-muted">{{ $order->nomor_wa }} | {{ $order->email }}</small>
                        </td>
                        <td>{{ $order->nama_produk }}</td>
                        <td><span class="badge bg-secondary">{{ $order->jumlah }}</span></td>
                        <td>
                            <select class="form-select form-select-sm status-select" data-id="{{ $order->id }}">
                                <option value="baru" {{ $order->status == 'baru' ? 'selected' : '' }}>Baru</option>
                                <option value="diproses" {{ $order->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                <option value="selesai" {{ $order->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                        </td>
                        <td>
                            <button class="btn btn-danger btn-sm btn-delete" data-id="{{ $order->id }}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // UPDATE: Handle Status Change via AJAX
        document.querySelectorAll('.status-select').forEach(select => {
            select.addEventListener('change', async function() {
                const id = this.dataset.id;
                const status = this.value;

                try {
                    const response = await fetch(`/api/orders/${id}`, {
                        method: 'PUT',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                        body: JSON.stringify({ status: status })
                    });
                    const res = await response.json();
                    if(res.success) alert(res.message);
                } catch (error) { alert('Gagal memperbarui status'); }
            });
        });

        // DELETE: Handle Delete via AJAX
        document.querySelectorAll('.btn-delete').forEach(btn => {
            btn.addEventListener('click', async function() {
                if(!confirm('Yakin ingin menghapus pesanan ini?')) return;
                
                const id = this.dataset.id;
                try {
                    const response = await fetch(`/api/orders/${id}`, {
                        method: 'DELETE',
                        headers: { 'Accept': 'application/json' }
                    });
                    const res = await response.json();
                    if(res.success) {
                        document.getElementById(`row-${id}`).remove();
                        alert(res.message);
                    }
                } catch (error) { alert('Gagal menghapus data'); }
            });
        });
    </script>
</body>
</html>