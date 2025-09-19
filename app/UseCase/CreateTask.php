<?php

namespace App\UseCase;

use App\Domain\Entities\Task;
use App\Domain\Repositories\TaskRepositoryInterface;

class CreateTask {
    public function __construct(private TaskRepositoryInterface $repository) {}

    public function execute(string $title): Task {
        $task = new Task($title);
        return $this->repository->save($task);
    }
}
?>