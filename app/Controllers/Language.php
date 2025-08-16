<?php

namespace App\Controllers;
use Config\LanguageList;

class Language extends BaseController
{
    public function switch($lang = 'en')
    {
        $languages = new LanguageList();

        if ($languages->exists($lang)) {
            session()->set('lang', $lang);
        }

        return redirect()->back();
    }
}
