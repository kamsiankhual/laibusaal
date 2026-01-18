@extends('layouts.adminlayouts.index')

    @section('content-area')
    <div class="w-full h-full">

        <div class="mb-6">
            <a href="{{ route('leads.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-none text-sm font-medium w-full md:w-fit transition-colors">Create</a>
        </div>

        <div class="flex flex-wrap items-end justify-between gap-4 mb-4 border-t pt-6 dark:border-gray-800">
    
            <!-- Bulkdeletes -->
            <div class="w-full md:w-auto">
                <button id="bulkdelete-btn" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-none text-sm font-medium w-full md:w-fit transition-colors">Bulk Delete</button>
            </div>

            <!-- Filter -->
            <div class="w-full md:w-auto">
                <form action="" method="GET" class="flex flex-wrap md:flex-nowrap items-end gap-3 w-full md:w-auto">
                    
                    {{-- <div class="flex flex-col w-full md:w-40">
                        <label for="statusfilter" class="text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                        <select name="statusfilter" id="statusfilter" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 dark:bg-gray-900 rounded-none focus:ring-1 focus:ring-blue-500 outline-none text-sm dark:text-gray-200">
                            <option value="">All Status</option>
                            @foreach($statuses as $status)
                                <option value="{{ $status->id }}"  {{ request('statusfilter') == $status->id ? 'selected' : '' }}>{{ $status->name }}</option>
                            @endforeach
                        </select>
                    </div> --}}

                    <div class="flex items-center w-full md:w-auto">
                        <div class="flex w-full">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..." class="w-full md:w-48 lg:w-64 px-3 py-2 border border-gray-300 dark:border-gray-700 dark:bg-gray-900 border-r-0 rounded-none outline-none focus:ring-1 focus:ring-blue-500 text-sm">

                            <a href="{{ route('leads.index') }}" class="bg-slate-600 text-white px-3 py-2 border border-slate-600 rounded-none hover:bg-slate-700 flex items-center">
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
                        <th class="px-3 py-2 text-center">Lead No</th>
                        <th class="px-3 py-2 text-center">Name</th>
                        <th class="px-3 py-2 text-center">Gender</th>
                        <th class="px-3 py-2 text-center">Age</th>
                        <th class="px-3 py-2 text-center">Email</th>
                        <th class="px-3 py-2 text-center">Country</th>
                        <th class="px-3 py-2 text-center">Region</th>
                        <th class="px-3 py-2 text-center">City</th>
                        <th class="px-3 py-2 text-center">Pipe</th>
                        <th class="px-3 py-2 text-center">By</th>
                        <th class="px-3 py-2 text-center">Created At</th>
                        <th class="px-3 py-2">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @foreach($leads as $lead)
                    <tr id="delete_{{ $lead->id }}" class="hover:bg-gray-50 dark:hover:bg-gray-900/50 dark:text-gray-400 font-light">
                        <td class="px-3 py-2">
                            <input type="checkbox" name="singlechecks" class="rounded-none accent-blue-500 singlechecks" value="{{ $lead->id }}">
                        </td>
                        <td class="px-3 py-2">{{ $leads->firstItem() + $loop->index }}</td>
                        <td class="px-3 py-2">
                            <a href="{{ route('leads.show',$lead->id) }}" class="text-blue-500">{{ $lead->leadnumber }}</a>
                        </td>
                        <td class="px-3 py-2">{{ $lead->firstname }} {{ $lead->lastname }}</td>
                        <td class="px-3 py-2">{{ $lead->gender->name }}</td>
                        <td class="px-3 py-2">{{ $lead->age }}</td>
                        <td class="px-3 py-2">{{ $lead->email }}</td>
                        <td class="px-3 py-2 text-center">{{ $lead->country->name }}</td>
                        <td class="px-3 py-2 text-center">{{ $lead->region->name }}</td>
                        <td class="px-3 py-2 text-center">{{ $lead->city->name }}</td>
                        <td class="px-3 py-2">
                            <span class="">Pipe</span>
                        </td>
                        <td class="px-3 py-2 text-center">{{ $lead->user->name }}</td>
                        <td class="px-3 py-2">{{ $lead->created_at->format('d M Y') }}</td>
                        <td class="px-3 py-2 text-center">
                            <div class="flex gap-2 ">
                                <a href="{{ route('leads.edit',$lead->id) }}" class="text-blue-500 hover:text-blue-700 ">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                    </svg>
                                </a>
                                
                                <!-- delete btn -->
                                <form id="delete-form-{{ $lead->id }}" action="{{ route('leads.destroy',$lead->id) }}" method="POSt">
                                    @csrf 
                                    @method('DELETE')

                                    <button type="button" onclick="confirmDelete('{{ $lead->id }}')" class="text-red-500 hover:text-red-700">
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

        {{ $leads->links() }}

    </div>  
    @stop

    @section('scripts')

        <script>

            function confirmDelete(id){
                // console.log(id);

                Swal.fire({
                    title: 'ARE YOU SURE?',
                    text: "This lead record will be permanently deleted!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3b82f6', // blue-500
                    cancelButtonColor: '#f60909',  // gray-500
                    confirmButtonText: 'Yes, Delete It!',
                    cancelButtonText: 'Cancel',
                    reverseButtons: true,
                    customClass: {
                        popup: 'rounded-none',
                        confirmButton: 'rounded-none font-bold',
                        cancelButton: 'rounded-none font-bold'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Find the form by ID and submit it
                        document.getElementById('delete-form-' + id).submit();
                    }
                });
            }

        </script>

        <script>
            $(document).ready(function(){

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
                        url:`{{ route('leads.bulkdeletes') }}`,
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
                        url:`/leads/${getid}/changeStatus`,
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

                //---------------------------------------------------------------------------------------
            });
        </script>
    @endsection