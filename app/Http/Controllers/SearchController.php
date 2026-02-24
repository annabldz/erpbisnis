<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function __invoke(Request $request): View
    {
        $q = $request->string('q')->toString();
        $items = collect();
        $contacts = collect();

        if ($q) {
            $items = Item::where('name', 'like', "%{$q}%")
                ->orWhere('sku', 'like', "%{$q}%")
                ->limit(10)
                ->get();

            $contacts = Contact::where('name', 'like', "%{$q}%")
                ->orWhere('email', 'like', "%{$q}%")
                ->limit(10)
                ->get();
        }

        return view('search', compact('q', 'items', 'contacts'));
    }
}
