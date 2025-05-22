@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="py-6">
            <h2 class="text-xl font-semibold leading-tight text-gray-800 mb-6">
                動画の編集
            </h2>

            <form method="POST" action="{{ route('videos.update', $video->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block text-sm font-bold mb-1">タイトル</label>
                    <input type="text" name="title" value="{{ old('title', $video->title) }}" class="w-full border rounded p-2">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-bold mb-1">説明</label>
                    <textarea name="description" rows="4" class="w-full border rounded p-2">{{ old('description', $video->description) }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-bold mb-1">YouTube URL</label>
                    <input type="text" name="youtube_url" value="{{ old('youtube_url', $video->youtube_url) }}" class="w-full border rounded p-2">
                </div>

                <div class="mb-4">
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="is_public" value="1" {{ old('is_public', $video->is_public) ? 'checked' : '' }}>
                        <span class="ml-2">公開する</span>
                    </label>
                </div>

                <button type="submit" class="bg-blue-500 text-white py-2 px-4 rounded">更新する</button>
            </form>
        </div>
    </div>
@endsection
