<div class="bg-red-50 dark:bg-red-900/10 p-8 rounded-[2.5rem] border border-red-100 dark:border-red-900/20 mt-8">
    <section class="space-y-6">
        <header>
            <h2 class="text-lg font-bold text-red-600 dark:text-red-500">
                {{ __('Delete Account') }}
            </h2>
            <p class="mt-1 text-sm text-red-600/70 dark:text-red-400/70">
                {{ __('Once your account is deleted, all of its resources and data will be permanently deleted.') }}
            </p>
        </header>

        <button type="button" x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
                class="bg-red-600 text-white px-8 py-3 rounded-2xl font-bold hover:bg-red-700 transition shadow-lg shadow-red-500/20 uppercase text-xs tracking-widest">
            {{ __('Delete Account') }}
        </button>

        <div x-data="{ show: false }" x-show="show" x-on:open-modal.window="if ($event.detail === 'confirm-user-deletion') show = true" x-on:close.stop="show = false"
             class="fixed inset-0 z-50 overflow-y-auto px-4 py-6 flex items-center justify-center" style="display: none;">
            
            <div class="fixed inset-0 transition-all transform" x-on:click="show = false">
                <div class="absolute inset-0 bg-gray-950/80 backdrop-blur-sm"></div>
            </div>

            <div class="bg-white dark:bg-gray-900 rounded-[2.5rem] overflow-hidden shadow-2xl transform transition-all sm:w-full sm:max-w-lg p-8 z-50 border dark:border-gray-800">
                <form method="post" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')

                    <h2 class="text-xl font-black text-gray-900 dark:text-gray-100">{{ __('Are you absolutely sure?') }}</h2>
                    <p class="mt-3 text-sm text-gray-500 dark:text-gray-400">{{ __('Please enter your password to confirm you would like to permanently delete your account.') }}</p>
                    
                    <div class="mt-6">
                        <input id="password" name="password" type="password" class="w-full px-5 py-3 rounded-2xl bg-gray-50 dark:bg-gray-800 border-none focus:ring-2 ring-red-500 outline-none transition" placeholder="Enter Password">
                        @if($errors->userDeletion->get('password'))
                            <p class="text-xs text-red-500 mt-2">{{ $errors->userDeletion->first('password') }}</p>
                        @endif
                    </div>

                    <div class="mt-8 flex justify-end gap-3">
                        <button type="button" x-on:click="show = false" class="px-6 py-3 rounded-2xl font-bold text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800 transition uppercase text-xs tracking-widest">{{ __('Cancel') }}</button>
                        <button type="submit" class="bg-red-600 text-white px-6 py-3 rounded-2xl font-bold hover:bg-red-700 transition shadow-lg uppercase text-xs tracking-widest">{{ __('Delete Permanently') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>