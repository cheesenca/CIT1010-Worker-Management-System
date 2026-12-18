@extends('layouts.app')
@section('title', 'Worker')
@section('content')

<div class="container-fluid px-4">
    <div class="card mb-4">
        <div class="card-header">
            <i class="lni lni-user"></i>
            Worker Data
        </div>

        <div class="card-body">
            <table id="datatablesSimple">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Birthday</th>
                        <th>Phone Number</th>
                        <th>Salary</th>
                        <th>Job</th>
                        <th colspan="2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($workers as $worker)
                        <tr>
                            <td>{{ $worker->worker_code }}</td>
                            <td>{{ $worker->worker_name }}</td>
                            <td>{{ $worker->birthday }}</td>
                            <td>{{ $worker->phone_number }}</td>
                            <td>{{ $worker->salary }}</td>
                            <td>{{ $worker->position->position_name }}</td>
                            <td>
                                <a href="/worker/update/{{ $worker->id }}" class="btn btn-primary">Edit</a>
                                <form action="/worker/delete/{{ $worker->id }}" method="post" class="d-inline form-delete" data-detail="{{ json_encode(['Worker Code' => $worker->worker_code, 'Worker Name' => $worker->worker_name, 'Birthday' => $worker->birthday, 'Phone Number' => $worker->phone_number, 'Salary' => $worker->salary, 'Job' => $worker->position->position_name]) }}">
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
