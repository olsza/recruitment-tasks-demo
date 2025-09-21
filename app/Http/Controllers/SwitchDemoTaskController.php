<?php

namespace App\Http\Controllers;

use App\Livewire\DemoTask1;
use App\Livewire\DemoTask2;
use App\Livewire\DemoTask3;

class SwitchDemoTaskController extends Controller
{
    public function index(int $task)
    {
        $tasks = [
            1 => DemoTask1::class,
            2 => DemoTask2::class,
            3 => DemoTask3::class,
        ];

        if (array_key_exists($task, $tasks)) {
            $component = $tasks[$task];
            return view('task', ['component' => $component]);
        }

        return abort(404, 'Task not found');
    }
}
