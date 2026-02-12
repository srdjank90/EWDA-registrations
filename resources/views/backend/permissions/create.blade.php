@extends('backend.layout.layout')

@section('page')
<div>
    Permission create
    <div>
        <h1>Create Permission</h1>
        <form action="{{ route('backend.permissions.store') }}" method="POST">
            @csrf
            <div class="">
                <label for="name">Permission Name</label>
                <input type="text" name="name" class="" id="name" required>
            </div>
            <div class="">
                <label for="name">Descirption</label>
                <textarea name="description" id="description" cols="30" rows="3"></textarea>
            </div>
            <button type="submit" class="">Create Permission</button>
        </form>
    </div>

    @if ($errors->any())
        <div class="response-errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</div>
@endsection

