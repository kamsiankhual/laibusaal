@extends('layouts.profilelayouts.index')

@section('content-area')
    {{-- Main Delete Account Card --}}
    <div class="bg-white dark:bg-gray-900 rounded-[3rem] border dark:border-gray-800 shadow-sm overflow-hidden">
        
        {{-- Card Header: User Context --}}
        <div class="p-8 sm:p-10 border-b dark:border-gray-800 flex flex-col sm:flex-row items-center justify-between gap-6 bg-red-50/30 dark:bg-red-900/10">
            <div class="flex items-center gap-6">
                <div class="relative">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=dc2626&color=fff" 
                         class="w-20 h-20 rounded-full border-4 border-white dark:border-gray-800 shadow-lg object-cover" 
                         alt="{{ $user->name }}">
                </div>
                <div>
                    <h3 class="text-2xl font-black text-red-600 dark:text-red-500">Delete Account</h3>
                    <p class="text-sm text-gray-500">Permanently remove your data from LaiBuSaal</p>
                </div>
            </div>
        </div>

        {{-- Card Body --}}
        <div class="p-8 sm:p-10 space-y-8">
            {{-- Warning Explanation --}}
            <div class="p-6 rounded-[2rem] bg-red-50 dark:bg-red-900/20 border border-red-100 dark:border-red-900/30">
                <div class="flex gap-4">
                    <span class="text-xl">⚠️</span>
                    <div class="text-sm text-red-800 dark:text-red-400">
                        <p class="font-black uppercase tracking-tight mb-2">This action is irreversible</p>
                        <p class="mb-2">Once your account is deleted, all of your resources and data will be permanently removed. This includes:</p>
                        <ul class="list-disc ml-5 space-y-1 opacity-90">
                            <li>Your personal book library and downloads.</li>
                            <li>Saved bookmarks and reading progress.</li>
                            <li>Active Pro Subscription status (no refunds).</li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Deletion Trigger Section --}}
            <div class="pt-6 border-t dark:border-gray-800 flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="text-left">
                    <p class="text-xs font-black uppercase tracking-widest text-gray-400">Account Identity</p>
                    <p class="text-sm font-bold text-gray-700 dark:text-gray-300">{{ $user->email }}</p>
                </div>

                {{-- Vanilla JS trigger for the Modal --}}
                <button type="button" 
                        onclick="toggleDeleteModal()"
                        class="bg-red-600 text-white px-10 py-4 rounded-2xl font-black text-sm shadow-xl shadow-red-500/30 hover:bg-red-700 transition transform active:scale-95">
                    Delete My Account
                </button>
            </div>
        </div>
    </div>

    {{-- DELETE CONFIRMATION MODAL (Vanilla JS Version) --}}
    <div id="delete-modal" class="{{ $errors->userDeletion->isNotEmpty() ? '' : 'hidden' }} fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity bg-gray-950/80 backdrop-blur-sm" onclick="toggleDeleteModal()"></div>

            <div class="inline-block px-8 py-10 overflow-hidden text-left align-bottom transition-all transform bg-white dark:bg-gray-900 rounded-[3rem] shadow-2xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border dark:border-gray-800 relative z-10">
                <form method="post" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')

                    <div class="text-center">
                        <div class="w-16 h-16 bg-red-100 dark:bg-red-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </div>
                        <h2 class="text-2xl font-black text-gray-900 dark:text-gray-100">Verify Deletion</h2>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                            Are you sure you want to delete your account? Please enter your password to confirm.
                        </p>
                    </div>

                    <div class="mt-6">
                        <label for="password" class="sr-only">Password</label>
                        <input type="password" id="password" name="password" 
                               class="w-full px-6 py-4 rounded-2xl bg-gray-50 dark:bg-gray-800 border-none focus:ring-2 ring-red-500 outline-none font-bold text-gray-700 dark:text-gray-200"
                               placeholder="Confirm your password">
                    </div>

                    <div class="mt-8 flex flex-col sm:flex-row gap-3">
                        <button type="button" onclick="toggleDeleteModal()" 
                                class="flex-1 px-6 py-4 rounded-2xl font-black text-sm text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800 transition">
                            Cancel
                        </button>
                        <button type="submit" 
                                class="flex-1 bg-red-600 text-white px-6 py-4 rounded-2xl font-black text-sm shadow-lg shadow-red-500/20 hover:bg-red-700 transition">
                            Final Delete
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleDeleteModal() {
            const modal = document.getElementById('delete-modal');
            modal.classList.toggle('hidden');
        }
    </script>
@endsection