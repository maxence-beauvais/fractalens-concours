<x-layout.app>
    <x-slot name="title">Welcome</x-slot>
    <div class="flex items-center justify-center w-full transition-opacity opacity-100 duration-750 lg:grow starting:opacity-0">
        <main class="flex max-w-[335px] w-full flex-col-reverse lg:max-w-4xl lg:flex-row">
            <div class="lg:w-1/2">
                <h1 class="text-2xl font-bold mb-4">Welcome to the Fractalens Concours</h1>
                <p class="text-lg">Welcome {{ auth()->user()->name }} !</p>
                <p class="text-lg">You are now logged in.</p>
                <p class="text-lg">You can now access your dashboard.</p>
                <p class="text-lg">Happy coding!</p>
            </div>
            <div class="lg:w-1/2">
                <img src="{{ Vite::asset('resources/images/fractalens-concours.png') }}" alt="App Screenshot" class="w-full h-auto">
            </div>
        </main>
    </div>
</x-layout.app>
