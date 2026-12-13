@extends('layouts.app')

@section('title', 'Add user')
@section('section', 'Users & roles')

@section('content')
    <div class="page-header d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h1 class="page-title">Add team member</h1>
            <p class="page-header-copy">Create a secure login and assign a workspace role.</p>
        </div>
        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back to users</a>
    </div>

    <form method="POST" action="{{ route('users.store') }}">
        @csrf
        @if ($errors->any())<div class="alert alert-danger" role="alert">Please review the highlighted fields and try again.</div>@endif
        <section class="card">
            <div class="card-header">
                <h2 class="card-title mb-0">Account details</h2>
                <p class="card-subtitle mb-0 mt-1">The assigned role controls which areas this person can access.</p>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label" for="name">Full name <span class="required">*</span></label>
                        <input id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="e.g. Aina Rahman" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="email">Work email <span class="required">*</span></label>
                        <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="e.g. aina@company.com" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="password">Temporary password <span class="required">*</span></label>
                        <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" minlength="8" placeholder="At least 8 characters" required>
                        <div class="form-text">Use a temporary password and share it with the team member securely.</div>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="password_confirmation">Confirm password <span class="required">*</span></label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" minlength="8" placeholder="Re-enter the password" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="role">Role <span class="required">*</span></label>
                        <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" required>
                            <option value="">Choose a role</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role }}" @selected(old('role') === $role)>{{ ucwords(str_replace('_', ' ', $role)) }}</option>
                            @endforeach
                        </select>
                        <div class="form-text">Choose the least-privileged role needed for their work.</div>
                        @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </section>
        <div class="d-flex justify-content-end gap-2 mb-4">
            <a class="btn btn-outline-secondary" href="{{ route('users.index') }}">Cancel</a>
            <button type="submit" class="btn btn-primary"><i class="bi bi-person-plus me-1"></i> Create user</button>
        </div>
    </form>
@endsection
