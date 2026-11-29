<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * タスク一覧取得
     */
    public function index()
    {
        $tasks = Task::all();

        return response()->json(['data'=>$tasks], 200);
    }

    /**
     * 新規タスクを作成
     */
    public function store(Request $request)
    {
        $validated = $request -> validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
        ]);

        $data = array_merge ($validated, [
            'user_id' =>1,
            'status' => 'pending',
        ]);

        $task = Task::create($data);

        // レスポンスを返す（TaskResourceで整形）
        return (new TaskResource($task))
            ->additional(['message' => 'タスクを作成しました'])
            ->response()
            ->setStatusCode(201);
    }

    /**
     * タスク詳細を表示
     */
    public function show(string $id)
    {
        $task = Task::find($id);
        if (!$task) {
            return response()->json(['message' => 'タスクが見つかりません'],404);
            }

        return response()->json(['data' => $task], 200);
    }

    /**
     * タスクを更新
     */
    public function update(Request $request, string $id)
    {
        $task = Task::find($id);

        if(!$task) {
            return response()->json(['message' => 'タスクが見つかりません'],404);
        }

        $validated = $request -> validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in_progress,completed',
            'due_date' => 'nullable|date',
        ]);

        $task -> update($validated);

        response()->json(['message' => 'タスクを更新しました', 'data' => $task], 200);
    }

    /**
     * タスクを削除
     */
    public function destroy(string $id)
    {
        $task = Task::find($id);

        if (!$task) {
            return response()->json ([
                'message' => 'タスクが見つかりません'
            ], 404);
        }

        $task->delete();

        return response()->json(null, 204);
    }
}
