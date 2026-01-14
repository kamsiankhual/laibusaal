<?php

namespace App\Http\Controllers;


use App\Models\Region;
use App\Models\City;
use App\Models\Status;


use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CitiesController extends Controller
{
    public function index(Request $request)
    {
        // $cities = City::all();

        $statusfilter = $request['statusfilter'];
        $searchfilter = $request['search'];

        $query = City::query();

        if( $statusfilter ){
            $query->where('status_id',$statusfilter);
        }

        if( $searchfilter ){
            $query->where('name','like','%'.$searchfilter.'%');
        }

        $cities = $query->paginate(5);
        $regions = Region::where('status_id',3)->latest()->get();
        $statuses = Status::whereIn('id',[3,4])->latest()->get();

        return view('cities.index',compact('cities','regions','statuses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'region_id'=>'required|integer|exists:regions,id',
            'status_id'=>'required|integer|exists:statuses,id'
        ]);

        $user = Auth::user();
        $user_id = $user->id;

        $city = new City();
        $city->name = $request['name'];
        $city->slug = Str::slug($request['name']);
        $city->region_id = $request['region_id'];
        $city->status_id = $request['status_id'];
        $city->user_id = $user_id;
        $city->save();

        session()->flash('success','New City Created!');

        return redirect()->route('cities.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name'=>'required',
            'region_id'=>'required|integer|exists:regions,id',
            'status_id'=>'required|integer|exists:statuses,id'
        ]);

        $user = Auth::user();
        $user_id = $user->id;

        $city = City::findOrFail($id);
        $city->name = $request['name'];
        $city->slug = Str::slug($request['name']);
        $city->region_id = $request['region_id'];
        $city->status_id = $request['status_id'];
        $city->user_id = $user_id;
        $city->save();

        session()->flash('success',"City Updated Successfully!");

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $city = City::findOrFail($id);
        $city->delete();

        session()->flash('info',"City Deleted!");

        return redirect()->back();
    }

    public function bulkdeletes(Request $request){
        try{
            $getselectedids = $request->selectedids;
            City::whereIn('id',$getselectedids)->delete();

            return Response()->json(['success'=>'Selected Data have been Deleted Successfully!']);

        }catch(Exception $e){
            return Response()->json(['error'=>"Fail"]);
        }
    }

    public function changeStatus(Request $request){
        $city = City::findOrFail($request['id']);
        $city->status_id = $request['status_id'];
        $city->save();

        return response()->json(['success'=>"Status Change Successfully!"]);
    }
}
