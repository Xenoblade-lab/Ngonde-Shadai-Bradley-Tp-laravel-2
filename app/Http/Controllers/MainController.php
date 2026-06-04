<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;

class MainController extends Controller
{
    /** Route : GET / — nom : home — Vue : public/index.blade.php */
    public function index()
    {
        $articles = Post::with(['category', 'user'])
            ->withCount('comments')
            ->limit(3)
            ->orderByDesc('id')
            ->get();

        $categories = Category::limit(5)->get();

        $postsCount = Post::count();
        $categoriesCount = Category::count();
        $commentsCount = Comment::count();

        return view('public.index', compact(
            'articles',
            'categories',
            'postsCount',
            'categoriesCount',
            'commentsCount'
        ));
    }

    /** Route : GET /articles — nom : articles.index */
    public function articles()
    {
        $articles = Post::with(['category', 'user'])
            ->withCount('comments')
            ->limit(10)
            ->orderByDesc('id')
            ->get();

        $categories = Category::withCount('posts')->get();

        $postsCount = Post::count();
        $categoriesCount = Category::count();

        return view('public.articles', compact(
            'articles',
            'categories',
            'postsCount',
            'categoriesCount'
        ));
    }

    /**
     * Route : GET /articles/{slug} — nom : articles.show
     */
    public function article(string $slug)
    {
        return view('public.article', compact('slug'));
    }

    /** Route : GET /categories — nom : categories.index */
    public function categories()
    {
        $categories = Category::withCount('posts')->get();

        return view('public.categories', compact('categories'));
    }

    /** Route : GET /about — nom : about */
    public function about()
    {
        $postsCount = Post::count();
        $categoriesCount = Category::count();
        $commentsCount = Comment::count();
        $usersCount = User::count();
        $users = User::withCount('posts')->get();

        return view('public.about', compact(
            'postsCount',
            'categoriesCount',
            'commentsCount',
            'usersCount',
            'users'
        ));
    }
}
