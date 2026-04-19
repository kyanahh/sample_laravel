<?php

namespace App\Http\Controllers;

use App\Models\ToDo;
use Illuminate\Http\Request;

class ToDoController extends Controller
{
    //
    public function showTodo(){

        $todos = ToDo::where('user_id', session('user')->id)->get();

        return view('todo', compact('todos'));
    }

    public function addTodo(Request $request){
        ToDo::create([
            'user_id' => session('user')->id,
            'task' => $request->todo
        ]);

        return back()->with('success', 'Task added successfully');
    }

    public function updateTodo(Request $request, $id){

        $todo = ToDo::where('id', $id)
        ->where('user_id', session('user')->id)
        ->first();

        if(!$todo){
            return back()->with('error', 'Unable to update task');
        }

        $todo->update([
            'task' => $request->task
        ]);

        return back()->with('success', 'Task updated successfully');
    }

    public function deleteTodo($id){
        $todo = ToDo::where('id', $id)
        ->where('user_id', session('user')->id)
        ->first();

        if(!$todo){
            return back()->with('error', 'Unable to delete record');
        }

        $todo->delete();

        return back()->with('success', 'Task deleted successfully');
    }


}
