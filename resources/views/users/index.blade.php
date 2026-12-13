@extends('layouts.app')

@section('title', 'Users & roles')
@section('section', 'Users & roles')

@section('content')
    <div class="page-header d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h1 class="page-title">Users &amp; roles</h1>
            <p class="page-header-copy">Manage workspace access with Spatie role-based permissions.</p>
        </div>
        <a href="{{ route('users.create') }}" class="btn btn-primary"><i class="bi bi-person-plus me-1"></i> Add user</a>
    </div>

    <section class="card">
        <div class="card-header d-flex align-items-center justify-content-between gap-3">
            <div>
                <h2 class="card-title mb-0">Team members</h2>
                <p class="card-subtitle mb-0 mt-1">Each user’s role determines their access.</p>
            </div>
            <span class="badge text-bg-secondary">{{ $users->total() }} total</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>NAME</th><th>EMAIL</th><th>ROLE</th><th>ADDED</th></tr></thead>
                <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td class="fw-semibold">{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @forelse ($user->roles as $role)
                                <span class="badge text-bg-light text-capitalize">{{ str_replace('_', ' ', $role->name) }}</span>
                            @empty
                                <span class="text-muted">No role assigned</span>
                            @endforelse
                        </td>
                        <td>{{ $user->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4"><div class="empty-state"><i class="bi bi-people"></i><strong>No team members</strong><span>Add an account to grant workspace access.</span></div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())<div class="pagination-wrap">{{ $users->links() }}</div>@endif
    </section>

    <div class="bento-grid mt-4">
        <article class="card bento-card"><div class="card-body"><div class="bento-icon bg-primary-light mb-3"><i class="bi bi-shield-lock text-primary"></i></div><h3 class="card-title text-capitalize">Admin</h3><p class="role-description mb-0">Full access to shipments, invoices, and user roles.</p></div></article>
        <article class="card bento-card"><div class="card-body"><div class="bento-icon bg-info-light mb-3"><i class="bi bi-truck text-info"></i></div><h3 class="card-title text-capitalize">Operations</h3><p class="role-description mb-0">Manage shipments and view dashboard metrics.</p></div></article>
        <article class="card bento-card"><div class="card-body"><div class="bento-icon bg-success-light mb-3"><i class="bi bi-receipt text-success"></i></div><h3 class="card-title text-capitalize">Finance</h3><p class="role-description mb-0">Manage invoices and view dashboard metrics.</p></div></article>
        <article class="card bento-card"><div class="card-body"><div class="bento-icon bg-warning-light mb-3"><i class="bi bi-eye text-warning"></i></div><h3 class="card-title text-capitalize">Viewer</h3><p class="role-description mb-0">Read-only dashboard, shipment, and invoice access.</p></div></article>
    </div>
@endsection
