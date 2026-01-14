<?php

namespace App\Http\Controllers;

use App\Models\Gender;
use App\Models\Status;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class GendersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // $genders = Gender::all();

        $statusfilter = $request['statusfilter'];
        $searchfilter = $request['search'];

        $query = Gender::query();

        if( $statusfilter ){
            $query->where('status_id',$statusfilter);
        }

        if( $searchfilter ){
            $query->where('name','like','%'.$searchfilter.'%');
        }

        $genders = $query->paginate(5);
        $statuses = Status::whereIn('id',[3,4])->latest()->get();

        return view('genders.index',compact('genders','statuses'));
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

        $gender = new Gender();
        $gender->name = $request['name'];
        $gender->slug = Str::slug($request['name']);
        $gender->status_id = $request['status_id'];
        $gender->user_id = $user_id;
        $gender->save();

        session()->flash('success','New Gender Created!');

        return redirect()->route('genders.index');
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

        $gender = Gender::findOrFail($id);
        $gender->name = $request['name'];
        $gender->slug = Str::slug($request['name']);
        $gender->status_id = $request['status_id'];
        $gender->user_id = $user_id;
        $gender->save();

        session()->flash('success',"Gender Updated Successfully!");

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $gender = Gender::findOrFail($id);
        $gender->delete();

        session()->flash('info',"Gender Deleted!");

        return redirect()->back();
    }

    public function bulkdeletes(Request $request){
        try{
            $getselectedids = $request->selectedids;
            Gender::whereIn('id',$getselectedids)->delete();

            return Response()->json(['success'=>'Selected Data have been Deleted Successfully!']);

        }catch(Exception $e){
            return Response()->json(['error'=>"Fail"]);
        }
    }

    public function changeStatus(Request $request){
        $gender = Gender::findOrFail($request['id']);
        $gender->status_id = $request['status_id'];
        $gender->save();

        return response()->json(['success'=>"Status Change Successfully!"]);
    }
}
