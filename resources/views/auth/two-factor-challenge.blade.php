@extends('layouts.app')

@section('title', 'Two-Factor Authentication')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div>
            <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                Two-Factor Authentication
            </h2>
            <p class="mt-2 text-center text-sm text-gray-600">
                Please enter the code from your authenticator app.
            </p>
        </div>
        
        <form class="mt-8 space-y-6" method="POST" action="{{ route('two-factor.login') }}">
            @csrf
            
            @if ($errors->any())
                <div class="rounded-md bg-red-50 p-4">
                    <div class="text-sm text-red-700">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <div>
                <label for="code" class="block text-sm font-medium text-gray-700">Authentication Code</label>
                <div class="mt-1">
                    <input id="code" name="code" type="text" autocomplete="one-time-code" required
                           class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                           placeholder="Enter 6-digit code">
                </div>
            </div>

            <div>
                <button type="submit"
                        class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Verify
                </button>
            </div>

            <div class="mt-6 text-center">
                <form method="POST" action="{{ route('two-factor.login') }}">
                    @csrf
                    <input type="hidden" name="recovery_code" value="true">
                    <button type="submit" class="text-blue-600 hover:text-blue-500 text-sm">
                        Use a recovery code
                    </button>
                </form>
            </div>
        </form>
    </div>
</div>
@endsection
