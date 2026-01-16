<x-layout>
    <h1 class="my-10 text-center text-4xl font-medium">Sign in to your account</h1>
    <x-card class="py-8 px-16">
        <form action="{{ route('auth.store') }}" method="POST">
            @csrf
            <div class="mb-8">
                <x-label for="email" :required="true">E-mail</x-label>
                <x-text-input name="email" id="email" />
            </div>
            <div class="mb-8">
                <x-label for="password" :required="true">Password</x-label>
                <x-text-input name="password" id="password" type="password" />
            </div>

            <div class="mb-8 flex justify-between">
                <div>
                    <div class=" flex items-center gap-2">
                        <input type="checkbox" name="remember" id="remember" class="rounded-sm border border-slate-400">
                        <label for="remember">Remeber me</label>
                    </div>
                </div>
                <div><a href="#" class="text-indigo-700 hover:underline">Forgot password</a></div>
            </div>

            <x-button class="w-full bg-green-50 ">Login</x-button>
        </form>
    </x-card>
</x-layout>
