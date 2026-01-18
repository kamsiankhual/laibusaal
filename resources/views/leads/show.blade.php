@extends('layouts.adminlayouts.index')

@section('content-area')
<div>
    <div class="flex justify-between items-center mb-6 border-b dark:border-gray-800 pb-4">
        <div>
            <a href="{{ route('leads.index') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-none text-sm font-medium w-full md:w-fit transition-colors">Back</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <div class="lg:col-span-3 space-y-6">
            <div class="bg-white dark:bg-gray-900 border dark:border-gray-800 shadow-sm overflow-hidden">
                <div class="p-6 text-center bg-gray-50/50 dark:bg-gray-800/50 border-b dark:border-gray-800">
                    <h3 class="font-bold uppercase tracking-tighter">{{ $lead->firstname }} {{ $lead->lastname }}</h3>
                    <p class="text-sm font-bold text-blue-600">{{ $lead->custom_id ?? 'LD00000001' }}</p>

                    <div class="pt-4 w-full">
                        <form action="{{ route('leads.pipeline',$lead->id) }}" method="POST" class="w-full">
                            @csrf 
                            <button type="submit" class="w-full {{ $lead->converted() ? 'bg-gray-500 cursor-not-allowed text-white' : 'bg-blue-500 hover:bg-blue-600 text-white' }} px-4 py-2 rounded-none text-sm font-medium transition-colors">{{ $lead->converted() ? 'Converted' : 'Pipeline' }}</button>
                        </form>
                    </div>
                </div>

                <div class="p-6 pt-0 space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="font-thin text-sm">Authorize</span>
                        <span class="font-thin text-sm">Admin</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="font-thin text-sm">Created</span>
                        <span class="font-thin text-sm">{{ $lead->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="font-thin text-sm">Updated</span>
                        <span class="font-thin text-sm">{{ $lead->updated_at->format('d M Y') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-9">
            <div class="bg-white dark:bg-gray-900 border dark:border-gray-800 shadow-sm">
                <button onclick="toggleAccordion('emailAccordion')" class="w-full flex justify-between items-center p-4 bg-slate-100 dark:bg-gray-800 hover:bg-slate-200 dark:hover:bg-gray-700 transition-colors">
                    <span class="font-bold">Compose Email</span>
                    <svg id="accordionArrow" class="w-4 h-4 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7" stroke-width="2"/></svg>
                </button>

                <div id="emailAccordion" class="hidden border-t dark:border-gray-800">
                    <div class="p-6">
                        <form action="#" method="POST">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div class="flex flex-col">
                                    <label class="font-bold mb-1">To:</label>
                                    <input type="email" value="{{ $lead->email }}" readonly 
                                        class="w-full px-3 py-2 bg-gray-50 dark:bg-gray-800 border border-gray-400 dark:border-gray-700 text-sm font-bold text-gray-500 outline-none cursor-not-allowed">
                                </div>
                                <div class="flex flex-col">
                                    <label class="font-bold mb-1">Subject</label>
                                    <input type="text" placeholder="Enter subject line..." 
                                        class="w-full px-3 py-2 border border-gray-400 dark:border-gray-700 dark:bg-gray-900 text-sm focus:ring-1 ring-blue-500 outline-none transition-all placeholder-gray-500 dark:placeholder-gray-400">
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="font-bold mb-1">Message Body</label>
                                <textarea rows="6" placeholder="Your message is here..." 
                                    class="w-full px-3 py-2 border border-gray-400 dark:border-gray-700 dark:bg-gray-900 text-sm focus:ring-1 ring-blue-500 outline-none transition-all placeholder-gray-500 dark:placeholder-gray-400"></textarea>
                            </div>
                            <div class="flex justify-end">
                                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-none text-sm font-medium w-full md:w-fit transition-colors">Send</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@section('scripts')
    <script>
        function toggleAccordion(id) {
            const content = document.getElementById(id);
            const arrow = document.getElementById('accordionArrow');
            
            if (content.classList.contains('hidden')) {
                content.classList.remove('hidden');
                arrow.classList.add('rotate-180');
            } else {
                content.classList.add('hidden');
                arrow.classList.remove('rotate-180');
            }
        }
    </script>
@stop