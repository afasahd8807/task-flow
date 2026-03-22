<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Registers all 7 RESTful routes for the Task resource:
|
|  GET    /tasks              → index   (list all)
|  GET    /tasks/create       → create  (show form)
|  POST   /tasks              → store   (save new)
|  GET    /tasks/{task}       → show    (view one)
|  GET    /tasks/{task}/edit  → edit    (show form)
|  PUT    /tasks/{task}       → update  (save changes)
|  DELETE /tasks/{task}       → destroy (delete)
|
*/

Route::get('/', fn () => redirect()->route('tasks.index'));

Route::resource('tasks', TaskController::class);
