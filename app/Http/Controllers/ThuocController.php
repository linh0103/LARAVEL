<?php

namespace App\Http\Controllers;

use App\Models\LoaiThuoc;
use App\Models\Thuoc;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class ThuocController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('thuoc.index', ['thuoc' => Thuoc::paginate(10)]);
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $loaithuoc = DB::table('loaithuoc')->get();
        return view('thuoc.create', compact('loaithuoc'));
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
        'TenThuoc' => 'required',
        'NgaySX' => 'required',
        'NhomDuongTinh' => 'required',
        'MoTa' => 'required',
        'MaLoaiThuoc' => 'required|exists:loaithuoc,MaLoaiThuoc',
    ]);
    $TenThuoc = $request->input('TenThuoc');
    $NgaySX = $request->input('NgaySX');
    $NhomDuongTinh = $request->input('NhomDuongTinh');
    $MoTa = $request->input('MoTa');
    $MaLoaiThuoc = $request->input('MaLoaiThuoc');
    $validatedData = $request->validate([
        'TenThuoc' => 'required',
        'NgaySX' => 'required',
        'NhomDuongTinh' => 'required',
        'MoTa' => 'required',
        'MaLoaiThuoc' => 'required|exists:loaithuoc,MaLoaiThuoc',
    ]);
    DB::table('thuoc')->insert([
        'TenThuoc' => $TenThuoc,
        'NgaySX' => $NgaySX,
        'NhomDuongTinh' => $NhomDuongTinh,
        'MoTa' => $MoTa,
        'MaLoaiThuoc' => $MaLoaiThuoc,
    ]);
    return redirect()->route('thuoc.index')->with('success', 'thuoc created successfully.');
}
    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Thuoc  $thuoc
     * @return \Illuminate\Http\Response
     */
    public function show(Thuoc $thuoc)
    {
         return view('thuoc.show', compact('thuoc'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Thuoc  $thuoc
     * @return \Illuminate\Http\Response
     */
    public function edit(Thuoc $thuoc)
    {
        $loaithuoc = LoaiThuoc::all();
        return view('thuoc.edit',[
            'loaithuoc' =>$loaithuoc,
            'thuoc' => $thuoc
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Thuoc  $thuoc
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Thuoc $thuoc)
    {
        $TenThuoc = $request->input('TenThuoc');
        $NgaySX = $request->input('NgaySX');
        $NhomDuongTinh = $request->input('NhomDuongTinh');
        $MoTa = $request->input('MoTa');
        $MaLoaiThuoc = $request->input('MaLoaiThuoc');
        $validatedData = $request->validate([
        'TenThuoc' => 'required',
        'NgaySX' => 'required',
        'NhomDuongTinh' => 'required',
        'MoTa' => 'required',
        'MaLoaiThuoc' => 'required|exists:loaithuoc,MaLoaiThuoc',
        ]);
        $thuoc->update([
              'TenThuoc' => $TenThuoc,
                'NgaySX' => $NgaySX,
                'NhomDuongTinh' => $NhomDuongTinh,
                'MoTa' => $MoTa,
                'MaLoaiThuoc' => $MaLoaiThuoc,
        ]);
        return redirect()->route('thuoc.index')->with('success','Thuoc Data has been updated successfully,' );
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Thuoc  $thuoc
     * @return \Illuminate\Http\Response
     */
    public function destroy(Thuoc $thuoc)
    {
        $thuoc->delete();
        return redirect()->route('thuoc.index')->with('success', 'thuoc data deleted successfully.');
    }
}
