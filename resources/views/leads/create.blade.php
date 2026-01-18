@extends('layouts.adminlayouts.index')

    @section('content-area')       
        <div>
            <form action="{{ route('leads.store') }}" method="POST">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="flex flex-col">
                        <label for="firstname" class="text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">Firstname <span class="text-red-500">*</span></label>
                        <input type="text" name="firstname" id="firstname" placeholder="Enter Firstname" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 dark:bg-gray-800 rounded-none focus:ring-1 ring-blue-500 outline-none text-sm placeholder-gray-400 dark:text-gray-200" value="{{ old('firstname') }}">
                    </div>

                    <div class="flex flex-col">
                        <label for="lastname" class="text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">Lastname <span class="text-red-500">*</span></label>
                        <input type="text" name="lastname" id="lastname" placeholder="Enter Lastname" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 dark:bg-gray-800 rounded-none focus:ring-1 ring-blue-500 outline-none text-sm placeholder-gray-400 dark:text-gray-200" value="{{ old('lastname') }}">
                    </div>

                    <div class="flex flex-col">
                        <label for="gender-id" class="text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">Gender <span class="text-red-500">*</span></label>
                        <select name="gender_id" id="gender_id" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 dark:bg-gray-800 rounded-none outline-none text-sm text-gray-400 focus:text-gray-700 dark:focus:text-gray-200 focus:ring-1 ring-blue-500">
                            <option disabled selected>Choose a gender</option>
                            @foreach($genders as $id=>$name)
                                <option value="{{ $id }}" {{ old('gender_id') == $id ? 'selected' : '' }} class="text-gray-700 dark:text-gray-200">{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex flex-col">
                        <label for="age" class="text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">Age <span class="text-red-500">*</span></label>
                        <input type="number" name="age" id="age" placeholder="Enter age" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 dark:bg-gray-800 rounded-none focus:ring-1 ring-blue-500 outline-none text-sm placeholder-gray-400 dark:text-gray-200" value="{{ old('age') }}">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="flex flex-col">
                        <label for="email" class="text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" id="email" placeholder="Enter email" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 dark:bg-gray-800 rounded-none focus:ring-1 ring-blue-500 outline-none text-sm placeholder-gray-400 dark:text-gray-200" value="{{ old('email') }}">
                    </div>

                    <div class="flex flex-col">
                        <label for="country_id" class="text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">Country</label>
                        <select name="country_id" id="country_id" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 dark:bg-gray-800 rounded-none outline-none text-sm text-gray-400 focus:text-gray-700 dark:focus:text-gray-200 focus:ring-1 ring-blue-500 country_id">
                            <option selected disabled>Choose Country</option>
                            @foreach($countries as $country)
                                <option value="{{ $country->id }}" {{ old('country_id') == $country->id ? 'selected' : '' }} class="text-gray-700 dark:text-gray-200">{{ $country->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex flex-col">
                        <label for="region_id" class="text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">Region</label>
                        <select name="region_id" id="region_id" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 dark:bg-gray-800 rounded-none outline-none text-sm text-gray-400 focus:text-gray-700 dark:focus:text-gray-200 focus:ring-1 ring-blue-500 region_id">
                            <option disabled selected>Choose a region</option>
                        </select>
                    </div>

                    <div class="flex flex-col">
                        <label for="city_id" class="text-sm font-medium mb-1 text-gray-700 dark:text-gray-300">City</label>
                        <select name="city_id" id="city_id" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 dark:bg-gray-800 rounded-none outline-none text-sm text-gray-400 focus:text-gray-700 dark:focus:text-gray-200 focus:ring-1 ring-blue-500 city_id">
                            <option selected disabled>Choose a city</option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <a href="{{ route('leads.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-none text-sm font-medium transition-colors">Cancel</a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-none text-sm font-medium shadow-lg shadow-blue-500/20 transition-all">Submit</button>
                </div>
            </form>
        </div>
    @stop

    @section('scripts')
        <script>
            $(document).ready(function(){

                // Start dynamic selection

                // get region by country_id
                $(document).on('change','.country_id',function(){
                    const getcountryid = $(this).val();

                    let optregion = "";
                    let optcity = "";

                    $.ajax({
                        url:`/api/filter/regions/${getcountryid}`,
                        type:'GET',
                        dataType:'json',
                        success:function(response){
                            $('.region_id').empty();
                            $('.city_id').empty();

                            optregion +=`<option selected disabled>Choose Region</option>`;
                            optcity +=`<option selected disabled>Choose City</option>`;

                            for(let x=0; x < response.data.length; x++){
                                optregion += `<option value="${response.data[x].id}">${response.data[x].name}</option>`;
                            }

                            $('.region_id').append(optregion);
                            $('.city_id').append(optcity);
                        },
                        error:function(response){
                            console.log('Error',response);
                        }
                    });
                });
                // get region by country_id

                //get city by region_id
                $(document).on('change','.region_id',function(){
                    const getregionid = $(this).val();

                    let optcity = "";

                    $.ajax({
                        url:`/api/filter/cities/${getregionid}`,
                        type:'GET',
                        dataType:'json',
                        success:function(response){
                            console.log(response);

                            $('.city_id').empty();

                            optcity += `<option selected disabled>Choose City</option>`;

                            for(let x=0; x < response.data.length; x++){
                                optcity += `<option value="${ response.data[x].id }">${ response.data[x].name }</option>`;
                            }

                            $('.city_id').append(optcity);
                        },
                        error:function(response){

                        }
                    });
                });
                //get city by region_id

                //End Dynamic Selection
            });
        </script>
    @endsection