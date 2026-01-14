@extends('layouts.profilelayouts.index')

@section('content-area')
    {{-- Main Subscription Card --}}
    <div class="bg-white dark:bg-gray-900 rounded-[3rem] border dark:border-gray-800 shadow-sm overflow-hidden">
        
        {{-- Card Header --}}
        <div class="p-8 sm:p-10 border-b dark:border-gray-800 flex flex-col sm:flex-row items-center justify-between gap-6 bg-gray-50/50 dark:bg-gray-800/30">
            <div class="flex items-center gap-6">
                <div class="w-16 h-16 rounded-2xl bg-blue-600 flex items-center justify-center text-white shadow-lg">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-2xl font-black">Billing & Plans</h3>
                    <p class="text-sm text-gray-500">Manage your subscription and premium access</p>
                </div>
            </div>
            <div class="flex gap-3">
                <button class="px-5 py-2.5 bg-gray-100 dark:bg-gray-800 rounded-xl text-xs font-bold hover:bg-gray-200 dark:hover:bg-gray-700 transition">
                    Billing History
                </button>
            </div>
        </div>

        {{-- Card Body --}}
        <div class="p-8 sm:p-10 space-y-10">
            
            {{-- Current Status Row --}}
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between p-6 rounded-[2rem] bg-blue-50 dark:bg-blue-900/10 border border-blue-100 dark:border-blue-900/20">
                <div class="mb-4 md:mb-0">
                    <span class="text-[10px] font-black uppercase tracking-widest text-blue-600 dark:text-blue-400">Current Status</span>
                    <h4 class="text-2xl font-black text-blue-900 dark:text-blue-200 mt-1">
                        {{ $user->is_pro ? 'Pro Scholar' : 'Free Explorer' }}
                    </h4>
                    <p class="text-sm text-blue-600/70 dark:text-blue-400/70">
                        {{ $user->is_pro ? 'Renews on Feb 12, 2026' : 'Limited to 2 downloads/mo' }}
                    </p>
                </div>
                <div class="text-left md:text-right">
                    @if($user->is_pro)
                        <p class="text-2xl font-black text-blue-900 dark:text-blue-200">$12.00<span class="text-sm font-normal">/mo</span></p>
                        <button class="text-xs font-bold text-red-500 hover:underline mt-1">Cancel Plan</button>
                    @else
                        <p class="text-2xl font-black text-blue-900 dark:text-blue-200">$0.00</p>
                        <span class="text-xs font-bold text-gray-400 uppercase">Standard Catalog</span>
                    @endif
                </div>
            </div>

            {{-- Plan Selection Grid --}}
            <div class="space-y-6">
                <h4 class="text-xs font-black uppercase tracking-widest text-gray-400 ml-1">Change Your Plan</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    {{-- Free Plan Card --}}
                    <div class="p-6 rounded-[2rem] border-2 {{ !$user->is_pro ? 'border-blue-600 bg-blue-50/50 dark:bg-blue-900/10' : 'border-gray-100 dark:border-gray-800' }} transition-all">
                        <div class="flex justify-between items-start mb-4">
                            <h5 class="font-black text-lg">Free Explorer</h5>
                            <span class="text-xs font-bold text-gray-400">$0/mo</span>
                        </div>
                        <ul class="text-sm space-y-3 text-gray-500 dark:text-gray-400 mb-6">
                            <li class="flex items-center gap-2">✓ 2 PDF Downloads / mo</li>
                            <li class="flex items-center gap-2">✓ Standard Catalog Access</li>
                            <li class="flex items-center gap-2 opacity-30">✗ Early Access Books</li>
                        </ul>
                        @if(!$user->is_pro)
                            <button disabled class="w-full py-3 rounded-xl bg-gray-100 dark:bg-gray-800 text-xs font-bold text-gray-400 cursor-not-allowed uppercase">Current Plan</button>
                        @else
                            <button class="w-full py-3 rounded-xl border-2 border-gray-200 dark:border-gray-700 text-xs font-bold hover:bg-gray-100 dark:hover:bg-gray-800 transition uppercase">Downgrade</button>
                        @endif
                    </div>

                    {{-- Pro Plan Card --}}
                    <div class="p-6 rounded-[2rem] border-2 {{ $user->is_pro ? 'border-blue-600 bg-blue-50/50 dark:bg-blue-900/10' : 'border-gray-100 dark:border-gray-800' }} relative overflow-hidden group">
                        @if(!$user->is_pro)
                            <div class="absolute top-0 right-0 bg-blue-600 text-white px-4 py-1 rounded-bl-xl text-[10px] font-black uppercase tracking-tighter">Recommended</div>
                        @endif
                        <div class="flex justify-between items-start mb-4">
                            <h5 class="font-black text-lg">Pro Scholar</h5>
                            <span class="text-xs font-bold text-blue-600">$12/mo</span>
                        </div>
                        <ul class="text-sm space-y-3 text-gray-500 dark:text-gray-400 mb-6">
                            <li class="flex items-center gap-2 font-bold text-blue-600">✓ Unlimited PDF Downloads</li>
                            <li class="flex items-center gap-2">✓ Early Access to New Books</li>
                            <li class="flex items-center gap-2">✓ Ad-free Experience</li>
                        </ul>
                        @if($user->is_pro)
                            <button class="w-full py-3 rounded-xl bg-blue-600 text-white text-xs font-bold shadow-lg shadow-blue-500/20 uppercase">Manage via Stripe</button>
                        @else
                            <button class="w-full py-3 rounded-xl bg-blue-600 text-white text-xs font-bold shadow-lg shadow-blue-500/30 hover:bg-blue-700 transition transform group-hover:scale-[1.02] uppercase">Upgrade Now</button>
                        @endif
                    </div>

                </div>
            </div>

            {{-- Payment Method Section --}}
            <div class="pt-8 border-t dark:border-gray-800">
                <div class="flex items-center justify-between bg-gray-50/50 dark:bg-gray-800/20 p-5 rounded-2xl">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-8 bg-white dark:bg-gray-800 border dark:border-gray-700 rounded-lg flex items-center justify-center font-bold text-[10px] tracking-tighter shadow-sm text-blue-600">
                            VISA
                        </div>
                        <div>
                            <p class="text-sm font-bold">Visa ending in 4242</p>
                            <p class="text-[10px] text-gray-500 uppercase font-black">Expires 12/28</p>
                        </div>
                    </div>
                    <button class="text-xs font-bold text-blue-600 hover:underline">Change Card</button>
                </div>
            </div>
        </div>
    </div>
@endsection