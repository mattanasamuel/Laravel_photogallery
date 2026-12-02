<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\AlbumCategories;
use App\Models\AlbumCategory;
use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GalleryController extends Controller
{
    public function index(){
        //DB::enableQueryLog();
        //$albums = Album::latest()->paginate(50);
        $albums = Album::with('categories')->latest()->paginate(50); //eagerloading delle categorie
        //dd(DB::getQueryLog());
        return view('public.albums')->with('albums', $albums);
    }

    public function showAlbumImages(Album $album){
        //dd($album);
        return view('public.images', [
            'images'=> Photo::where('album_id', $album->id)->get(),
            'album' => $album
        ]);
    }

    public function showAlbumByCategory(AlbumCategories $category){
        $categoryName = $category->category_name; //scope esterno
        $albums = Album::with('categories') //scope interno
            ->whereHas('categories', function($query) use ($categoryName) { //use serve per passare tra scopes
            $query->where('category_name', $categoryName);
        })->get();

        return view('public.albums')->with([
            'albums'=> $albums,
            'selected_category' => $category
        ]);
    }
}
