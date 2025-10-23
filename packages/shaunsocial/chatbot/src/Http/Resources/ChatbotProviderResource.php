<?php


namespace Packages\ShaunSocial\Chatbot\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ChatbotProviderResource extends JsonResource
{
    public function toArray($request)
    {        
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->getTranslatedAttributeValue('description'),
        ];
    }
}
