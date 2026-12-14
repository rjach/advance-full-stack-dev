<x-layouts.app title="Register">
    <h1>Register</h1>

    <form action="{{ route('register.submit') }}" method="POST">
        @csrf
        <x-form-input name="name" label="Name" />
        <x-form-input name="email" label="Email" type="email" />
        <x-form-input name="password" label="Password" type="password" value="" />
        <x-form-input name="password_confirmation" label="Confirm Password" type="password" value="" />
        <button type="submit" class="btn">Register</button>
        <a href="{{ route('login') }}">Already registered? Log in</a>
    </form>
</x-layouts.app>
