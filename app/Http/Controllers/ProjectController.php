<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProjectController extends Controller
{
    //
    public function index()
    {
        $project = Project::all();
    return view ('page.project', compact ('project'));


    public function show($id)


    $project = Project::findOrFail($id);

    return view ('page.project-detail', compact('project'));
}
}
