<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Category;
use Artesaos\SEOTools\Facades\SEOTools;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
       
        $blogs = Blog::with('user', 'category')->where(['is_published'=>1])->orderBy('created_at', 'DESC')->paginate(6);
        $categories = Category::all();
        
        return view('blogs.index',compact('blogs', 'categories'));
    }

    public function show(Blog $blog, $slug)
    {   
        $blog = Blog::where(['slug' => $slug, 'is_published' => 1])->firstOrFail();
        $category = Category::where('id', $blog->category_id)->first();
        $categories = Category::all();
        $blogs = Blog::with('user')->where(['is_published'=>1])->orderBy('created_at', 'DESC')->paginate(6);
        
        return view('blogs.show', compact('blog', 'blogs', 'category', 'categories'));
    }
    
    public function category($slug)
    {

        $category = Category::where('slug', $slug)->first();
        $categories = Category::all();
        $blogs = Blog::where('category_id', $category->id)->get();

        return view('blogs.category',compact('blogs', 'categories', 'category'));
    }
}
