    @extends('layouts.adminlayouts.index')

    @section('content-area')
    <div class="w-full h-full">
        <div class="mb-8">
            <form action="{{ route('townships.store') }}" method="POST" class="flex flex-col lg:flex-row lg:items-end gap-4">
                @csrf 

                <div class="flex flex-col flex-1">
                    <label for="country_id">Country <span class="text-red-500">*</span></label>
                    <select name="country_id" id="country_id" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 dark:bg-gray-900 rounded-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 outline-none placeholder-gray-400 dark:text-gray-200 country_id">
                            <option disabled selected>Choose Country</option>
                        @foreach($countries as $country)
                            <option value="{{ $country->id }}">{{ $country->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex flex-col flex-1">
                    <label for="region_id">Region <span class="text-red-500">*</span></label>
                    <select name="region_id" id="region_id" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 dark:bg-gray-900 rounded-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 outline-none placeholder-gray-400 dark:text-gray-200 region_id">
                        <option disabled selected>Choose Region</option>
                    </select>
                </div>

                <div class="flex flex-col flex-1">
                    <label for="city_id">City <span class="text-red-500">*</span></label>
                    <select name="city_id" id="city_id" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 dark:bg-gray-900 rounded-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 outline-none placeholder-gray-400 dark:text-gray-200 city_id">
                        <option disabled selected>Choose City</option>
                    </select>
                </div>

                <div class="flex flex-col flex-1">
                    <label for="name" class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 dark:bg-gray-900 rounded-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 outline-none placeholder-gray-400 dark:text-gray-200" placeholder="Enter Township Name">
                </div>

                <div class="flex flex-col flex-1">
                    <label for="status_id">Status <span class="text-red-500">*</span></label>
                    <select name="status_id" id="status_id" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 dark:bg-gray-900 rounded-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 outline-none placeholder-gray-400 dark:text-gray-200">
                            <option disabled selected>Choose Status</option>
                        @foreach($statuses as $status)
                            <option value="{{ $status->id }}">{{ $status->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <button type="reset" class="px-6 py-2 bg-gray-500 hover:bg-gray-600 text-white font-medium rounded-none transition-colors">Cancel</button>
                    <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-none transition-colors">Submit</button>
                </div>
            </form>
        </div>

        <div class="flex flex-wrap items-end justify-between gap-4 mb-4 border-t pt-6 dark:border-gray-800">
    
            <!-- Bulkdeletes -->
            <div class="w-full md:w-auto">
                <button id="bulkdelete-btn" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-none text-sm font-medium w-full md:w-fit transition-colors">Bulk Delete</button>
            </div>

            <!-- Filter -->
            <div class="w-full md:w-auto">
                <form action="" method="GET" class="flex flex-wrap md:flex-nowrap items-end gap-3 w-full md:w-auto">
                    
                    <div class="flex flex-col w-full md:w-40">
                        <label for="statusfilter" class="text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                        <select name="statusfilter" id="statusfilter" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 dark:bg-gray-900 rounded-none focus:ring-1 focus:ring-blue-500 outline-none text-sm dark:text-gray-200">
                            <option value="">All Status</option>
                            @foreach($statuses as $status)
                                <option value="{{ $status->id }}"  {{ request('statusfilter') == $status->id ? 'selected' : '' }}>{{ $status->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-center w-full md:w-auto">
                        <div class="flex w-full">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..." class="w-full md:w-48 lg:w-64 px-3 py-2 border border-gray-300 dark:border-gray-700 dark:bg-gray-900 border-r-0 rounded-none outline-none focus:ring-1 focus:ring-blue-500 text-sm">

                            <a href="{{ route('townships.index') }}" class="bg-slate-600 text-white px-3 py-2 border border-slate-600 rounded-none hover:bg-slate-700 flex items-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                            </a>

                            <button type="submit" class="bg-slate-600 text-white px-3 py-2 border border-l-0 border-slate-600 rounded-none hover:bg-slate-700 flex items-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>

        <div class="overflow-x-auto mb-6">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 dark:bg-gray-900 text-gray-700 dark:text-gray-300 capitalize text-sm font-bold border-b dark:border-gray-800">
                    <tr class="">
                        <th class="px-3 py-2"><input type="checkbox" class="rounded-none border-gray-300 accent-blue-500 selectalls" id="selectalls"></th>
                        <th class="px-3 py-2">No</th>
                        <th class="px-3 py-2 text-center">Country</th>
                        <th class="px-3 py-2 text-center">Region</th>
                        <th class="px-3 py-2 text-center">City</th>
                        <th class="px-3 py-2 text-center">Township</th>
                        <th class="px-3 py-2 text-center">Status</th>
                        <th class="px-3 py-2 text-center">By</th>
                        <th class="px-3 py-2 text-center">Created At</th>
                        <th class="px-3 py-2">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @foreach($townships as $township)
                    <tr id="delete_{{ $township->id }}" class="hover:bg-gray-50 dark:hover:bg-gray-900/50 dark:text-gray-400 font-light">
                        <td class="px-3 py-2">
                            <input type="checkbox" name="singlechecks" class="rounded-none accent-blue-500 singlechecks" value="{{ $township->id }}">
                        </td>
                        <td class="px-3 py-2">{{ $townships->firstItem() + $loop->index }}</td>
                        <td class="px-3 py-2 text-center">{{ $township->country->name }}</td>
                        <td class="px-3 py-2 text-center">{{ $township->region->name }}</td>
                        <td class="px-3 py-2 text-center">{{ $township->city->name }}</td>
                        <td class="px-3 py-2 text-center">{{ $township->name }}</td>
                        <td class="px-3 py-2 text-center">
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="status" class="sr-only peer change-status" data-id="{{ $township->id }}" {{ $township->status_id == 3 ? 'checked' : '' }}>
                        
                                <div class="w-6 h-3 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[1px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-2.5 after:w-2.5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                            </label>
                        </td>
                        <td class="px-3 py-2 text-center">{{ $township->user->name }}</td>
                        <td class="px-3 py-2 text-center">{{ $township->created_at->format('d M Y') }}</td>
                        <td class="px-3 py-2 text-center">
                            <div class="flex gap-2 ">
                                <button class="text-blue-500 hover:text-blue-700 editbtn" data-id="{{ $township->id }}" data-name="{{ $township->name }}" data-status_id="{{ $township->status_id }}" data-country_id="{{ $township->country_id }}" data-region_id="{{ $township->region_id }}" data-city_id="{{ $township->city_id }}">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                    </svg>
                                </button>
                                
                                <!-- delete btn -->
                                <form action="{{ route('townships.destroy',$township->id) }}" method="POSt">
                                    @csrf 
                                    @method('DELETE')

                                    <button type="submit" class="text-red-500 hover:text-red-700">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>

        {{ $townships->links() }}

    </div>

        <!-- start Edit Model Area -->
        <div id="editmodal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden">
            <div class="bg-white dark:bg-gray-800 p-6 shadow-lg w-full max-w-2xl">
                <h2 class="text-lg font-bold mb-4 dark:text-white">Edit Township</h2>
                <form id="editform" action="" method="POST" class="flex flex-col gap-4">
                    @csrf 
                    @method('PUT') 

                    <div class="flex flex-col flex-1">
                        <label for="editcountry_id">Country <span class="text-red-500">*</span></label>
                        <select name="country_id" id="editcountry_id" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 dark:bg-gray-900 rounded-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 outline-none placeholder-gray-400 dark:text-gray-200 country_id">
                                <option disabled selected>Choose Country</option>
                            @foreach($countries as $country)
                                <option value="{{ $country->id }}">{{ $country->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex flex-col flex-1">
                        <label for="editregion_id">Region <span class="text-red-500">*</span></label>
                        <select name="region_id" id="editregion_id" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 dark:bg-gray-900 rounded-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 outline-none placeholder-gray-400 dark:text-gray-200 region_id">
                            <option disabled selected>Choose Region</option>
                        </select>
                    </div>

                    <div class="flex flex-col flex-1">
                        <label for="editcity_id">City <span class="text-red-500">*</span></label>
                        <select name="city_id" id="editcity_id" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 dark:bg-gray-900 rounded-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 outline-none placeholder-gray-400 dark:text-gray-200 city_id">
                            <option disabled selected>Choose City</option>
                        </select>
                    </div>

                    <div class="flex flex-col flex-1">
                        <label for="edit_name" class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Township <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="edit_name" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 dark:bg-gray-900 rounded-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 outline-none dark:text-gray-200">
                    </div>

                    <div class="flex flex-col flex-1">
                        <label for="editstatus_id">Status <span class="text-red-500">*</span></label>
                        <select name="status_id" id="editstatus_id" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 dark:bg-gray-900 rounded-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 outline-none placeholder-gray-400 dark:text-gray-200">
                            @foreach($statuses as $status)
                                <option value="{{ $status['id'] }}">{{ $status->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-center justify-end gap-2">
                        <button type="button" id="closemodal" class="px-6 py-2 bg-gray-500 hover:bg-gray-600 text-white font-medium rounded-none transition-colors">Cancel</button>
                        <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-none transition-colors">Update</button>
                    </div>
                </form>
            </div>
        </div>
        <!-- End Edit Model Area -->
    @stop

    @section('scripts')

        <script>
            $(document).ready(function(){
        
                // Open Modal
                $(document).on('click', '.editbtn', function(e){
                    e.preventDefault();

                    // Get data from edit button
                    const id = $(this).data('id');
                    const name = $(this).data('name');
                    const status_id = $(this).data('status_id');
                    const country_id = $(this).data('country_id');
                    const region_id = $(this).data('region_id');
                    const city_id = $(this).data('city_id');

                    // console.log(country_id,region_id,city_id); // 17, 1, 1

                    //give data in the edit form
                    $('#edit_name').val(name);
                    $('#editstatus_id').val(status_id);
                    $('#editcountry_id').val(country_id);
                    
                    let editoptregion = "";

                    $.ajax({
                        url:`/api/filter/regions/${country_id}`,
                        type:'GET',
                        dataType:'json',
                        success:function(response){

                            $('.region_id').empty();

                            editoptregion += `<option selected disabled>Choose Region</option>`;

                            response.data.forEach(item =>{ // loop regions for 1 country
                                let selected = (item.id == region_id) ? 'selected' : '';

                                editoptregion += `<option value="${item.id}" ${selected}>${item.name}</option>`;
                            });

                            $('.region_id').append(editoptregion);

                        }
                    });
                    
                    let editoptcity = "";

                    $.ajax({
                        url:`/api/filter/cities/${region_id}`,
                        type:'GET',
                        dataType:'json',
                        success:function(response){
                            $('.city_id').empty();

                            editoptcity += `<option selected disabled>Choose City</option>`;

                            response.data.forEach(item =>{
                                let selected = (item.id == city_id) ? 'selected' : '';

                                editoptcity += `<option value="${item.id}" ${selected}>${item.name}</option>`;
                            });

                            $('.city_id').append(editoptcity);
                        }
                    });

                    //give the route
                    $('#editform').attr('action', `/townships/${id}`);

                    // Show the modal
                    $('#editmodal').removeClass('hidden');
                });

                // Close Modal when clicking Cancel
                $('#closemodal').on('click', function(){
                    $('#editmodal').addClass('hidden');
                });

                // Optional: Close Modal when clicking outside the box
                $('#editmodal').on('click', function(e) {
                    if (e.target === this) {
                        $(this).addClass('hidden');
                    }
                });

                //------------------------------------------------------------------------------------

                //Start Bulkdeletes
                $('#bulkdelete-btn').hide();

                $('#selectalls').click(function(){
                    $('.singlechecks').prop('checked',$(this).prop('checked'));
                    
                    togglebulkdeletebtn();
                });

                $(document).on('change','.singlechecks',function(){
                    togglebulkdeletebtn();
                });

                function togglebulkdeletebtn(){
                    let selectedcount = $('.singlechecks:checked').length;

                    if(selectedcount > 0){
                        $('#bulkdelete-btn').show();
                    }else{
                        $('#bulkdelete-btn').hide();
                    }
                }

                $('#bulkdelete-btn').click(function(){
                    let getselectedids = [];

                    $('input:checkbox[name="singlechecks"]:checked').each(function(){
                        getselectedids.push($(this).val());
                    });

                    //console.log(getselectedids); // (5) ['6', '7', '8', '9', '10']

                    $.ajax({
                        url:`{{ route('townships.bulkdeletes') }}`,
                        type:"DELETE",
                        dataType:'json',
                        data:{
                            selectedids:getselectedids,
                            _token:'{{ csrf_token() }}'
                        },
                        success:function(response){
                            // console.log(response);

                            Swal.fire({
                                title: "Are you sure?",
                                text: "You won't be able to revert this!",
                                icon: "warning",
                                showCancelButton: true,
                                confirmButtonColor: "#3085d6",
                                cancelButtonColor: "#d33",
                                confirmButtonText: "Yes, delete it!"
                            }).then((result) => {
                                if (result.isConfirmed) {

                                    if(response){
                                        $.each(getselectedids,function(key,val){
                                            $(`#delete_${val}`).remove();
                                        });
                                    }

                                    Swal.fire({
                                        title: "Deleted!",
                                        text: "Your file has been deleted.",
                                        icon: "success",
                                        showconfirmButton:false,
                                        timer:1000
                                    });
                                }
                            });

                        },
                        error:function(response){
                            // console.log("Error",response);
                            Swal.fire("Error!","Error Found!","error");
                        }
                    });
                });
                //End Bulkdeletes

                //---------------------------------------------------------------------------------------

                //Start Change Status
                $('.change-status').change(function(){
                    const getid = $(this).data('id');
                    const setstatus = $(this).prop('checked') === true ? 3 : 4;

                    $.ajax({
                        url:`/townships/${getid}/changeStatus`,
                        type:'GET',
                        dataType:'json',
                        data:{'id':getid,'status_id':setstatus},
                        success:function(response){
                            console.log(response);

                            // Swal.fire("Success!","Status Changed Successfully!","success");
                            Swal.fire({
                                title: "Success!",
                                text: "Status Changed Successfully!",
                                icon: "success",
                                showconfirmButton:false,
                                timer:3000
                            });
                        },
                        error:function(response){
                            Swal.fire("Error!","Something Went Wrong!","error");
                        }   
                    });
                })
                //End Change Status
                //---------------------------------------------------------------------------------------

                // Start dynamic selection

                // get region by country_id
                $(document).on('change','.country_id',function(){
                    const getcountryid = $(this).val();

                    let optregion = "";
                    let optcity = "";

                    $.ajax({
                        url:`api/filter/regions/${getcountryid}`,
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
            });
        </script>
    @endsection