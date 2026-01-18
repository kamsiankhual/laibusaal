<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Country;
use App\Models\Gender;
use App\Models\Lead;
use App\Models\Region;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class leadsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $leads = Lead::paginate(10);

        return view('leads.index',compact('leads'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $genders = Gender::where('status_id',3)->latest()->get()->pluck('name','id');
        $countries = Country::where('status_id',3)->latest()->get();

        return view('leads.create',compact('genders','countries'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'firstname'=>'required|string|max:100',
            'lastname'=>'nullable|string|max:100',
            'email'=>'required|string|email|max:100|unique:leads,email',
            'gender_id' => 'required|exists:genders,id',
            'age' => 'required|integer',
            'country_id' => 'required|exists:countries,id',
            'region_id' => 'required|exists:regions,id',
            'city_id' => 'required|exists:cities,id'
        ]);

        $user = Auth::user();
        $user_id = $user->id;

        $lead = new Lead();
        $lead->firstname = $request['firstname'];
        $lead->lastname = $request['lastname'];
        $lead->gender_id = $request['gender_id'];
        $lead->age = $request['age'];
        $lead->email = $request['email'];
        $lead->country_id = $request['country_id'];
        $lead->region_id = $request['region_id'];
        $lead->city_id = $request['city_id'];
        $lead->user_id = $user_id;
        $lead->save();

        session()->flash('success','New Lead Created!');

        return redirect(route('leads.index'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $lead = Lead::findOrFail($id);
        return view('leads.show',compact('lead'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $lead = Lead::findOrFail($id);
        $genders = Gender::where('status_id',3)->latest()->get()->pluck('name','id');
        $countries = Country::where('status_id',3)->latest()->get()->pluck('name','id');
        $regions = Region::where('status_id',3)->latest()->get()->pluck('name','id');
        $cities = City::where('status_id',3)->latest()->get()->pluck('name','id');

        return view('leads.edit',compact('lead','genders','countries','regions','cities'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $lead = Lead::findOrFail($id);

        if($lead->converted){
            
            session()->flash('error','Editing is Disabled after Conversion!');

            return redirect()->back();
        }

        $request->validate([
            'firstname'=>'required|string|max:100',
            'lastname'=>'nullable|string|max:100',
            'email'=>'required|string|email|max:100|unique:leads,email,'.$id,
            'gender_id' => 'required|exists:genders,id',
            'age' => 'required|integer',
            'country_id' => 'required|exists:countries,id',
            'region_id' => 'required|exists:regions,id',
            'city_id' => 'required|exists:cities,id'
        ]);

        $user = Auth::user();
        $user_id = $user->id;

        $lead->firstname = $request['firstname'];
        $lead->lastname = $request['lastname'];
        $lead->gender_id = $request['gender_id'];
        $lead->age = $request['age'];
        $lead->email = $request['email'];
        $lead->country_id = $request['country_id'];
        $lead->region_id = $request['region_id'];
        $lead->city_id = $request['city_id'];
        $lead->user_id = $user_id;

        $lead->save();

        session()->flash('success','New Lead Created!');

        return redirect(route('leads.index'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $lead = Lead::findOrFail($id);
        $lead->delete();

        session()->flash('info','Lead Deleted!');

        return redirect()->back();
    }

    public function bulkdeletes(Request $request){
        try{
            $getselectedids = $request->selectedids;
            Lead::whereIn('id',$getselectedids)->delete();

            return Response()->json(['success'=>'Selected Data have been Deleted Successfully!']);

        }catch(Exception $e){
            return Response()->json(['error'=>"Fail"]);
        }
    }

    public function convertToStudent($id){
        $lead = Lead::findOrFail($id);
        $lead->convertToStudent();

        session()->flash('success','This User is Converted To Member!');

        return redirect()->back();
    }
}
