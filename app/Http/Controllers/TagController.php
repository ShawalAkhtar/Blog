<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::all();
        return view('tags.view', compact('tags'));
    }
    public function add_tag()
    {
        return view('tags.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        $tag = new Tag();
        $tag->name = $request->name;
        $tag->save();

        return redirect()->route('tags.view')->with('success', 'tag added successfully.');;
    }

    public function update(Request $request, Tag $tag)
    {
        $request->validate([
            'name' => 'required'
        ]);

        $tag->name = $request->name;
        $tag->save();

        return redirect()->route('tags.view')->with('success', 'tag updated successfully.');
    }
    public function destroy(Tag $tag)
    {
        $tag->delete();
        return redirect()->route('tags.view')->with('success', 'tag deleted successfully.');
    }

    public function edit(Tag $tag)
    {
        return view('tags.edit', compact('tag'));
    }
}
