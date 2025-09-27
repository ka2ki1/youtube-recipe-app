<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Video;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\VideoRequest;



class VideoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $categoryId = $request->input('category_id'); // クエリパラメータから category_id を取得

        $query = Video::query();

        // カテゴリIDが指定されていれば絞り込む
        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $videos = $query->latest()->paginate(5); // 新着順にページネーション

        $categories = Category::all(); // カテゴリ一覧取得（フィルター表示用）

        return view('videos.index', compact('categories', 'videos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();

        return view('videos.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(VideoRequest $request)
    {
        // dd('store method');

        //動画レコード作成
        $video = new Video();
        $video->user_id = Auth::id();
        $video->title = $request->title;
        $video->description = $request->description;
        $video->category_id = $request->category_id; // ← 追加
        $video->youtube_url = $request->youtube_url;
        $video->save();

        return redirect()->route('videos.index')->with('success','動画を投稿しました！');
    }

    /**
     * Display the specified resource.
     */
    public function show(Video $video)

    {
        return view('videos.show',compact('video'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Video $video)
    {
        $categories = Category::all(); // カテゴリ一覧を取得
        return view('videos.edit', compact('video', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(VideoRequest $request, Video $video)
    {

        $video->update([
            'title' => $request->title,
            'description' => $request->description,
            'youtube_url' => $request->youtube_url,
            'is_public' => $request->boolean('is_public'),
        ]);

        return redirect()->route('videos.index')->with('success','動画を更新しました。');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Video $video)
    {
        $video->delete();
        return redirect()->route('videos.index')->with('success', '動画を削除しました');
    }
}
