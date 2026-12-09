@props(['user' , 'size' => 'w-12 h-12'])

@if ($user->image)
    <img src="{{ $user->imageUrl() }}" alt="{{ $user->name }}" class="{{ $size }} rounded-full">
@else
    <img src="{{ asset('img/dummy-avatar.png') }}" alt="avatar-pic" class="{{ $size }} rounded-full">    
@endif