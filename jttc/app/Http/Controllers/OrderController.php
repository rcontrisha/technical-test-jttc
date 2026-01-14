<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    // READ: Mengambil data untuk halaman admin
    public function index()
    {
        $orders = Order::orderBy('created_at', 'desc')->get();
        return view('admin.index', compact('orders'));
    }

    // CREATE: Menyimpan data dari API (WordPress)
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_pemesan' => 'required|string|max:255',
            'nomor_wa'     => 'required|string|max:20',
            'email'        => 'required|email|max:255',
            'nama_produk'  => 'required|string|max:255',
            'jumlah'       => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $order = Order::create([
            'nama_pemesan' => $request->nama_pemesan,
            'nomor_wa'     => $request->nomor_wa,
            'email'        => $request->email,
            'nama_produk'  => $request->nama_produk,
            'jumlah'       => $request->jumlah,
            'status'       => 'baru',
        ]);

        return response()->json(['success' => true, 'message' => 'Pesanan berhasil dibuat!', 'data' => $order], 201);
    }

    // UPDATE: Mengubah status atau data pesanan
    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:baru,diproses,selesai',
            'nama_pemesan' => 'sometimes|string|max:255',
            'jumlah' => 'sometimes|integer|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $order->update($request->all());

        return response()->json(['success' => true, 'message' => 'Pesanan berhasil diperbarui!', 'data' => $order]);
    }

    // DELETE: Menghapus pesanan
    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return response()->json(['success' => true, 'message' => 'Pesanan berhasil dihapus!']);
    }
}