<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Worker;
use App\Models\Position;

class WorkerController extends Controller 
{
    public function index() 
    {
        $workers = Worker::all(["id", "worker_code", "worker_name", "birthday", "phone_number", "salary", "position_id"]);
        return view("worker/index", ["workers" => $workers]);
    }

    public function add() 
    {
        $positions = Position::all(["id", "position_name"]);
        return view("worker/form", ["positions" => $positions]);
    }

    public function update(string $id) 
    {
        $worker = Worker::find($id);
        $positions = Position::all(["id", "position_name"]);
        return view("worker/form", ["worker" => $worker, "positions" => $positions]);
    }

    public function save(Request $request) 
    {
        if (isset($request->id)) { 
            $worker = Worker::find($request->id);
        } else {
            $worker = new Worker(); 
        }

        $worker->worker_code = $request->worker_code;
        $worker->worker_name = $request->worker_name;
        $worker->birthday = $request->birthday;
        $worker->phone_number = $request->phone_number;
        $worker->salary = $request->salary;
        $worker->position_id = $request->position;

        $worker->save();

        return redirect("/worker");
    }

    public function delete(Request $request) 
    {
        if ($request->method() == "POST") {
            Worker::find($request->id)->delete();
            return redirect("/worker");
        } else {
            $worker = Worker::find($request->id);
            return view("worker/delete", ["worker" => $worker]);
        }
    }
}
