<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Location;
class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('reports.index', ['reports'=> Report::paginate(5)]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $locations = DB::table('locations')->get();
        return view('reports.create', compact('locations'));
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
            'reporter_name' => 'required',
            'issue_description' => 'required|max:255',
            'location_id' =>'required|max:255',
        ]);
        $reporter_name = $request->input('reporter_name');
        $issue_description = $request->input('issue_description');
        $location_id = $request->input('location_id');
        $validatedData = $request->validate([
            'reporter_name' => 'required',

            'issue_description' => 'required|max:255',
            'location_id'=> 'required',
        ]);
        DB::table('reports')->insert([
            'reporter_name' => $reporter_name,
       
            'issue_description' => $issue_description,
            'location_id'=>$location_id,
           
        ]);
        return redirect()->route('reports.index')->with('success', 'Reports created successfully.');
    }
    
    

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Report  $report
     * @return \Illuminate\Http\Response
     */
    public function show(Report $report)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Report  $report
     * @return \Illuminate\Http\Response
     */
    public function edit(Report $report)
    {
           
        $locations = Location::all();
        return view('reports.edit',[
            'locations' =>$locations,
            'report' => $report
        ]);
     }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Report  $report
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Report $report)
{
    //chưa sửa thành công, dùng update()
    $request->validate([
        'reporter_name' => 'required',
        'issue_description' => 'required|max:255',
        'location_id' =>'required|max:255',
    ]);
    $reporter_name = $request->input('reporter_name');
    $issue_description = $request->input('issue_description');
    $location_id = $request->input('location_id');
   
    DB::table('reports')->where('id', $report->id)->update([
        'reporter_name' => $reporter_name,
        'issue_description' => $issue_description,
        'location_id'=>$location_id,
    ]);
     return redirect()->route('reports.index')->with('success', 'Report updated successfully.');

}
    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Report  $report
     * @return \Illuminate\Http\Response
     */
    public function destroy(Report $report)
    {
         $report->delete();
        return redirect()->route('reports.index')->with('success', 'Student data deleted successfully.');
    }
}
