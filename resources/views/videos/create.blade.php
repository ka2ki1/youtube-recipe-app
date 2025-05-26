@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="py-6">
            <h2 class="text-xl font-semibold leading-tight text-gray-800 mb-6">
                動画の投稿
            </h2>

            {{-- ここから “外枠” --}}
            <div class="bg-white p-6 rounded-lg shadow-md">

                {{-- エラー表示 --}}
                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 text-red-700 border border-red-300 rounded">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>※ {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- フォーム本体 --}}
                <form method="POST" action="{{ route('videos.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-sm font-bold mb-1 text-gray-700">タイトル</label>
                        <input type="text" name="title" value="{{ old('title') }}"
                               class="w-full border-gray-300 rounded p-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-bold mb-1 text-gray-700">説明</label>
                        <textarea name="description" rows="4"
                                  class="w-full border-gray-300 rounded p-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">{{ old('description') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-bold mb-1 text-gray-700">YouTube URL</label>
                        <input type="text" name="youtube_url" value="{{ old('youtube_url') }}"
                               class="w-full border-gray-300 rounded p-2 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                    </div>

                    <div class="mb-4">
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="is_public" value="1" checked
                                   class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-400">
                            <span class="ml-2 text-gray-700">公開する</span>
                        </label>
                    </div>

                    <button type="submit"
    class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-6 rounded-lg shadow-md transition duration-200">
    投稿する
</button>
                </form>
            </div>
            {{-- ここまで “外枠” --}}
        </div>
    </div>
@endsection
