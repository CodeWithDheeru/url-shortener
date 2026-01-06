<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Url;
use Illuminate\Support\Facades\Session;

class UrlShortener extends Controller
{
    //
    function show(){
        $urls = Url::all();
        return view('url-shortener', ['urls'=>$urls]);
    }

    function create(Request $request){
        $validate = $request->validate([
            'original_url'=>'required|string|max:255|unique:urls',
            'short_url'=>'required|string|max:255'
        ]);

        $urls = Url::create([
            'original_url'=>$request->original_url,
            'short_url'=>$request->short_url
        ]);
        if($urls){
            Session::flash('success', 'Short Url Created');
            return redirect('url-shortener');
            // return redirect('url-shortener')->with('success', 'Short Url Created'); //this is similar than above 2 lines for flashing a message.
        }else{
            Session::flash('error', 'Short Url not Created');
            return redirect('url-shortener');
            // return redirect('url-shortener')->with('error', 'Short Url not Created'); //this is similar than above 2 lines for flashing a message.
        }
    }
}
