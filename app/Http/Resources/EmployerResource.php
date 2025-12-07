<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EmployerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            "full_name" => $this->full_name,
            "about" => $this->about,
            "street_address" => $this->street_address,
            "city" => $this->city,
            "country" => $this->country,
            "company_name" => $this->company_name,
            "role" => $this->role,
            "business_name" => $this->business_name,
            "website_address" => $this->website_address,
            "image" => $this->profile_image,
            "identity" => $this->identity,
            "phone" => $this->phone,
            "gender" => $this->gender
        ];
    }
}
