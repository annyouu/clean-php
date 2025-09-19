<?php
namespace App\Domain\Repositories;

use App\Domain\Entities\Task;

interface TaskRepositoryInterface {
    public function save(Task $task): Task;
}

?>