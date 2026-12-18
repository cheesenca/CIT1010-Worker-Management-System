@extends('layouts.app')
@section('title', 'Position')
@section('content')

<div class="container-fluid px-4">
    <div class="card mb-4">
        <div class="card-header">
            <i class="lni lni-briefcase"></i>
            Add New Position Data
        </div>
        
        <div class="card-body">
            <form action="/position/save" method="post">
                @csrf
                @if (!empty($position?->id))
                    <input type="hidden" name="id" value="{{ $position->id }}"/>
                @endif
                
                <div class="mb-3">
                    <label for="position_code" class="form-label">Code</label>
                    <input type="text" name="position_code" class="form-control" placeholder="Enter The Position Code"
                    value="{{ isset($position) ? $position?->position_code : old('position_code') }}" required/>
                </div>

                <div class="mb-3">
                    <label for="position_name" class="form-label">Name</label>
                    <input type="text" name="position_name" class="form-control" placeholder="Enter The Position Name"
                    value="{{ isset($position) ? $position?->position_name : old('position_name') }}" required/>
                </div>
                    
                <div class="mb-3">
                    <label for="position_status" class="form-label">Status</label>
                    <input type="text" name="position_status" class="form-control" placeholder="Enter The Position Status"
                    value="{{ isset($position) ? $position?->position_status : old('position_status') }}" required/>
                </div>

                <div class="mb-3">
                    <label for="start_date" class="form-label">Start Date</label>
                    <input type="date" name="start_date" class="form-control"
                    value="{{ isset($position) ? $position?->start_date : old('start_date') }}" required/>
                </div>

                <div class="mb-3">
                    <label for="division" class="form-label">Division</label>
                    <select name="division" class="form-select">
                        @foreach ($divisions as $division)
                            <option value="{{ $division->id }}"
                                selected="{{ isset($position) and $position->division->id == $division->id ? 'true' : 'false' }}">
                                {{ $division->division_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mt-4">
                    @if (!empty(session("error")))
                        {{ session("error", "") }}
                    @endif
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mb-3">
                    <button type="submit" class="btn btn-success">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
