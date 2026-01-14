<?php

namespace App\Http\Controllers;


use App\Models\Country;
use App\Models\Region;
use App\Models\Status;


use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class RegionsController extends Controller
{
    public function index(Request $request)
    {
        // $regions = Region::all();

        $statusfilter = $request['statusfilter'];
        $searchfilter = $request['search'];

        $query = Region::query();

        if( $statusfilter ){
            $query->where('status_id',$statusfilter);
        }

        if( $searchfilter ){
            $query->where('name','like','%'.$searchfilter.'%');
        }

        $regions = $query->paginate(10);
        $countries = Country::where('status_id',3)->latest()->get();
        $statuses = Status::whereIn('id',[3,4])->latest()->get();

        return view('regions.index',compact('regions','countries','statuses'));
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
            'country_id'=>'required|integer|exists:countries,id',
            'status_id'=>'required|integer|exists:statuses,id'
        ]);

        $user = Auth::user();
        $user_id = $user->id;

        $region = new Region();
        $region->name = $request['name'];
        $region->slug = Str::slug($request['name']);
        $region->country_id = $request['country_id'];
        $region->status_id = $request['status_id'];
        $region->user_id = $user_id;
        $region->save();

        session()->flash('success','New REgion Created!');

        return redirect()->route('regions.index');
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
            'country_id'=>'required|integer|exists:countries,id',
            'status_id'=>'required|integer|exists:statuses,id'
        ]);

        $user = Auth::user();
        $user_id = $user->id;

        $region = Region::findOrFail($id);
        $region->name = $request['name'];
        $region->slug = Str::slug($request['name']);
        $region->country_id = $request['country_id'];
        $region->status_id = $request['status_id'];
        $region->user_id = $user_id;
        $region->save();

        session()->flash('success',"Region Updated Successfully!");

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $region = Region::findOrFail($id);
        $region->delete();

        session()->flash('info',"Region Deleted!");

        return redirect()->back();
    }

    public function bulkdeletes(Request $request){
        try{
            $getselectedids = $request->selectedids;
            Region::whereIn('id',$getselectedids)->delete();

            return Response()->json(['success'=>'Selected Data have been Deleted Successfully!']);

        }catch(Exception $e){
            return Response()->json(['error'=>"Fail"]);
        }
    }

    public function changeStatus(Request $request){
        $region = Region::findOrFail($request['id']);
        $region->status_id = $request['status_id'];
        $region->save();

        return response()->json(['success'=>"Status Change Successfully!"]);
    }
}
