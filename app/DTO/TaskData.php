<?php

namespace App\DTO;

class TaskData
{
    public function __construct(
        public string $title,
        public ?string $description = null,
    ) {}

    public static function fromRequest($request): self
    {
        return new self(
            title: $request->title,
            description: $request->description,
        );
    }
}
