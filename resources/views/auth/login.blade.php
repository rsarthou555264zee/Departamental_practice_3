@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <h2>Administrator Login</h2>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li><strong>{{ $error }}</strong></li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('login.attempt') }}" method="POST">
        @csrf

        <p>
            <label for="login">Email or Username</label><br>
            <input type="text" id="login" name="login" value="{{ old('login') }}" required autofocus>
        </p>

        <p>
            <label for="password">Password</label><br>
            <input type="password" id="password" name="password" required>
        </p>

        <p>
            <label>
                <input type="checkbox" name="remember" value="1"> Remember me
            </label>
        </p>

        <p>
            <button type="submit">Log In</button>
        </p>
    </form>
@endsection
