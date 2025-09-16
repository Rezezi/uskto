<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    // Menampilkan halaman utama untuk user
    public function index()
    {
        $book = Book::all(); // Mengambil semua buku
        return view('user.home', compact('book'));
    }

    // Menambahkan buku ke keranjang
    public function addToCart(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        // Logika untuk menambahkan buku ke keranjang (disimpan di sesi)
        $cart = session()->get('cart', []);
        $cart[$id] = [
            'name' => $book->name,
            'price' => $book->price,
            'quantity' => $request->quantity ?? 1,
        ];
        session()->put('cart', $cart);

        return redirect()->route('user.cart')->with('success', 'Buku berhasil ditambahkan ke keranjang!');
    }

    // Melihat isi keranjang
    public function viewCart()
    {
        $cart = session()->get('cart', []);
        return view('user.cart', compact('cart'));
    }

    // Checkout buku di keranjang
    public function checkout()
    {
        $cart = session()->get('cart', []);

        // Logika checkout (misalnya simpan ke database transaksi)
        session()->forget('cart');

        return redirect('/')->with('success', 'Pesanan berhasil diproses!');
    }

    // Menampilkan halaman profil user
    public function profile()
    {
        return view('user.profile');
    }

    // Mengupdate profil user
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . Auth::id(),
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validasi gambar upload
        ]);

        $user = User::findOrFail(Auth::id());

        // Update name dan email
        $user->name = $request->name;
        $user->email = $request->email;

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            // Simpan avatar baru
            $avatarPath = $request->file('avatar')->store('avatars', 'public');

            // Hapus avatar lama jika ada
            if ($user->avatar && Storage::exists('public/' . $user->avatar)) {
                Storage::delete('public/' . $user->avatar);
            }

            // Update path avatar
            $user->avatar = $avatarPath;
        }

        // Simpan perubahan
        $user->save();

        return redirect()->route('user.profile')->with('success', 'Profil berhasil diperbarui!');
    }
}
