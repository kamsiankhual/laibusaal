@extends('layouts.members.index')

@section('content-area')
    <main class="max-w-7xl mx-auto px-4 sm:px-8 py-12">
        <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h1 class="text-3xl font-black tracking-tight text-gray-900 dark:text-white">My Downloads</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1 font-medium">Access and manage your library of downloaded PDFs.</p>
            </div>
            
            {{-- Simple Filter/Search Bar --}}
            <div class="relative w-full md:w-80">
                <input type="text" placeholder="Search downloads..." 
                       class="w-full px-6 py-4 rounded-2xl bg-white dark:bg-gray-900 border-none shadow-sm focus:ring-2 ring-blue-500 outline-none transition dark:text-gray-200">
                <svg class="absolute right-5 top-4 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
        </div>

        {{-- Main Downloads Card --}}
        <div class="bg-white dark:bg-gray-900 rounded-[3rem] border dark:border-gray-800 shadow-sm overflow-hidden">
            <div class="overflow-x-auto no-scrollbar">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50/50 dark:bg-gray-800/50 border-b dark:border-gray-800">
                            <th class="px-8 py-5 text-xs font-black uppercase tracking-widest text-gray-400">Book Details</th>
                            <th class="px-8 py-5 text-xs font-black uppercase tracking-widest text-gray-400">Date</th>
                            <th class="px-8 py-5 text-xs font-black uppercase tracking-widest text-gray-400">Format</th>
                            <th class="px-8 py-5 text-xs font-black uppercase tracking-widest text-gray-400">Status</th>
                            <th class="px-8 py-5 text-xs font-black uppercase tracking-widest text-gray-400 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y dark:divide-gray-800">
                        {{-- @forelse($downloads as $download) --}}
                        <tr class="group hover:bg-gray-50/50 dark:hover:bg-gray-800/20 transition-colors">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-16 rounded-lg bg-gray-100 dark:bg-gray-800 overflow-hidden shrink-0 shadow-sm">
                                        <img src="" class="w-full h-full object-cover" alt="Cover">
                                    </div>
                                    <div>
                                        <p class="font-black text-gray-900 dark:text-gray-100 leading-tight"></p>
                                        <p class="text-xs text-gray-500 font-bold mt-1"></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <span class="text-sm font-bold text-gray-600 dark:text-gray-400"></span>
                            </td>
                            <td class="px-8 py-6">
                                <span class="px-3 py-1 rounded-lg bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 text-[10px] font-black uppercase">PDF</span>
                            </td>
                            <td class="px-8 py-6">
                                <span class="flex items-center gap-1.5 text-xs font-bold text-green-600 dark:text-green-400">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                                    Available
                                </span>
                            </td>
                            <td class="px-8 py-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button class="p-3 rounded-xl bg-blue-50 dark:bg-blue-900/20 text-blue-600 hover:bg-blue-600 hover:text-white transition shadow-sm">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                    </button>
                                    <button class="p-3 rounded-xl hover:bg-red-50 dark:hover:bg-red-900/10 text-gray-400 hover:text-red-500 transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        {{-- @empty --}}
                        <tr>
                            <td colspan="5" class="px-8 py-20 text-center">
                                <div class="flex flex-col items-center opacity-40">
                                    <svg class="w-16 h-16 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                    <p class="font-bold">You haven't downloaded any books yet.</p>
                                    <a href="/dashboard" class="mt-4 text-blue-600 hover:underline">Browse the Library</a>
                                </div>
                            </td>
                        </tr>
                        {{-- @endforelse --}}
                    </tbody>
                </table>
            </div>
            
            {{-- Pagination Footer --}}
            <div class="px-8 py-6 bg-gray-50/50 dark:bg-gray-800/50 border-t dark:border-gray-800 flex justify-between items-center">
                <p class="text-xs font-bold text-gray-500"></p>
                <div class="flex gap-2">
                    <button class="px-4 py-2 rounded-xl bg-white dark:bg-gray-900 border dark:border-gray-700 text-xs font-bold disabled:opacity-50" disabled>Previous</button>
                    <button class="px-4 py-2 rounded-xl bg-white dark:bg-gray-900 border dark:border-gray-700 text-xs font-bold">Next</button>
                </div>
            </div>
        </div>
    </main>
@endsection