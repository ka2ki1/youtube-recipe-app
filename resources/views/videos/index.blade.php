@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-4">動画一覧</h1>

     {{-- ここにカテゴリー一覧表示を入れる --}}
     <div class="mb-6">
        <span class="font-semibold mr-2">カテゴリー:</span>
        <a href="{{ route('videos.index') }}"
           class="inline-block px-3 py-1 border border-gray-400 rounded-full text-sm mr-2 mb-2
                  {{ request('category_id') ? 'bg-white text-gray-600' : 'bg-blue-500 text-white' }}">
            すべて
        </a>
        @foreach ($categories as $category)
            <a href="{{ route('videos.index', ['category_id' => $category->id]) }}"
               class="inline-block px-3 py-1 border border-gray-400 rounded-full text-sm mr-2 mb-2
                      {{ request('category_id') == $category->id ? 'bg-blue-500 text-white' : 'bg-white text-gray-600' }}">
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    <div class="mb-6">
        <a href="{{ route('videos.create') }}"
        class="inline-block border-2 border-emerald-600 text-emerald-600 font-semibold text-lg py-3 px-6 rounded hover:bg-emerald-600 hover:text-white transition duration-200">
        ➕ 動画を投稿する
        </a>
    </div>
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($videos->count())
        @foreach($videos as $video)
        <div class="mb-8 border-b-2 border-gray-300 pb-4">
                <h2 class="text-xl font-semibold">{{ $video->title }}</h2>
                <p class="text-gray-700">{{ $video->description }}</p>

                <div class="mt-4">
                    <iframe
                        width="560"
                        height="315"
                        src="{{ convertToEmbedUrl($video->youtube_url) }}"
                        frameborder="0"
                        allowfullscreen>
                    </iframe>
                </div>

                 <!-- 👇 詳細ページへのリンク追加 -->
                 <div class="mb-2">
                    <a href="{{ route('videos.show', $video->id) }}" class="text-blue-500 hover:underline">
                        詳細を見る
                    </a>
                </div>

                <!-- 編集・削除ボタン -->
                <div class="mt-4 flex items-center space-x-4">
                    <a href="{{ route('videos.edit', $video->id) }}"
                       class="inline-block bg-yellow-400 hover:bg-yellow-500 text-black font-semibold py-1 px-3 rounded">
                        編集
                    </a>

                    <form method="POST" action="{{ route('videos.destroy', $video->id) }}"
                          onsubmit="return confirm('本当に削除しますか？');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
        class="text-red-600 border border-red-600 hover:bg-red-600 hover:text-white font-semibold py-2 px-4 rounded transition duration-200">
    削除
</button>
                    </form>
                </div>
                <!-- ✅ ここに「お気に入り」ボタン -->
<form method="POST" action="{{ route('videos.like', $video->id) }}" class="mt-2">
    @csrf
    <button type="submit"
        class="bg-pink-500 hover:bg-pink-600 text-white font-semibold py-1 px-4 rounded">
        {{ auth()->user()->likedVideos()->where('video_id', $video->id)->exists() ? 'お気に入り解除' : 'お気に入り' }}
    </button>
</form>
            </div>
        @endforeach
    @else
        <p>動画がまだ投稿されていません。</p>
    @endif

    <div class="mt-6">
        {{ $videos->links() }}
    </div>
</div>
@endsection
