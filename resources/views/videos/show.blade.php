@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="py-6">
            <h2 class="text-xl font-semibold leading-tight text-gray-800 mb-6">
                動画の詳細
            </h2>

            <div class="mb-6">
                {{-- YouTube埋め込み --}}
                <iframe width="560" height="315"
                        src="https://www.youtube.com/embed/{{ \Str::after($video->youtube_url, 'v=') }}"
                        frameborder="0"
                        allowfullscreen
                        class="w-full max-w-xl aspect-video">
                </iframe>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-bold mb-1">タイトル</label>
                <div class="p-2 border rounded bg-gray-100">{{ $video->title }}</div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-bold mb-1">説明</label>
                <div class="p-2 border rounded bg-gray-100">{{ $video->description }}</div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-bold mb-1">YouTube URL</label>
                <div class="p-2 border rounded bg-gray-100">{{ $video->youtube_url }}</div>
            </div>


            <div class="mb-4">
                <label class="block text-sm font-bold mb-1">公開状態</label>
                <div class="p-2 border rounded bg-gray-100">
                    {{ $video->is_public ? '公開' : '非公開' }}
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-bold mb-1">投稿日時</label>
                <div class="p-2 border rounded bg-gray-100">
                    {{ $video->created_at->format('Y年m月d日 H:i') }}
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-bold mb-1">カテゴリー</label>
                <div class="p-2 border rounded bg-gray-100 inline-block">
                    {{ $video->category->name ?? '未分類' }}
                </div>
            </div>

            <a href="{{ route('videos.index') }}" class="inline-block mt-4 text-blue-600 hover:underline">
                ← 一覧に戻る
            </a>
        </div>
    </div>
@endsection
