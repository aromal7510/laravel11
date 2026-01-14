<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;   // ✅ ADD THIS


class TaskController extends Controller
{
    public function index() {
        $tasks = Task::all();
        return view('tasks', compact('tasks'));
    }

    public function store(Request $request) {
        Task::create([
            'title' => $request->title
        ]);
        return redirect('/');
    }

    public function destroy($id) {
        Task::destroy($id);
        return redirect('/');
    }
}

