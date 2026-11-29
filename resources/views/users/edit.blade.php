@extends('main')

@section('title', 'Add New User')
<link rel="stylesheet" href="{{ asset('css/file-input.css') }}">
<script src="{{ asset('js/file-input.js') }}" defer></script>

@section('content')
    <div class="dashboard-layout-grid">

        <!-- Main Form Area -->
        <div class="main-content-column">

            <!-- Top Header Navigation Bar -->
            <header class="dashboard-topbar">
                <div class="page-title-area">
                    <h1>Edit User</h1>
                    <p class="subtitle">Fill out the details below to publish a new user.</p>
                </div>
            </header>

            <!-- Form Card Container -->
            <div class="card form-card">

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

                <form action="{{ route('users.edit', $user) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Section: Core Details -->
                    <h3 class="form-section-title">Personal Information</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="first_name">First Name*</label>
                            <input type="text" id="first_name" name="first_name"
                                value="{{ old('first_name', $user->first_name) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="middle_name">Middle Name</label>
                            <input type="text" id="middle_name" name="middle_name"
                                value="{{ old('middle_name', $user->middle_name) }}">
                        </div>

                        <div class="form-group">
                            <label for="last_name">Last Name *</label>
                            <input type="text" id="last_name" name="last_name"
                                value="{{ old('last_name', $user->last_name) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="nickname">Nickname</label>
                            <input type="text" id="nickname" name="nickname" value="{{ old('nickname', $user->nickname) }}">
                        </div>


                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                                placeholder="e.g. fikarealty@gmail.com" required>
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" value="{{ old('password') }}">
                        </div>

                        <div class="form-group">
                            <label for="password_confirmation">Confirm Password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                value="{{ old('password_confirmation') }}">
                        </div>

                        <div class="file-upload-wrapper">
                            <div class="form-grid">
                                <label for="profile_photo">Profile Photo</label>
                                <div class="form-group full-width"></div>
                                <!-- The actual file input is hidden -->
                                <input type="file" id="profile_photo" name="profile_photo" class="file-input" hidden>

                                <!-- This styled label acts as your custom button -->
                                <label for="profile_photo" class="custom-file-btn">
                                    📁 Choose Custom File
                                </label>

                                <!-- Optional: Span to show the selected file name -->
                                <span id="file-chosen">No file chosen</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="user_types" class="block font-medium text-sm text-gray-700">User Types</label>

                            <select name="user_types[]" id="user_types" multiple
                                class="form-multiselect block w-full rounded-md border-gray-300 shadow-sm">
                                @foreach($types as $user_type)
                                    <option value="{{ $user_type }}" {{ in_array($user_type, old('roles', $userTypes)) ? 'selected' : '' }}>
                                        {{ ucfirst($user_type) }}
                                    </option>
                                @endforeach
                            </select>

                            <small class="text-gray-500">Hold Ctrl (Windows) or Cmd (Mac) to select multiple roles.</small>
                        </div>

                        <div class="form-group">
                            <label for="user_status" class="block font-medium text-sm text-gray-700">User Status</label>

                            <select name="user_status" id="user_status" class="form-control">
                                @foreach($userStatuses as $status)
                                    <option value="{{ $status }}">
                                        {{ ucfirst($status->value) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>


                    </div>

                    <!-- Section: Property Specifications -->
                    <h3 class="form-section-title">Contact Details</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="phone_number">Phone Number *</label>
                            <input type="text" id="phone_number" name="phone_number"
                                value="{{ old('phone_number', $user->phone_number) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="viber_number">Viber Number</label>
                            <input type="text" id="viber_number" name="viber_number"
                                value="{{ old('viber_number', $user->viber_number) }}">
                        </div>

                        <div class="form-group">
                            <label for="whatsapp_number">Whatsapp Number</label>
                            <input type="text" id="whatsapp_number" name="whatsapp_number"
                                value="{{ old('whatsapp_number', $user->whatsapp_number) }}">
                        </div>

                        <div class="form-group">
                            <label for="facebook_url">Facebook URL</label>
                            <input type="text" id="facebook_url" name="facebook_url"
                                value="{{ old('facebook_url', $user->facebook_url) }}">
                        </div>

                        <div class="form-group">
                            <label for="instagram_url">Instagram URL</label>
                            <input type="text" id="instagram_url" name="instagram_url"
                                value="{{ old('instagram_url', $user->instagram_url) }}">
                        </div>

                        <div class="form-group">
                            <label for="tiktok_url">Tiktok URL</label>
                            <input type="text" id="tiktok_url" name="tiktok_url"
                                value="{{ old('tiktok_url', $user->tiktok_url) }}">
                        </div>

                        <div class="form-group">
                            <label for="website_url">Website URL</label>
                            <input type="text" id="website_url" name="website_url"
                                value="{{ old('website_url', $user->website_url) }}">
                        </div>
                    </div>


                    <!-- Form Action Buttons -->
                    <div class="form-actions">
                        <a href="{{ route('users.all') }}" class="btn-cancel">Cancel</a>
                        <button type="submit" class="btn-yellow-outline">Update User</button>
                    </div>
                </form>
            </div>

        </div>

        <!-- Right-hand Action Card -->
        <aside class="side-action-column">
            <div class="dark-promo-card">
                <a href="{{ route('users.all') }}" class="btn-yellow-outline">Back to Users</a>
            </div>
        </aside>

    </div>
@endsection