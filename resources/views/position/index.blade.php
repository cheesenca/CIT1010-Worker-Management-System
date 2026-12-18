@extends('layouts.app')
@section('title', 'Position')
@section('content')

<div class="container-fluid px-4">
    <div class="card mb-4">
        <div class="card-header">
            <i class="lni lni-briefcase"></i>
            Position Data
        </div>
        
        <div class="card-body">
            <table id="datatablesSimple">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Division</th>
                        <th>Start Date</th>
                        <th colspan="2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($positions as $position)
                        <tr>
                            <td>{{ $position->position_code }}</td>
                            <td>{{ $position->position_name }}</td>
                            <td>{{ $position->position_status }}</td>
                            <td>{{ $position->division->division_name }}</td>
                            <td>{{ $position->start_date }}</td>
                            <td>
                                <a href="/position/update/{{ $position->id }}" class="btn btn-primary">Edit</a>
                                <form action="/position/delete/{{ $position->id }}" method="post" class="d-inline form-delete" data-detail="{{ json_encode(['Position Code' => $position->position_code, 'Position Name' => $position->position_name, 'Position Status' => $position->position_status, 'Division' => $position->division->division_name, 'Start Date' => $position->start_date]) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
                
@endsection
