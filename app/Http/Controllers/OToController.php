<?php

namespace App\Http\Controllers;

use App\Models\OTo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class OToController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('oto.index', ['oto' => OTo::paginate(5)]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $loaioto = DB::table('loaioto')->get();
        return view('oto.create', compact('loaioto'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
        'TenOto' => 'required',
        'MoTa' => 'required',
        'HangSanXuat' => 'required',
        'MaLoaiOTo' => 'required|exists:loaioto,MaLoaiOTo',
    ]);
    $TenOto = $request->input('TenOto');
    $MoTa = $request->input('MoTa');
    $HangSanXuat = $request->input('HangSanXuat');
    $MoTa = $request->input('MoTa');
    $MaLoaiOTo = $request->input('MaLoaiOTo');
    $validatedData = $request->validate([
        'TenOto' => 'required',
        'MoTa' => 'required',
        'HangSanXuat' => 'required',
        'MoTa' => 'required',
        'MaLoaiOTo' => 'required|exists:loaioto,MaLoaiOTo',
    ]);
    DB::table('oto')->insert([
        'TenOto' => $TenOto,
        'MoTa' => $MoTa,
        'HangSanXuat' => $HangSanXuat,
        'MoTa' => $MoTa,
        'MaLoaiOTo' => $MaLoaiOTo,
        
    ]);
    return redirect()->route('oto.index')->with('success', 'Oto created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\OTo  $oTo
     * @return \Illuminate\Http\Response
     */
    public function show(OTo $oTo)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\OTo  $oTo
     * @return \Illuminate\Http\Response
     */
    public function edit(OTo $oTo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\OTo  $oTo
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, OTo $oTo)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\OTo  $oTo
     * @return \Illuminate\Http\Response
     */
    public function destroy(OTo $oTo)
    {
        //
    }
}
