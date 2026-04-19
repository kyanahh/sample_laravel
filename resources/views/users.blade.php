@extends('layouts.user')

@section('content')

    <!-- TABLE -->
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                
                @foreach($users as $user)
                <tr>
                    
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <!-- Insert Edit Button -->
                         <button type="button" class="btn btn-primary btn-sm">
                            Edit
                        </button>

                        <!-- Delete Button -->
                        <button type="button" class="btn btn-danger btn-sm">
                            Delete
                        </button>

                    </td>
                    
                </tr>
                @endforeach

            </tbody>
        </table>
    </div>

@endsection