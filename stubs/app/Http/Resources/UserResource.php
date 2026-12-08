<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $user = [
            'id' => $this->id,
            'email' => $this->email,
            //'email_verified_at' => $this->email_verified_at,
            'profile' => [
                'name' => $this->profile?->name,
                'lastname' => $this->profile?->lastname,
                'birthdate' => $this->profile?->birthdate,
            ],
            'created_at' => $this->created_at,
        ];

        if($this->token){
            $user['token'] = $this->token;
        }

        return $user;
    }
}