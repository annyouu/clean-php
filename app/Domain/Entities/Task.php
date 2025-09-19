<?php
namespace App\Domain\Entities;

class Task {
    // 初期化処理
    public function __construct(
        public string $title,
        public ?int $id = null
    ) {}
}

?>