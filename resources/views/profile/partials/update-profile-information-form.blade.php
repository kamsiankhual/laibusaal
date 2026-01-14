<div class="bg-white dark:bg-gray-900 p-8 rounded-[2.5rem] border dark:border-gray-800 shadow-sm">
    <section>
        <header>
            <h2 class="text-lg font-bold text-gray-900 dark:text-gray-100">
                {{ __('Profile Information') }}
            </h2>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                {{ __("Update your account's profile information and email address.") }}
            </p>
        </header>

        <form id="send-verification" method="post" action="{{ route('verification.send') }}">
            @csrf
        </form>

        <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
            @csrf
            @method('patch')

            <div>
                <label for="name" class="block font-bold text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-2">{{ __('Name') }}</label>
                <input id="name" name="name" type="text" 
                       class="w-full px-5 py-3 rounded-2xl bg-gray-50 dark:bg-gray-800 border-none focus:ring-2 ring-blue-500 outline-none transition dark:text-gray-300" 
                       value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
                @if($errors->get('name'))
                    <p class="text-xs text-red-500 mt-2">{{ $errors->first('name') }}</p>
                @endif
            </div>

            <div>
                <label for="email" class="block font-bold text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-2">{{ __('Email') }}</label>
                <input id="email" name="email" type="email" 
                       class="w-full px-5 py-3 rounded-2xl bg-gray-50 dark:bg-gray-800 border-none focus:ring-2 ring-blue-500 outline-none transition dark:text-gray-300" 
                       value="{{ old('email', $user->email) }}" required autocomplete="username">
                @if($errors->get('email'))
                    <p class="text-xs text-red-500 mt-2">{{ $errors->first('email') }}</p>
                @endif
            </div>

            <div class="flex items-center gap-4">
                <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-2xl font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-500/20 uppercase text-xs tracking-widest">
                    {{ __('Save') }}
                </button>

                @if (session('status') === 'profile-updated')
                    <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-gray-600 dark:text-gray-400">{{ __('Saved.') }}</p>
                @endif
            </div>
        </form>
    </section>
</div>