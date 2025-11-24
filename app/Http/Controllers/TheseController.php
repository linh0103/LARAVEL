<?php

namespace App\Http\Controllers;

use App\Models\SinhVien;
use App\Models\These;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class TheseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('theses.index', ['these'=> These::paginate(10)]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $sinhvien = DB::table('sinhviens')->get();
        return view('theses.create', compact('sinhvien'));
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
            'title' => 'required|max:255',
            'student_id' => 'required',
            'program' => 'required|max:255',
            'supervisor' => 'required|max:100',
            'abstract' => 'required',
            'submission_date' => 'required|date',
            'defense_date' => 'required|date',
        ]);

        These::create($request->all());

        return redirect()->route('theses.index')->with('success', 'Đồ án đã được thêm thành công!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\These  $these
     * @return \Illuminate\Http\Response
     */
    // public function show(These $these)
    // {
    //     return view('theses.show', compact('these'));
    // }
    public function show($id)
    {
        $these = These::findOrFail($id);
        return view('theses.show', compact('these'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\These  $these
     * @return \Illuminate\Http\Response
     */
    // public function edit(These $these)
    // {
    //     $sinhviens = SinhVien::all();
    //     return view('theses.edit',[
    //         'sinhviens' =>$sinhviens,
    //         'these' => $these
    //     ]);
    // }
    public function edit($id)
{
    // Tìm đồ án theo ID hoặc ném ra lỗi 404 nếu không tìm thấy
    $these = These::findOrFail($id); 

    // Lấy tất cả sinh viên
    $sinhviens = SinhVien::all();
    
    // Truyền dữ liệu vào view
    return view('theses.edit',[
        'sinhviens' => $sinhviens,
        'these' => $these
    ]);
}
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\These  $these
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, These $these)
    {
        $request->validate([
            'title' => 'required|max:255',
            'student_id' => 'required',
            'program' => 'required|max:255',
            'supervisor' => 'required|max:100',
            'abstract' => 'required',
            'submission_date' => 'required|date',
            'defense_date' => 'required|date',
        ]);

        $these->update($request->all());

        return redirect()->route('theses.index')->with('success', 'Đồ án đã được cập nhật thành công!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\These  $these
     * @return \Illuminate\Http\Response
     */
    // public function destroy(These $these)
    // {
    //     $these->delete();
    //     return redirect()->route('theses.index')->with('success', 'Đồ án đã được xóa thành công!');
    // }
    // Xóa đồ án
    public function destroy($id)
    {
        $these = These::findOrFail($id); 

        $these->delete();
        return redirect()->route('theses.index')->with('success', 'Đồ án đã được xóa thành công!');
    }

}

