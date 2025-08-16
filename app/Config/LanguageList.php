<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class LanguageList extends BaseConfig
{
    public $available = [
        'en' => [
            'name' => 'English',
            'dir'  => 'ltr',
            'flag' => '🇺🇸',
            'code' => 'en',
        ],
        'ar' => [
            'name' => 'العربية',
            'dir'  => 'rtl',
            'flag' => '🇸🇦',
            'code' => 'ar',
        ],
        'es' => [
            'name' => 'Español',
            'dir'  => 'ltr',
            'flag' => '🇪🇸',
            'code' => 'es',
        ],
        // Add more languages here...
    ];

    public function get($code)
    {
        return $this->available[$code] ?? null;
    }

    public function all()
    {
        return $this->available;
    }

    public function exists($code)
    {
        return array_key_exists($code, $this->available);
    }
}