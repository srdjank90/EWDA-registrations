@extends('backend.layout.layout')

@section('page')
    <div class="container-fluid page-container">

        <div class="page-header">
            <div class="page-header-content">
                <div class="page-title">Edit payment method <span class="count">{{ $paymentMethod->name }}</span>
                </div>
                <p class="page-desc">Edit payment method details here</p>
            </div>
            <div class="page-header-actions">

            </div>
        </div>

        <form action="{{ route('backend.paymentmethods.update', $paymentMethod) }}" method="POST">
            @csrf
            @method('PUT')
            <!-- Name -->
            <div class="form-group">
                <label class="form-label" for="name">Name</label>
                <input class="form-control" type="text" name="name" id="name" value="{{ $paymentMethod->name }}"
                    required>
            </div>
            <!-- Type -->
            <div class="form-group">
                <label class="form-label" for="name">Type</label>
                <input class="form-control" type="text" name="type" id="type" value="{{ $paymentMethod->name }}"
                    required>
            </div>
            <!-- Info -->
            <div class="form-group">
                <label class="form-label" for="name">Info</label>
                <textarea class="form-control" name="info" id="info" cols="30" rows="3">{{ $paymentMethod->info }}</textarea>
            </div>
            <!-- Mode -->
            <div class="form-group">
                <label class="form-label" for="mode">Mode</label>
                <input class="form-control" type="text" name="mode" id="mode" value="{{ $paymentMethod->mode }}"
                    required>
            </div>
            <button type="submit" class="btn btn-default"><i class="fa-regular fa-floppy-disk"></i> Update</button>
        </form>
    </div>
@endsection
