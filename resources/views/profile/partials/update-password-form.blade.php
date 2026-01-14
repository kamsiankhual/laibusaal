<div class="bg-white dark:bg-gray-900 p-8 rounded-[2.5rem] border dark:border-gray-800 shadow-sm mt-8">
    <section>
        <header>
            <h2 class="text-lg font-bold text-gray-900 dark:text-gray-100">
                {{ __('Update Password') }}
            </h2>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                {{ __('Ensure your account is using a long, random password to stay secure.') }}
            </p>
        </header>

        <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
            @csrf
            @method('put')

            <div>
                <label for="update_password_current_password" class="block font-bold text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-2">{{ __('Current Password') }}</label>
                <input id="update_password_current_password" name="current_password" type="password" class="w-full px-5 py-3 rounded-2xl bg-gray-50 dark:bg-gray-800 border-none focus:ring-2 ring-blue-500 outline-none transition dark:text-gray-300" autocomplete="current-password">
                @if($errors->updatePassword->get('current_password'))
                    <p class="text-xs text-red-500 mt-2">{{ $errors->updatePassword->first('current_password') }}</p>
                @endif
            </div>

            <div>
                <label for="update_password_password" class="block font-bold text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-2">{{ __('New Password') }}</label>
                <input id="update_password_password" name="password" type="password" class="w-full px-5 py-3 rounded-2xl bg-gray-50 dark:bg-gray-800 border-none focus:ring-2 ring-blue-500 outline-none transition dark:text-gray-300" autocomplete="new-password">
                @if($errors->updatePassword->get('password'))
                    <p class="text-xs text-red-500 mt-2">{{ $errors->updatePassword->first('password') }}</p>
                @endif
            </div>

            <div>
                <label for="update_password_password_confirmation" class="block font-bold text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-2">{{ __('Confirm Password') }}</label>
                <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="w-full px-5 py-3 rounded-2xl bg-gray-50 dark:bg-gray-800 border-none focus:ring-2 ring-blue-500 outline-none transition dark:text-gray-300" autocomplete="new-password">
            </div>

            <div class="flex items-center gap-4">
                <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-2xl font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-500/20 uppercase text-xs tracking-widest">
                    {{ __('Save') }}
                </button>

                @if (session('status') === 'password-updated')
                    <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-gray-600 dark:text-gray-400">{{ __('Saved.') }}</p>
                @endif
            </div>
        </form>
    </section>
</div>