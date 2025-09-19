<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\UseCase\CreateTask;

class TaskController extends Controller
{
    /**
     * タスク作成
     */
    public function store(Request $request, CreateTask $useCase)
    {
        try {
            // バリデーション
            $request->validate([
                'title' => 'required|string|max:255',
            ]);

            // UseCase でタスク作成
            $task = $useCase->execute($request->input('title'));

            return response()->json([
                'message' => 'Taskの作成に成功',
                'task' => $task,
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            // バリデーションエラー
            return response()->json([
                'message' => 'バリデーションエラー',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            // その他のエラー
            return response()->json([
                'message' => 'タスク作成中にエラーが発生しました',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
