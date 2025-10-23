<?php

namespace Packages\ShaunSocial\Chatbot\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Packages\ShaunSocial\Core\Traits\HasCacheQueryFields;
use Packages\ShaunSocial\Core\Traits\HasTranslations;

class ChatbotProvider extends Model
{
    use HasCacheQueryFields, HasTranslations;

    protected $cacheQueryFields = [
        'key',
        'id'
    ];

    protected $fillable = [
        'name',
        'description',
        'key',
        'class',
        'config',
        'is_default'
    ];

    protected $translatable = [
        'description',
    ];

    protected $casts = [
        'is_default' => 'boolean'
    ];

    public function getClass()
    {
        return app($this->class);
    }

    public function getConfig()
    {
        if ($this->config) {
            return json_decode($this->config,true);
        }

        return [];
    }

    public static function getDefault()
    {
        return Cache::rememberForever('chatbot_provider_default', function () {
            return self::where('is_default', true)->first();
        });
    }

    public function clearCache()
    {
        Cache::forget('chatbot_provider_default');
    }

    protected static function booted()
    {
        parent::booted();

        static::deleting(function ($provider) {
            Cache::forget('chatbot_provider_default');
        });

        static::saved(function ($provider) {
            Cache::forget('chatbot_provider_default');
        });
    }
}
