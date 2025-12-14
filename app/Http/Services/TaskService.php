<?php

namespace App\Http\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TaskService
{
    public function storeTask(array $data)
    {
        return DB::table('tasks')->insert([
            'title'       => $data['title'],
            'description' => $data['desc'],
            'image'       => $data['image'] ?? null,
        ]);
    }

    public function updateTask(array $data, $id)
    {
        return DB::table('tasks')->where('id', $id)->update([
            'title'       => $data['title'],
            'description' => $data['desc'],
            'image'       => $data['image'] ?? null,
        ]);
    }

    public function deleteTask($id)
    {
        return DB::table('tasks')->where('id', $id)->delete();
    }
}
