<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Region;
use App\Models\Township;
use App\Models\Status;


use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;


class TownshipsController extends Controller
{
    public function index(Request $request)
    {
        // $townships = Township::all();

        $statusfilter = $request['statusfilter'];
        $searchfilter = $request['search'];

        $query = Township::query();

        if( $statusfilter ){
            $query->where('status_id',$statusfilter);
        }

        if( $searchfilter ){
            $query->where('name','like','%'.$searchfilter.'%');
        }

        $townships = $query->paginate(5);
        $countries = Country::where('status_id',3)->latest()->get();
        $statuses = Status::whereIn('id',[3,4])->latest()->get();

        return view('townships.index',compact('townships','countries','statuses'));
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
            'region_id'=>'required|integer|exists:regions,id',
            'city_id'=>'required|integer|exists:cities,id',
            'status_id'=>'required|integer|exists:statuses,id'
        ]);

        $user = Auth::user();
        $user_id = $user->id;

        $township = new Township();
        $township->name = $request['name'];
        $township->slug = Str::slug($request['name']);
        $township->country_id = $request['country_id'];
        $township->region_id = $request['region_id'];
        $township->city_id = $request['city_id'];
        $township->status_id = $request['status_id'];
        $township->user_id = $user_id;
        $township->save();

        session()->flash('success','New Township Created!');

        return redirect()->route('townships.index');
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
            'region_id'=>'required|integer|exists:regions,id',
            'city_id'=>'required|integer|exists:cities,id',
            'status_id'=>'required|integer|exists:statuses,id'
        ]);

        $user = Auth::user();
        $user_id = $user->id;

        $township = Township::findOrFail($id);
        $township->name = $request['name'];
        $township->slug = Str::slug($request['name']);
        $township->country_id = $request['country_id'];
        $township->region_id = $request['region_id'];
        $township->city_id = $request['city_id'];
        $township->status_id = $request['status_id'];
        $township->user_id = $user_id;
        $township->save();

        session()->flash('success',"Township Updated Successfully!");

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $township = Township::findOrFail($id);
        $township->delete();

        session()->flash('info',"Township Deleted!");

        return redirect()->back();
    }

    public function bulkdeletes(Request $request){
        try{
            $getselectedids = $request->selectedids;
            Township::whereIn('id',$getselectedids)->delete();

            return Response()->json(['success'=>'Selected Data have been Deleted Successfully!']);

        }catch(Exception $e){
            return Response()->json(['error'=>"Fail"]);
        }
    }

    public function changeStatus(Request $request){
        $township = Township::findOrFail($request['id']);
        $township->status_id = $request['status_id'];
        $township->save();

        return response()->json(['success'=>"Status Change Successfully!"]);
    }
}
