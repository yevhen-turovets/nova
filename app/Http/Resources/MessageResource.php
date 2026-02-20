<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'content' => $this->content,
            'created_at' => $this->created_at,
            'file_name' => $this->file_size,
            'file_path' => $this->file_path,
            'file_size' => $this->file_size,
            'order_id' => $this->order_id,
            'customer_id' => $this->customer_id,
            'seller_id' => $this->seller_id,
            'brand_id' => $this->brand_id,
            'brand' => $this->brand ? [
                'name' => $this->brand->business_name,
                'logo' => $this->brand->logo_small,
                'admin' => $this->brand->admin
            ] : null,
            'seller' => $this->seller ? array_merge(
                $this->seller->toArray(),
                ['user' => $this->seller->user ? $this->seller->user->toArray() : null]
            ) : null,
            'customer' => $this->customer,
            'order' => $this->order,
            'sent_from_id' => $this->sent_from_id,
            'sent_from_user' => $this->sentFromUser
        ];
    }
}
