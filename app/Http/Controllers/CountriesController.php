<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Status;


use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CountriesController extends Controller
{
    public function index(Request $request)
    {
        // $countries = Country::all();

        $statusfilter = $request['statusfilter'];
        $searchfilter = $request['search'];

        $query = Country::query();

        if( $statusfilter ){
            $query->where('status_id',$statusfilter);
        }

        if( $searchfilter ){
            $query->where('name','like','%'.$searchfilter.'%');
        }

        $countries = $query->paginate(10);
        $statuses = Status::whereIn('id',[3,4])->latest()->get();

        return view('countries.index',compact('countries','statuses'));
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
            'status_id'=>'required|integer|exists:statuses,id'
        ]);

        $user = Auth::user();
        $user_id = $user->id;

        $country = new Country();
        $country->name = $request['name'];
        $country->slug = Str::slug($request['name']);
        $country->status_id = $request['status_id'];
        $country->user_id = $user_id;
        $country->save();

        session()->flash('success','New Country Created!');

        return redirect()->route('countries.index');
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
            'status_id'=>'required|integer|exists:statuses,id'
        ]);

        $user = Auth::user();
        $user_id = $user->id;

        $country = Country::findOrFail($id);
        $country->name = $request['name'];
        $country->slug = Str::slug($request['name']);
        $country->status_id = $request['status_id'];
        $country->user_id = $user_id;
        $country->save();

        session()->flash('success',"Country Updated Successfully!");

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $country = Country::findOrFail($id);
        $country->delete();

        session()->flash('info',"Country Deleted!");

        return redirect()->back();
    }

    public function bulkdeletes(Request $request){
        try{
            $getselectedids = $request->selectedids;
            Country::whereIn('id',$getselectedids)->delete();

            return Response()->json(['success'=>'Selected Data have been Deleted Successfully!']);

        }catch(Exception $e){
            return Response()->json(['error'=>"Fail"]);
        }
    }

    public function changeStatus(Request $request){
        $country = Country::findOrFail($request['id']);
        $country->status_id = $request['status_id'];
        $country->save();

        return response()->json(['success'=>"Status Change Successfully!"]);
    }
}
