@extends('main')
@section('title', 'Users- Fika Realty')
@section('content')
    <div class="dashboard-layout-grid">

        <!-- Main Table Area -->
        <div class="main-content-column">
            <h2>All Users</h2>

            <!-- Display Validation Errors if any -->
            @if ($errors->any())
                <div class="alert-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="mb-4 p-4 text-sm text-green-700 btn-yellow-outline rounded-lg shadow-sm" role="alert">
                    <span class="font-medium">Success!</span> {{ session('success') }}
                </div>
            @endif

            <!-- Listings Data Table Card -->
            <div class="card table-card">
                <div class="table-responsive">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>IMAGE</th>
                                <th>FIRST NAME</th>
                                <th>LAST NAME</th>
                                <th>NICKNAME</th>
                                <th>USER TYPE</th>
                                <th>USER STATUS</th>
                                <th>ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                                <tr>
                                    <td>
                                        @if($user->profile_photo)
                                            <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="User Photo"
                                                class="property-thumbnail">
                                        @else
                                            <div class="no-thumbnail">No Image</div>
                                        @endif
                                    </td>
                                    <td>{{ $user->first_name }}</td>
                                    <td>{{ $user->last_name }}</td>
                                    <td>{{ $user->nickname }}</td>
                                    <td>{{ $user->getRoleNames()->implode(', ') }}</td>
                                    <td>@php
                                        $statusValue = is_object($user->user_status) ? $user->user_status->value : $user->user_status;
                                        $badgeClass = match ($statusValue) {
                                            \App\Enums\UserStatus::ACTIVE->value => 'badge-green',
                                            default => 'badge-brown'
                                        };
                                    @endphp
                                        <span class="badge {{ $badgeClass }}">{{ $statusValue }}</span>
                                    </td>
                                    <td class="actions-column">
                                        <a href="{{ route('users.view', $user) }}" class="action-btn" title="View">View
                                            👁️</a>
                                        @if(auth()->check() && auth()->user()->isAdmin())
                                            <a href="{{ route('users.edit', $user) }}" class="action-btn" title="Edit">Edit
                                                ✏️</a>
                                            <form action="{{ route('users.delete', $user) }}" method="POST" style="display:inline;"
                                                onsubmit="return confirm('Delete this user?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="action-btn delete-btn" title="Delete">Delete
                                                    🗑️</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="empty-state">No property user found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Links -->
                <div class="pagination-wrapper">
                    {{ $users->links() }}
                </div>
            </div>

        </div>

        @if(auth()->check() && auth()->user()->isAdmin())
            <!-- Right-hand Action Card (New Listing Banner) -->
            <aside class="side-action-column">
                <div class="dark-promo-card">
                    <h2>New User</h2>
                    <a href="{{ route('users.showAdd') }}" class="btn-yellow-outline">ADD NEW USER</a>
                </div>
            </aside>
        @endif

    </div>
@endsection