<x-app-layout>
    
    <div class="py-4">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8 flex flex-col gap-4">
                <h1 class="text-2xl">{{ $post->title }}</h1>

                {{-- User Avatar --}}
                <div class="flex gap-4">
                    <x-user-avatar :user="$post->user" />
                </div>

                <div>
                    <x-follow-ctr :user="$post->user" class="flex gap-2">
                        <a href="{{ route('profile.show', $post->user) }}" class="hover:underline">{{ $post->user->name }}</a>
                        &middot;
                        <button
                            x-text="following ? 'Unfollow' : 'Follow'" 
                            :class="following ? 'text-red-600' : 'text-emerald-600'"
                            @click="follow()">
                        </button>
                    </x-follow-ctr>
                    
                    <div class="flex gap-2 text-sm text-gray-500">
                        {{ $post->readTime() }} min read
                        &middot;
                        {{ $post->created_at->format('M d, Y') }}
                    </div>
                </div>
                {{-- User Avatar --}}


                {{-- Clap Section --}}
                    <x-clap-button :post="$post" />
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
                    <x-clap-button :post="$post" />
                {{-- Clap Section --}}


            </div>
        </div>
    </div>
</x-app-layout>
