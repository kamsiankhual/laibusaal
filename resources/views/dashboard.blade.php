@extends('layouts.memberlayouts.index')

@section('largeScreen-search-bar')
    <div class="hidden md:flex flex-1 max-w-2xl items-center bg-gray-100 dark:bg-gray-800 rounded-2xl px-2 py-1">
        <input type="text" placeholder="Search books..." class="w-full bg-transparent border-none focus:ring-0 text-sm px-4 py-2">
            <select class="bg-transparent border-none text-[10px] font-bold text-gray-400 uppercase focus:ring-0">
            <option>All</option>
            <option>Pro</option>
        </select>
    </div>
@endsection

@section('smallScreen-search-bar')
    <div class="mt-3 md:hidden">
        <div class="relative flex items-center bg-gray-100 dark:bg-gray-800 rounded-xl px-3">
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke-width="2"/></svg>
            <input type="text" placeholder="Search books..." class="w-full bg-transparent border-none focus:ring-0 text-sm px-3 py-2">
        </div>
    </div>
@stop

@section('content-area')
        <main class="max-w-[1600px] mx-auto px-4 sm:px-6 pt-6 sm:pt-10 space-y-10">

        <section>
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl sm:text-2xl font-black">Technology</h2>
                <a href="#" class="text-xs font-bold text-blue-600">See All</a>
            </div>
            
            <div class="flex overflow-x-auto gap-4 sm:gap-6 no-scrollbar pb-2 px-1">
                
                <div class="min-w-[170px] sm:min-w-[240px] md:min-w-[260px] bg-white dark:bg-gray-800 rounded-[1.5rem] sm:rounded-[2rem] border dark:border-gray-700 shadow-sm overflow-hidden group">
                    <div class="aspect-[3/4] bg-gray-200 dark:bg-gray-700 relative">
                        <div class="absolute inset-0 flex items-center justify-center text-[10px] text-gray-400 uppercase font-bold">Cover</div>
                        <div class="absolute top-2 right-2 sm:top-4 sm:right-4">
                            <span class="bg-blue-600 text-white text-[8px] sm:text-[10px] font-black px-2 py-0.5 rounded-full">PRO</span>
                        </div>
                    </div>
                    <div class="p-3 sm:p-5">
                        <h3 class="font-bold text-sm sm:text-base leading-tight truncate">Advanced CSS</h3>
                        <p class="text-[10px] sm:text-xs text-gray-500 mt-1 truncate">Adam Wathan</p>
                        
                        <div class="flex items-center justify-between mt-3 pt-3 border-t dark:border-gray-700">
                            <div class="flex items-center gap-0.5 text-yellow-500 text-[10px] sm:text-xs font-bold">
                                ★ 4.9
                            </div>
                            <div class="text-[9px] sm:text-[11px] text-gray-400 font-bold uppercase">
                                1.2K Views
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <section>
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl sm:text-2xl font-black">Romance</h2>
                <a href="#" class="text-xs font-bold text-blue-600">See All</a>
            </div>
            <div class="flex overflow-x-auto gap-4 no-scrollbar">

                <div class="min-w-[170px] sm:min-w-[240px] md:min-w-[260px] bg-white dark:bg-gray-800 rounded-[1.5rem] sm:rounded-[2rem] border dark:border-gray-700 shadow-sm overflow-hidden group">
                    <div class="aspect-[3/4] bg-gray-200 dark:bg-gray-700 relative">
                        <div class="absolute inset-0 flex items-center justify-center text-[10px] text-gray-400 uppercase font-bold">Cover</div>
                        <div class="absolute top-2 right-2 sm:top-4 sm:right-4">
                            <span class="bg-blue-600 text-white text-[8px] sm:text-[10px] font-black px-2 py-0.5 rounded-full">PRO</span>
                        </div>
                    </div>
                    <div class="p-3 sm:p-5">
                        <h3 class="font-bold text-sm sm:text-base leading-tight truncate">Advanced CSS</h3>
                        <p class="text-[10px] sm:text-xs text-gray-500 mt-1 truncate">Adam Wathan</p>
                        
                        <div class="flex items-center justify-between mt-3 pt-3 border-t dark:border-gray-700">
                            <div class="flex items-center gap-0.5 text-yellow-500 text-[10px] sm:text-xs font-bold">
                                ★ 4.9
                            </div>
                            <div class="text-[9px] sm:text-[11px] text-gray-400 font-bold uppercase">
                                1.2K Views
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

    </main>
@endsection
