@extends('layouts.profilelayouts.index')

@section('content-area')
    {{-- Main Profile Card --}}
    <div class="bg-white dark:bg-gray-900 rounded-[3rem] border dark:border-gray-800 shadow-sm overflow-hidden">
        
        {{-- Card Header: Avatar & Quick Actions --}}
        <div class="p-8 sm:p-10 border-b dark:border-gray-800 flex flex-col sm:flex-row items-center justify-between gap-6 bg-gray-50/50 dark:bg-gray-800/30">
            <div class="flex items-center gap-6">
                <div class="relative group">
                    {{-- Profile Image with Hover Overlay --}}
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=2563eb&color=fff" 
                         class="w-24 h-24 rounded-full border-4 border-white dark:border-gray-800 shadow-xl object-cover" 
                         alt="{{ $user->name }}">
                    
                    <label for="avatar-upload" class="absolute inset-0 flex items-center justify-center bg-black/40 text-white rounded-full opacity-0 group-hover:opacity-100 cursor-pointer transition-opacity text-[10px] font-bold uppercase">
                        Update
                    </label>
                </div>
                <div>
                    <h3 class="text-2xl font-black">{{ $user->name }}</h3>
                    <p class="text-sm text-gray-500">Member since {{ $user->created_at->format('d M Y') }}</p>
                </div>
            </div>

            <div class="flex gap-3">
                <button type="button" onclick="document.getElementById('avatar-upload').click()" class="px-6 py-2.5 bg-gray-100 dark:bg-gray-800 rounded-xl text-xs font-bold hover:bg-gray-200 dark:hover:bg-gray-700 transition">
                    Upload Photo
                </button>
            </div>
        </div>

        {{-- Card Body: Information Form --}}
        <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="p-8 sm:p-10 space-y-8">
            @csrf
            @method('patch')

            {{-- Hidden File Input --}}
            <input type="file" id="avatar-upload" name="avatar" class="hidden" accept="image/*">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                {{-- Full Name Input --}}
                <div class="space-y-2">
                    <label for="name" class="text-xs font-black uppercase tracking-widest text-gray-400 ml-1">Full Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="w-full px-6 py-4 rounded-2xl bg-gray-50 dark:bg-gray-800 border-none focus:ring-2 ring-blue-500 outline-none font-bold text-gray-700 dark:text-gray-200">
                </div>

                {{-- Email Address (Locked) --}}
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <label class="text-xs font-black uppercase tracking-widest text-gray-400 ml-1">Email Address</label>
                        <span class="text-[10px] text-red-400 flex items-center gap-1">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
                            Locked
                        </span>
                    </div>
                    <input type="email" name="email" value="{{ $user->email }}" readonly 
                           class="w-full px-6 py-4 rounded-2xl bg-gray-200 dark:bg-gray-950 border-none cursor-not-allowed opacity-60 text-gray-500 font-medium outline-none">
                </div>

            </div>

            {{-- Bio / About Me --}}
            <div class="space-y-2">
                <label for="bio" class="text-xs font-black uppercase tracking-widest text-gray-400 ml-1">About Me</label>
                <textarea id="bio" name="bio" rows="3" class="w-full px-6 py-4 rounded-2xl bg-gray-50 dark:bg-gray-800 border-none focus:ring-2 ring-blue-500 outline-none font-medium text-gray-700 dark:text-gray-200">{{ old('bio', $user->bio ?? 'Avid reader and Technology enthusiast.') }}</textarea>
            </div>

            {{-- Action Buttons --}}
            <div class="pt-6 border-t dark:border-gray-800 flex justify-end">
                <button type="submit" class="bg-blue-600 text-white px-10 py-4 rounded-2xl font-black text-sm shadow-xl shadow-blue-500/30 hover:bg-blue-700 transition transform active:scale-95">Save Profile Changes</button>
            </div>
        </form>
    </div>
@endsection