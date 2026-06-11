<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Bunu ekledik

class UserController extends Controller
{
    public function index()
    {
        // Auth::user() kontrolü ile güvenliği sağlıyoruz
        if (!Auth::user() || !Auth::user()->is_admin) {
            abort(403, 'Bu sayfaya erişim yetkiniz yok.');
        }

        // Filtreyi kaldırdık, artık admin dahil herkes geliyor
        $users = User::orderBy('name', 'asc')->get(); 
        
        return view('users.index', compact('users'));
    }

    public function toggleStatus(User $user)
    {
        // Kendi yetkimizi yanlışlıkla kaldırmayı engelleyelim
        // Auth::id() kullanımı Intelephense uyarısını ortadan kaldırır
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Kendi yetkinizi kaldıramazsınız.');
        }

        // Kullanıcının durumunu tersine çeviriyoruz
        $user->is_active = !$user->is_active;
        $user->save();

        $status = $user->is_active ? 'onaylandı' : 'yetkisi kaldırıldı';
        return back()->with('success', "Kullanıcı başarıyla {$status}.");
    }
}