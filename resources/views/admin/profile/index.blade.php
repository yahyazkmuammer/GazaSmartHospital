@extends('admin.layouts.master')

@section('title','My Profile')

@section('content')
<div class="dashboard-content" style="padding:40px; background:#f1f5f9; min-height:100vh;">

    <h1 style="font-size:28px; font-weight:800; margin-bottom:5px;">My Profile</h1>
    <p style="color:#64748b; margin-bottom:30px;">Manage your personal information</p>

    <div style="
        background:#fff;
        max-width:900px;
        padding:35px;
        border-radius:16px;
        box-shadow:0 10px 25px rgba(0,0,0,.05);
    ">

        {{-- Avatar --}}
        <div style="text-align:center; margin-bottom:25px;">
            <div style="
                width:90px;
                height:90px;
                border-radius:50%;
                background:#2563eb;
                color:#fff;
                font-size:36px;
                font-weight:800;
                display:flex;
                align-items:center;
                justify-content:center;
                margin:0 auto 15px;
            ">
                {{ strtoupper(substr($user->name ?? 'A',0,1)) }}
            </div>

            <h2 style="margin:0;">{{ $user->name }}</h2>
            <p style="color:#64748b;">{{ ucfirst($user->role ?? 'System Administrator') }}</p>
        </div>

        <hr style="margin:30px 0;">

        {{-- Account Information --}}
        <h3 style="margin-bottom:20px;">Account Information</h3>

        <div style="display:grid; grid-template-columns:1fr 2fr; row-gap:18px; column-gap:30px;">

            <div><strong>Name</strong></div>
            <div>{{ $user->name }}</div>

            <div><strong>Email</strong></div>
            <div>{{ $user->email }}</div>

            <div><strong>Role</strong></div>
            <div>{{ ucfirst($user->role ?? 'System Administrator') }}</div>

            <div><strong>User ID</strong></div>
            <div>{{ $user->id }}</div>

            <div><strong>Account Created</strong></div>
            <div>{{ optional($user->created_at)->format('d M Y') }}</div>

        </div>

        <div style="margin-top:30px;">
       <button onclick="openEditProfile()" style="
    background:#2563eb;
    color:#fff;
    padding:12px 28px;
    border:none;
    border-radius:10px;
    font-weight:600;
    cursor:pointer;
">
    ✏️ Edit Profile
</button>

        </div>

    </div>
</div>
{{-- Edit Profile Modal --}}
<div id="editProfileModal" style="
    display:none;
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.4);
    z-index:9999;
    align-items:center;
    justify-content:center;
">

    <div style="
        background:#fff;
        width:900px;
        max-width:95%;
        border-radius:16px;
        padding:30px;
        position:relative;
    ">

        {{-- Close --}}
        <button onclick="closeEditProfile()" style="
            position:absolute;
            top:15px;
            right:20px;
            border:none;
            background:none;
            font-size:22px;
            cursor:pointer;
        ">×</button>

        <h2 style="font-weight:700; margin-bottom:25px;">Edit Profile</h2>

       <form method="POST" action="{{ route('admin.profile.update') }}">

            @csrf

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
<div>
  <label>First Name *</label>
  <input type="text" name="first_name"
    value="{{ old('first_name', $user->staffDetail->first_name ?? '') }}"
    style="width:100%; padding:12px;">
</div>

<div>
  <label>Last Name *</label>
  <input type="text" name="last_name"
    value="{{ old('last_name', $user->staffDetail->last_name ?? '') }}"
    style="width:100%; padding:12px;">
</div>

<div>
  <label>Email *</label>
  <input type="email" name="email"
    value="{{ old('email', $user->email) }}"
    style="width:100%; padding:12px;">
</div>

<div>
  <label>Phone *</label>
  <input type="text" name="phone"
    value="{{ old('phone', $user->staffDetail->phone ?? '') }}"
    style="width:100%; padding:12px;">
</div>

<div style="margin-top:20px;">
  <label>Date of Birth</label>
  <input type="date" name="dob"
    value="{{ old('dob', $user->staffDetail->dob ?? '') }}"
    style="width:100%; padding:12px;">
</div>

<div style="margin-top:20px;">
  <label>Bio</label>
  <textarea name="bio" rows="4" style="width:100%; padding:12px;">{{ old('bio', $user->staffDetail->bio ?? '') }}</textarea>
</div>



            <div style="display:flex; justify-content:flex-end; gap:15px; margin-top:30px;">
                <button type="button" onclick="closeEditProfile()" style="
                    padding:10px 22px;
                    border-radius:8px;
                    border:1px solid #cbd5f5;
                    background:#fff;
                ">
                    Cancel
                </button>

                <button style="
                    padding:10px 22px;
                    border-radius:8px;
                    border:none;
                    background:#2563eb;
                    color:#fff;
                    font-weight:600;
                ">
                    💾 Save Changes
                </button>
            </div>

        </form>
    </div>
</div>
{{-- JavaScript --}}
<script>
function openEditProfile() {
    document.getElementById('editProfileModal').style.display = 'flex';
}

function closeEditProfile() {
    document.getElementById('editProfileModal').style.display = 'none';
}
</script>
@endsection
