@extends('backend.layout.layout')

@section('page')
    <div class="container-fluid page-container">

        <div class="page-header">
            <div class="page-header-content">
                <div class="page-title">Create payment method <span class="count">new</span>
                </div>
                <p class="page-desc">Create new payment method and manage</p>
            </div>
            <div class="page-header-actions">
                <a href="javascript:void(0)" class="btn btn-default btn-icon back-circle-btn history-back-btn"
                    data-fallback="{{ route('backend.paymentmethods.index') }}" aria-label="Back">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
            </div>
        </div>
        <form action="{{ route('backend.paymentmethods.store') }}" method="POST">
            @csrf
            <!-- Name -->
            <div class="form-group">
                <label class="form-label" for="name">Name</label>
                <input class="form-control" type="text" name="name" id="name" required>
            </div>
            <!-- Type -->
            <div class="form-group">
                <label class="form-label" for="name">Type</label>
                <input class="form-control" type="text" name="type" id="type" required>
            </div>
            <!-- Info -->
            <div class="form-group">
                <label class="form-label" for="name">Info</label>
                <textarea class="form-control" name="info" id="info" cols="30" rows="3"></textarea>
            </div>
            <!-- Mode -->
            <div class="form-group">
                <label class="form-label" for="mode">Mode</label>
                <input class="form-control" type="text" name="mode" id="mode" value="" required>
            </div>
            <button type="submit" class="btn btn-default"><i class="fa-regular fa-floppy-disk"></i> Create </button>
        </form>
    </div>
@endsection
