@extends('layouts.app')

@section('title', 'Admin sign in')

@section('content')
    <div class="form-card form-card--narrow">
        <h1>Admin sign in</h1>
        <form method="POST" action="{{ route('login') }}" class="form-stack">
            @csrf
            <label>Email<input type="email" name="email" value="{{ old('email') }}" required autocomplete="email"></label>
            <label>Password<input type="password" name="password" required autocomplete="current-password"></label>
            <label class="checkbox"><input type="checkbox" name="remember" value="1"> Remember me</label>
            @error('email')<p class="field-error">{{ $message }}</p>@enderror
            <button class="button" type="submit">Sign in</button>
        </form>
    </div>
@endsection
