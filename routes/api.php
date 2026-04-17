<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Project;

Route::get('/projects', function () {
    return response()->json(Project::all());
});
