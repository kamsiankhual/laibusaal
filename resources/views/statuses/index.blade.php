@extends('layouts.adminlayouts.index')

@section('content-area')
<div class="w-full h-full">
    <div class="mb-8">
        <form action="{{ route('statuses.store') }}" method="POST" class="flex flex-col lg:flex-row lg:items-end gap-4">
            @csrf 

            <div class="flex flex-col flex-1">
                <label for="name" class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="name" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 dark:bg-gray-900 rounded-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 outline-none placeholder-gray-400 dark:text-gray-200" placeholder="Enter Status Name">
            </div>

            <div class="flex items-center gap-2">
                <button type="reset" class="px-6 py-2 bg-gray-500 hover:bg-gray-600 text-white font-medium rounded-none transition-colors">Cancel</button>
                <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-none transition-colors">Submit</button>
            </div>
        </form>
    </div>

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4 border-t pt-6 dark:border-gray-800">
        <!-- Bulkdelete Btn -->
        <div>
            <button id="bulkdelete-btn" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-none text-sm font-medium w-fit">Bulk Delete</button>
        </div>

        <!-- Search Filter -->
        <div>
            <form action="" class="flex items-center w-full md:w-auto">
                <input type="text" name="search" placeholder="Search..." class="w-full md:w-64 px-3 py-2 border border-gray-300 dark:border-gray-700 dark:bg-gray-900 border-r-0 rounded-none outline-none focus:ring-0">

                <a href="{{ route('statuses.index') }}" class="bg-slate-600 text-white px-3 py-2 border border-slate-600 rounded-none hover:bg-slate-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                </a>

                <button type="submit" class="bg-slate-600 text-white px-3 py-2 border border-l-0 border-slate-600 rounded-none hover:bg-slate-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </button>
            </form>
        </div>
    </div>

    <div class="overflow-x-auto mb-6">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 dark:bg-gray-900 text-gray-700 dark:text-gray-300 uppercase text-xs font-bold border-b dark:border-gray-800">
                <tr class="">
                    <th class="px-3 py-2"><input type="checkbox" class="rounded-none border-gray-300 accent-blue-500 selectalls" id="selectalls"></th>
                    <th class="px-3 py-2">No</th>
                    <th class="px-3 py-2 text-center">Name</th>
                    <th class="px-3 py-2 text-center">By</th>
                    <th class="px-3 py-2 text-center">Created At</th>
                    <th class="px-3 py-2 text-center">Updated At</th>
                    <th class="px-3 py-2">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                @foreach($statuses as $status)
                <tr id="delete_{{ $status->id }}" class="hover:bg-gray-50 dark:hover:bg-gray-900/50 dark:text-gray-400 font-light">
                    <td class="px-3 py-2">
                        <input type="checkbox" name="singlechecks" class="rounded-none accent-blue-500 singlechecks" value="{{ $status->id }}">
                    </td>
                    <td class="px-3 py-2">{{ $statuses->firstItem() + $loop->index }}</td>
                    <td class="px-3 py-2 text-center">{{ $status->name }}</td>
                    <td class="px-3 py-2 text-center">{{ $status->user->name }}</td>
                    <td class="px-3 py-2 text-center">{{ $status->created_at->format('d M Y') }}</td>
                    <td class="px-3 py-2 text-center">{{ $status->updated_at->format('d M Y') }}</td>
                    <td class="px-3 py-2 text-center">
                        <div class="flex gap-2 ">
                            <button class="text-blue-500 hover:text-blue-700 editbtn" data-id="{{ $status->id }}" data-name="{{ $status->name }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                </svg>
                            </button>
                            
                            <!-- delete btn -->
                            <form action="{{ route('statuses.destroy',$status->id) }}" method="POSt">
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

    {{ $statuses->links() }}

</div>

    <!-- start Model Area -->
    <div id="editmodal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden">
        <div class="bg-white dark:bg-gray-800 p-6 shadow-lg w-full max-w-2xl">
            <h2 class="text-lg font-bold mb-4 dark:text-white">Edit Status</h2>
            <form id="editform" action="" method="POST" class="flex flex-col gap-4">
                @csrf 
                @method('PUT') 

                <div class="flex flex-col flex-1">
                    <label for="edit_name" class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="edit_name" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-700 dark:bg-gray-900 rounded-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 outline-none dark:text-gray-200">
                </div>

                <div class="flex items-center justify-end gap-2">
                    <button type="button" id="closemodal" class="px-6 py-2 bg-gray-500 hover:bg-gray-600 text-white font-medium rounded-none transition-colors">Cancel</button>
                    <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-none transition-colors">Update</button>
                </div>
            </form>
        </div>
    </div>
    <!-- End Model Area -->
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

                //give data in the edit form
                $('#edit_name').val(name);

                //give the route
                $('#editform').attr('action', `/statuses/${id}`);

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

                        $.ajax({
                            url:`{{ route('statuses.bulkdeletes') }}`,
                            type:"DELETE",
                            dataType:'json',
                            data:{
                                selectedids:getselectedids,
                                _token:'{{ csrf_token() }}'
                            },
                            success:function(response){
                                // console.log(response);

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

                            },
                            error:function(response){
                                // console.log("Error",response);
                                Swal.fire("Error!","Error Found!","error");
                            }
                        });
                    }
                });

            });
            //End Bulkdeletes

        });
    </script>
@endsection