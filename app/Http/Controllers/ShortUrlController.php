<?php

namespace App\Http\Controllers;

use App\Models\ShortUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShortUrlController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->hasRole('Admin')) {
            $urls = ShortUrl::where('company_id','!=',$user->company_id)->get();
        } elseif ($user->hasRole('Member')) {
            $urls = ShortUrl::where('created_by','!=',$user->id)->get();
        } else {
            abort(403);
        }

        return view('short_urls.index', compact('urls'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', ShortUrl::class);
    }
}
