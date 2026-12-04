<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;


class KaryawanController extends Controller
{
     public function __invoke(Request $request)
    {
        
    }
    
    public function index(Request $request)
    {
        $q = $request->input('q', '');
        $karyawans = Karyawan::when($q, function ($query, $q) {
            $query->where('nama_karyawan', 'like', "%{$q}%")
                ->orWhere('nickname', 'like', "%{$q}%")
                ->orWhere('username_git', 'like', "%{$q}%")
                ->orWhere('email', 'like', "%{$q}%");
        })
            ->orderBy('id', 'desc')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Karyawans/Index', compact('karyawans', 'q'));
    }

    public function create()
    {
        $sebagaiOptions = Karyawan::select('sebagai')->distinct()->whereNotNull('sebagai')->pluck('sebagai');
        return Inertia::render('Karyawans/Create', compact('sebagaiOptions'));
    }

    public function store(Request $request)
    {
       $data = $request->validate([
            'nama_karyawan' => 'required|string|max:255',
            'nickname' => 'nullable|string|max:255',
            'email' => 'required|string|email|max:255|unique:karyawans,email',
            'phone_no' => 'nullable|string|max:20',
            'username_git' => 'required|string|max:255|unique:karyawans,username_git',
            'username_vpn' => 'nullable|string|max:255',
            'tanggal_berakhir_kontrak' => 'nullable|date',
            'sebagai' => 'nullable|string',
        ]);

        Karyawan::create($data);

        return redirect()->route('karyawans')->with('success', 'Karyawan berhasil dibuat.');
    }

    public function show($id)
    {
        $karyawan = Karyawan::findOrFail($id);
        return Inertia::render('Karyawans/Show', compact('karyawan'));
    }

    public function edit(Karyawan $karyawan)
    {
        $sebagaiOptions = Karyawan::select('sebagai')->distinct()->whereNotNull('sebagai')->pluck('sebagai');
        return Inertia::render('Karyawans/Edit', compact('karyawan', 'sebagaiOptions'));
    }

    public function update(Request $request, Karyawan $karyawan)
    {
      $data = $request->validate([
            'nama_karyawan' => 'required|string|max:255',
            'nickname' => 'nullable|string|max:255',
            'email' => 'required|string|email|max:255|unique:karyawans,email,' . $karyawan->id,
            'phone_no' => 'nullable|string|max:20',
            'username_git' => 'required|string|max:255|unique:karyawans,username_git,' . $karyawan->id,
            'username_vpn' => 'nullable|string|max:255',
            'tanggal_berakhir_kontrak' => 'nullable|date',
            'sebagai' => 'nullable|string',
        ]);

        $karyawan->update($data);

        return redirect()->route('karyawans')->with('success', 'Karyawan berhasil diupdate.');
    }

    public function destroy(Karyawan $karyawan)
    {
        $karyawan->delete();
        return redirect()->route('karyawans')->with('success', 'Karyawan berhasil dihapus.');
    }
}
