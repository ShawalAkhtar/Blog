<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::with('category')->get();
        return view('articles.view', compact('articles'));
    }
    public function add_article()
    {
        $categories = Category::all();
        $tags = Tag::all();
        return view('articles.create', compact('categories', 'tags'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'body' => 'required',
        ]);

        $article = new Article();
        $article->title = $request->title;
        $article->body = $request->body;
        // 2. Handle the File Upload
        if ($request->hasFile('image')) {
            // This stores the image in 'storage/app/public/articles' 
            // and returns the unique path name.
            $path = $request->file('image')->store('articles', 'public');

            // Save the path string to the database column
            $article->image = $path;
        }
        $article->user_id = Auth::id();
        $article->category_id = $request->category_id;
        $article->save();
        // Attach tags to the pivot table
        if ($request->has('tags')) {
            $article->tags()->attach($request->tags);
        }

        return redirect()->route('articles.view')->with('success', 'article added successfully.');
    }

    public function update(Request $request, Article $article)
    {
        $request->validate([
            'name' => 'required'
        ]);

        $article->name = $request->name;
        $article->save();

        return redirect()->route('articles.view')->with('success', 'article updated successfully.');
    }
    public function destroy(Article $article)
    {
        $article->delete();
        return redirect()->route('articles.view')->with('success', 'article deleted successfully.');
    }

    public function edit(Article $article)
    {
        return view('articles.edit', compact('article'));
    }
}
