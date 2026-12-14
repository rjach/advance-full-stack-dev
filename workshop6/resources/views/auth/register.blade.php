<x-layouts.app title="Register">
    <div class="mx-auto w-full max-w-md rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-8">
        <h1 class="mb-6 text-center text-2xl font-semibold text-gray-900">Register</h1>

        <form action="{{ route('register.submit') }}" method="POST">
            @csrf
            <div class="space-y-5">
                <x-form-input name="name" label="Name" />
                <x-form-input name="email" label="Email" type="email" />
                <x-form-input name="password" label="Password" type="password" value="" />
                <x-form-input name="password_confirmation" label="Confirm Password" type="password" value="" />
            </div>
            <button type="submit" class="mt-6 w-full inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Register</button>
            <p class="mt-4 text-center text-sm">
                <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">Already registered? Log in</a>
            </p>
        </form>
    </div>
</x-layouts.app>
