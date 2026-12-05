<x-app-layout>
    
    <div class="py-4">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8 flex flex-col gap-4">
                <h1 class="text-2xl">{{ $post->title }}</h1>

                {{-- User Avatar --}}
                <div class="flex gap-4">
                    @if ($post->user->image)
                        <img src="{{ $post->user->imageUrl() }}" alt="{{ $post->user->name }}" class="w-12 h-12 rounded-full">
                    @else
                        <img src="{{ asset('img/dummy-avatar.png') }}" alt="avatar-pic" class="w-12 h-12 rounded-full">    
                    @endif
                </div>

                <div>
                    <div class="flex gap-2">
                        <h3>{{ $post->user->name }}</h3>
                        &middot;
                        <a href="#" class="text-emerald-600">Follow</a>
                    </div>
                    <div class="flex gap-2 text-sm text-gray-500">
                        {{ $post->readTime() }} min read
                        &middot;
                        {{ $post->created_at->format('M d, Y') }}
                    </div>
                </div>
                {{-- User Avatar --}}


                {{-- Clap Section --}}
                    <x-clap-button />
                {{-- Clap Section --}}


                {{-- Content Section --}}
                <div class="flex flex-col gap-4">
                    <img src="{{ $post->imageUrl() }}" alt="{{ $post->title }}" class="w-full">
                    <div>{{ $post->content }}</div>
                </div>
                {{-- Content Section --}}


                {{-- Category Section --}}
                    <div>
                        <span class="px-4 py-2 bg-gray-200 rounded-lg">{{ $post->category->name }}</span>
                    </div>
                {{-- Category Section --}}


                {{-- Clap Section --}}
                    <x-clap-button />
                {{-- Clap Section --}}


            </div>
        </div>
    </div>
</x-app-layout>
