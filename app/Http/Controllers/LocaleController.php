<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LocaleController

{
    public function changePost(Request $request)
{
    $locale = $request->input('locale');

    // Validate if the locale is either 'en' or 'mm'
    if (in_array($locale, ['en', 'mm'])) {
        // Store the selected locale in the session (for both guests and authenticated users)
        Session::put('locale', $locale);

        // Set the locale globally for the app
        App::setLocale($locale);
    }

    // Redirect back to the previous page (or any other page you prefer)
    return redirect()->back();
}


}
