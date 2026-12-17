<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Services\BlogService;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(BlogService $blogService)
    {
        $blogs = $blogService->get_blogs_paginated(12);
        return view('front.blogs.index', compact('blogs'));
    }

    public function getMoreBlogs(Int $last_blog_id, Int $limit, BlogService $blogService)
    {
        $blogs = $blogService->get_blogs($last_blog_id, $limit);

        if($blogs->count() > 0)
        {
            return response()->json([
                'message' => __('response.get-more-blogs-success'),
                'content' => view('components.blogs-list', compact('blogs'))->render(),
                'length' => $blogs->count() >= $limit ? $limit : $blogs->count(),
                'last_blog_id' => $blogs->last()?->id
            ]);
        }
        else
        {
            return response()->json([
                'errors' => ['data' => [__('response.no-blogs')]]
            ], 404);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Blog $blog)
    {
        abort_if(!$blog->is_published, 404);

        $locale          = app()->getLocale();
        $currentKeywords = array_filter(array_map('trim', explode(',', $blog->keywords ?? '')));

        $relatedBlogs = collect();

        if (!empty($currentKeywords)) {
            $relatedBlogs = Blog::withTranslation()
                ->where('is_published', true)
                ->where('id', '!=', $blog->id)
                ->whereHas('translations', function ($q) use ($currentKeywords, $locale) {
                    $q->where('locale', $locale)
                      ->where(function ($inner) use ($currentKeywords) {
                          foreach (array_slice($currentKeywords, 0, 5) as $keyword) {
                              $inner->orWhere('keywords', 'like', '%' . $keyword . '%');
                          }
                      });
                })
                ->latest()
                ->limit(3)
                ->get();
        }

        // Fall back to latest published blogs if fewer than 3 keyword matches
        if ($relatedBlogs->count() < 3) {
            $excludeIds = $relatedBlogs->pluck('id')->push($blog->id)->toArray();
            $fallback   = Blog::withTranslation()
                ->where('is_published', true)
                ->whereNotIn('id', $excludeIds)
                ->latest()
                ->limit(3 - $relatedBlogs->count())
                ->get();
            $relatedBlogs = $relatedBlogs->merge($fallback);
        }

        return view('front.blogs.show', compact('blog', 'relatedBlogs'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
