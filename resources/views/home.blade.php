@extends('layouts.master')


@section('blog_posts')

    @foreach($posts as $post)
        <div class="card">
            @if($post->image)
                <div class="post-image mb-4">
                    <img src="{{ asset($post->image) }}" alt="{{ $post->title }}" style="max-width: 100%; height: auto; rounded: 8px;">
                </div>
            @endif

            <span class="badge" style="color: #6366f1; font-weight: bold; text-transform: uppercase; font-size: 0.8rem;">{{ $post->category }}</span>
            <h2>{{ $post->title }}</h2>
            
            <div class="date">Posted on {{ $post->created_at->format('F d, Y') }} by Shamim</div>
            
            <p>{{ Str::limit($post->content, 150) }}</p>
            
            <a href="#" class="btn">Read More</a>
        </div>
    @endforeach

@endsection