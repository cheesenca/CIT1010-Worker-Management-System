<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Position;
use App\Models\Division;

class PositionController extends Controller 
{
    public function index() 
    {
        $positions = Position::all(["id", "position_code", "position_name", "position_status", "start_date", "division_id"]);
        return view("position/index", ["positions" => $positions]);
    }

    public function add() 
    {
        $divisions = Division::all(["id", "division_name"]);
        return view("position/form", ["divisions" => $divisions]);
    }

    public function update(string $id) 
    {
        $position = Position::find($id);
        $divisions = Division::all(["id", "division_name"]);
        return view("position/form", ["position" => $position, "divisions" => $divisions]);
    }

    public function save(Request $request) 
    {
        if (isset($request->id)) { 
            $position = Position::find($request->id);
        } else {
            $position = new Position(); 
        }

        $position->position_code = $request->position_code;
        $position->position_name = $request->position_name;
        $position->position_status = $request->position_status;
        $position->start_date = $request->start_date;
        $position->division_id = $request->division;

        $position->save();
        
        return redirect("/position");
    }

    public function delete(Request $request) 
    {
        if ($request->method() == "POST") {
            Position::find($request->id)->delete();
            return redirect("/position");
        } else {
            $Position = Position::find($request->id);
            return view("position/delete", ["position" => $Position]);
        }
    }
}
