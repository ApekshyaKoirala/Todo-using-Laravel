<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Task;


class TaskController extends Controller
{
   public function editTask(Task $task, Request $request){
    if(Auth::user()->id!==$task['user_id']){
return redirect('/');
        }
       $incomingFields=$request->validate([
    'task'=>'required',
    
]);
$incomingFields['task']=strip_tags($incomingFields['task']);
$task->update($incomingFields);
return redirect('/');
   }
    public function showEditScreen(Task $task) {
        if (Auth::user()->id !== $task['user_id']) {
            return redirect('/');
        }

        return view('edit-task', ['task' => $task]);
    }
    public function deleteTask(Task $task){
        if(Auth::user()->id===$task['user_id']){
            $task->delete();
        }
        return redirect('/');
    }

    public function index(Request $request){
    $incomingFields=$request->validate([
       'task'=>'required',
      

    ]);
   $incomingFields['task']=strip_tags($incomingFields['task']);
      
       $incomingFields['user_id']=Auth::id();
       Task::create($incomingFields);

       return redirect('/');


    }
    public function display(Request $request){
        $showForm=$request->query('showForm')==1;
        $tasks=[];
        if(Auth::check()){
            $tasks=Task::where('user_id',Auth::id())->get();
        }
        return view('home',[
            'showForm'=>$showForm,
             'tasks'=>$tasks
    ]);
    }

}
