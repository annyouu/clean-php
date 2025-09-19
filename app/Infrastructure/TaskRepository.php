<?php
namespace App\Infrastructure\Repositories;

use App\Domain\Entities\Task;
use App\Domain\Repositories\TaskRepositoryInterface;
use Illuminate\Support\Facades\DB;

class TaskRepository implements TaskRepositoryInterface {
    public function save(Task $task): Task {
        $id = DB::table('tasks')->insertGetId([
            'title' => $task->title,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return new Task($task->title, $id);
    }
}

?>