@extends('layouts.profilelayouts.index')

@section('content-area')
    {{-- Main Security Card --}}
    <div class="bg-white dark:bg-gray-900 rounded-[3rem] border dark:border-gray-800 shadow-sm overflow-hidden">
        
        {{-- Card Header --}}
        <div class="p-8 sm:p-10 border-b dark:border-gray-800 flex flex-col sm:flex-row items-center justify-between gap-6 bg-gray-50/50 dark:bg-gray-800/30">
            <div class="flex items-center gap-6">
                <div class="w-16 h-16 rounded-2xl bg-blue-600 flex items-center justify-center text-white shadow-lg">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-2xl font-black">Login Security</h3>
                    <p class="text-sm text-gray-500">Update your password to keep your account safe</p>
                </div>
            </div>
        </div>

        {{-- Card Body --}}
        <form method="post" action="{{ route('password.update') }}" class="p-8 sm:p-10 space-y-8">
            @csrf
            @method('put')

            {{-- Security Tip Box --}}
            <div class="p-6 rounded-[2rem] bg-amber-50 dark:bg-amber-900/10 border border-amber-100 dark:border-amber-900/20">
                <div class="flex gap-4">
                    <span class="text-xl text-amber-600">💡</span>
                    <div class="text-sm text-amber-800 dark:text-amber-400">
                        <p class="font-bold mb-1">Strong Password Requirements:</p>
                        <ul class="list-disc ml-4 space-y-0.5 opacity-80">
                            <li>Minimum 8 characters</li>
                            <li>Include at least one special character</li>
                            <li>Avoid using your name or email</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                {{-- Current Password --}}
                <div class="space-y-2">
                    <label for="current_password" class="text-xs font-black uppercase tracking-widest text-gray-400 ml-1">Current Password</label>
                    <input type="password" id="current_password" name="current_password" class="w-full px-6 py-4 rounded-2xl bg-gray-50 dark:bg-gray-800 border-none focus:ring-2 ring-blue-500 outline-none font-bold text-gray-700 dark:text-gray-200">
                </div>

                {{-- Horizontal Divider --}}
                <div class="border-t dark:border-gray-800 my-2"></div>

                {{-- New Password Grid --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    {{-- New Password --}}
                    <div class="space-y-2">
                        <label for="password" class="text-xs font-black uppercase tracking-widest text-gray-400 ml-1">New Password</label>
                        <input type="password" id="password" name="password" 
                            class="w-full px-6 py-4 rounded-2xl bg-gray-50 dark:bg-gray-800 border-none focus:ring-2 ring-blue-500 outline-none font-bold text-gray-700 dark:text-gray-200"
                            placeholder="Min. 8 chars">
                    </div>

                    {{-- Confirm Password --}}
                    <div class="space-y-2">
                        <label for="password_confirmation" class="text-xs font-black uppercase tracking-widest text-gray-400 ml-1">Confirm New Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" 
                            class="w-full px-6 py-4 rounded-2xl bg-gray-50 dark:bg-gray-800 border-none focus:ring-2 ring-blue-500 outline-none font-bold text-gray-700 dark:text-gray-200"
                            placeholder="Repeat password">
                    </div>
                </div>
            </div>

            {{-- Footer / Action --}}
            <div class="pt-6 border-t dark:border-gray-800 flex justify-end">
                <button type="submit" class="bg-blue-600 text-white px-10 py-4 rounded-2xl font-black text-sm shadow-xl shadow-blue-500/30 hover:bg-blue-700 transition transform active:scale-95">Update Password</button>
            </div>
        </form>
    </div>
@endsection