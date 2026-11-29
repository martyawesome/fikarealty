@extends('main') {{-- Extend your main layout or change to your layout setup --}}

@section('content')
    <link rel="stylesheet" href="{{ asset('css/view_listing.css') }}">

    <div class="listing-container">
        {{-- Back Link --}}
        <a href="{{ route('users.all') }}" class="back-link">
            ← Back to Users
        </a>


        {{-- Gallery Grid --}}
        <div class="gallery-grid">
            @if($user->profile_photo)
                <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="Property Photo" class="main-image">
            @else
                <div class="no-thumbnail">No Image</div>
            @endif
        </div>

        {{-- Listing Body Section --}}
        <div class="listing-body">
            {{-- Main Content --}}
            <div>
                {{-- Specs Summary Bar --}}
                <h2 class="section-title">User Details</h2>

                <div class="specs-grid">
                    @if($user->status)
                        <div class="spec-item">
                            <div class="spec-label">Status</div>
                            <div class="spec-value">{{ $user->user_status }}</div>
                        </div>
                    @endif
                    @if($user->user_type)
                        <div class="spec-item">
                            <div class="spec-label">User Type</div>
                            <div class="spec-value">{{ $user->user_type }}</div>
                        </div>
                    @endif
                    @if($user->first_name)
                        <div class="spec-item">
                            <div class="spec-label">First Name</div>
                            <div class="spec-value">{{ $user->first_name }}</div>
                        </div>
                    @endif
                    @if($user->middle_name)
                        <div class="spec-item">
                            <div class="spec-label">Midddle Name</div>
                            <div class="spec-value">{{ $user->middle_name }}</div>
                        </div>
                    @endif

                    @if($user->last_name)
                        <div class="spec-item">
                            <div class="spec-label">Last Name</div>
                            <div class="spec-value">{{ $user->last_name }}</div>
                        </div>
                    @endif
                    @if($user->nickname)
                        <div class="spec-item">
                            <div class="spec-label">Nickname</div>
                            <div class="spec-value">{{ $user->nickname }}</div>
                        </div>
                    @endif


                </div>

                <h2 class="section-title">Contact Details</h2>
                <div class="specs-grid">
                    @if($user->email)
                        <div class="spec-item">
                            <div class="spec-label">Email</div>
                            <div class="spec-value">{{ $user->email }}</div>
                        </div>
                    @endif
                    @if($user->phone_number)
                        <div class="spec-item">
                            <div class="spec-label">Phone Number</div>
                            <div class="spec-value">{{ $user->phone_number }}</div>
                        </div>
                    @endif
                    @if($user->viber_number)
                        <div class="spec-item">
                            <div class="spec-label">Viber Number</div>
                            <div class="spec-value">{{ $user->viber_number }}</div>
                        </div>
                    @endif
                    @if($user->whatsapp_number)
                        <div class="spec-item">
                            <div class="spec-label">Whatsapp Number</div>
                            <div class="spec-value">{{ $user->whatsapp_number }}</div>
                        </div>
                    @endif
                    @if($user->facebook_url)
                        <div class="spec-item">
                            <div class="spec-label">Facebook URL</div>
                            <div class="spec-value">{{ $user->facebook_url }}</div>
                        </div>
                    @endif
                    @if($user->instagram_url)
                        <div class="spec-item">
                            <div class="spec-label">Instagram URL</div>
                            <div class="spec-value">{{ $user->instagram_url }}</div>
                        </div>
                    @endif
                    @if($user->tiktok_url)
                        <div class="spec-item">
                            <div class="spec-label">Tiktok URL</div>
                            <div class="spec-value">{{ $user->tiktok_url }}</div>
                        </div>
                    @endif
                    @if($user->website_url)
                        <div class="spec-item">
                            <div class="spec-label">Website URL</div>
                            <div class="spec-value">{{ $user->website_url }}</div>
                        </div>
                    @endif

                </div>


            </div>

            {{-- Sidebar / Contact Callout --}}
            <div>
                <div class="contact-card">
                    <h3 style="margin-top: 0; margin-bottom: 0.5rem; font-size: 1.1rem;">What do you want to do, my friend?
                    </h3>
                    <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 1.25rem;">
                        If you're reading this, always be kind. Commissions and materials things are not that important, really. What's important is your pure intentions to help others. May God be with you.
                    </p>

                    @if(auth()->check() && auth()->user()->isAdmin())
                        <a href="{{ route('users.showAdd') }}" class="btn-fika-primary">
                            Create a new user
                        </a>

                        <a href="{{ route('users.showEdit', $user) }}" class="btn-fika-secondary">
                            Edit this user
                        </a>

                        <form action="{{ route('users.delete', $user) }}" method="POST" style="display:inline;"
                            onsubmit="return confirm('Delete this user?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-fika-secondary" title="Delete"
                                style="background-color: red; color: white;">Delete </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>


@endsection