<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use App\Models\Merk;
use Illuminate\Http\Request;

class MotorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Eager load merk relationship
        $motors = Motor::with('merk')->get();
        return view('motor.index', compact('motors'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $merks = Merk::all();
        return view('motor.create', compact('merks'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $aturan = [
            'nama_motor' => 'required',
            'merk_id' => 'required',
            'qty' => 'required|numeric',
            'harga' => 'required|numeric',
            'warna' => 'required',
        ];

        $pesan = [
            'required' => 'Data ini Wajib Diisi !',
            'numeric' => 'Mohon isi dengan angka',
        ];

        $this->validate($request, $aturan, $pesan);

        $data = $request->all();
        $data['stok'] = $request->qty;

        Motor::create($data);

        return redirect()->route('motor.index')->with('success', 'Data motor berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $motor = Motor::with('merk')->findOrFail($id);
        return view('motor.show', compact('motor'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $motor = Motor::findOrFail($id);
        $merks = Merk::all();
        return view('motor.edit', compact('motor', 'merks'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_motor' => 'required|string|max:255',
            'merk_id' => 'required|exists:merks,id',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'warna' => 'required|string|max:255',
        ]);

        $motor = Motor::findOrFail($id);
        $motor->update($request->all());

        return redirect()->route('motor.index')->with('success', 'Data motor berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $motor = Motor::findOrFail($id);
        $motor->delete();

        return redirect()->route('motor.index')->with('success', 'Data motor berhasil dihapus.');
    }
}
