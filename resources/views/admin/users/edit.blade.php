@extends('layouts/app')

@section('css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
    :root {
        --primary-color: #4e73df;
        --secondary-color: #6c757d;
        --success-color: #1cc88a;
        --light-bg: #f8f9fc;
    }

    .form-group { margin-bottom: 20px; }
    .form-control {
        padding: 12px 15px;
        border-radius: 0;
        border: 1px solid #d1d3e2;
        transition: all 0.3s;
    }
    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(78,115,223,0.25);
    }
    .image-upload-container {
        border: 2px dashed #d1d3e2;
        border-radius: 6px;
        padding: 25px;
        text-align: center;
        background-color: #f8f9fc;
        cursor: pointer;
        transition: all 0.3s;
    }
    .image-upload-container:hover {
        border-color: var(--primary-color);
        background-color: #f0f3ff;
    }
    .upload-icon {
        font-size: 40px;
        color: var(--primary-color);
        margin-bottom: 10px;
    }
    .form-note {
        font-size: 13px;
        color: var(--secondary-color);
        margin-top: 5px;
    }
</style>
@endsection

@section('container')
{{-- <div class="single-pro-review-area mt-t-30 mg-b-15">
    <div class="container-fluid">
        <div class="product-payment-inner-st">
            <ul id="myTabedu1" class="tab-review-design">
                <li class="active"><a href="#description">Edit User</a></li>
            </ul>

            <div id="myTabContent" class="tab-content custom-product-edit">
                <div class="product-tab-list tab-pane fade active in" id="description">
                    <div class="review-content-section">
                        <div class="pro-ad">
                            <form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data" class="add-professors">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <!-- LEFT SIDE -->
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <input name="name" type="text" class="form-control" placeholder="Full Name" value="{{ old('name', $user->name) }}">
                                        </div>
                                        <div class="form-group">
                                            <input name="dob" type="date" class="form-control" value="{{ old('dob', $user->dob) }}">
                                        </div>
                                        <div class="form-group">
                                            <select name="gender" class="form-control">
                                                <option disabled>Select Gender</option>
                                                <option value="0" {{ $user->gender == 0 ? 'selected' : '' }}>Male</option>
                                                <option value="1" {{ $user->gender == 1 ? 'selected' : '' }}>Female</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <select name="role" class="form-control">
                                                <option disabled>Select Role</option>
                                                <option value="1" {{ $user->role == 1 ? 'selected' : '' }}>Student</option>
                                                <option value="2" {{ $user->role == 2 ? 'selected' : '' }}>Guest</option>
                                                <option value="3" {{ $user->role == 3 ? 'selected' : '' }}>Maintenance</option>
                                                <option value="4" {{ $user->role == 4 ? 'selected' : '' }}>Admin</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <input name="department" type="text" class="form-control" placeholder="Department" value="{{ old('department', $user->department) }}">
                                        </div>
                                        <div class="form-group">
                                            <input type="email" class="form-control" name="email" placeholder="Email" value="{{ old('email', $user->email) }}">
                                        </div>
                                        <div class="form-group">
                                            <input name="phoneno" type="number" class="form-control" placeholder="Phone" value="{{ old('phoneno', $user->phoneno) }}">
                                        </div>
                                        <div class="form-group res-mg-t-15">
                                            <textarea name="description" class="form-control" placeholder="Description">{{ old('description', $user->description) }}</textarea>
                                        </div>
                                    </div>

                                    <!-- RIGHT SIDE -->
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <div class="image-upload-container" id="image-upload">
                                                @if($user->image)
                                                    <div style="max-width: 250px; max-height: 250px; margin: 0 auto;">
                                                        <img src="{{ asset('storage/'.$user->image) }}" alt="Profile Image" style="width:100%; height:auto; border-radius:6px; object-fit:cover;">
                                                    </div>
                                                    <p class="form-note mt-2">{{ basename($user->image) }}</p>
                                                    <button type="button" class="btn btn-sm btn-outline-secondary mt-2" id="change-image">Change Image</button>
                                                @else
                                                    <div class="upload-icon">
                                                        <i class="fas fa-cloud-upload-alt"></i>
                                                    </div>
                                                    <h5>Drop image here or click to upload</h5>
                                                    <p class="form-note">(This is just a demo. Selected image is not actually uploaded.)</p>
                                                    <input type="file" id="profile-image" class="d-none hidden" accept="image/*">
                                                    <input name="imageico" class="hd-pro-img d-none hidden" type="text" />
                                                @endif
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <input name="address" type="text" class="form-control" placeholder="Address" value="{{ old('address', $user->address) }}">
                                        </div>
                                        <div class="form-group">
                                            <input name="country" type="text" class="form-control" placeholder="Country" value="{{ old('country', $user->country) }}">
                                        </div>
                                        <div class="form-group">
                                            <input name="state" type="text" class="form-control" placeholder="State" value="{{ old('state', $user->state) }}">
                                        </div>
                                        <div class="form-group">
                                            <input name="city" type="text" class="form-control" placeholder="City" value="{{ old('city', $user->city) }}">
                                        </div>
                                        <div class="form-group">
                                            <input name="website" type="text" class="form-control" placeholder="Website URL" value="{{ old('website', $user->website) }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="payment-adress">
                                            <button type="submit" class="btn btn-primary waves-effect waves-light">Update</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div> 
                    </div> 
                </div>
            </div> 
        </div>
    </div>
</div> --}}
@endsection

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const imageUploadContainer = document.getElementById('image-upload');

    function initImageUpload() {
        const profileImageInput = document.getElementById('profile-image');
        if (!profileImageInput) return;

        imageUploadContainer.addEventListener('click', function() {
            profileImageInput.click();
        });

        profileImageInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imageUploadContainer.innerHTML = `
                        <div style="max-width:250px;max-height:250px;margin:0 auto;">
                            <img src="${e.target.result}" alt="Profile Image" style="width:100%;height:auto;border-radius:6px;object-fit:cover;">
                        </div>
                        <p class="form-note mt-2">${profileImageInput.files[0].name}</p>
                        <button type="button" class="btn btn-sm btn-outline-secondary mt-2" id="change-image">Change Image</button>
                    `;

                    document.getElementById('change-image').addEventListener('click', function(e) {
                        e.stopPropagation();
                        resetImageUpload();
                    });
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    }

    function resetImageUpload() {
        imageUploadContainer.innerHTML = `
            <div class="upload-icon">
                <i class="fas fa-cloud-upload-alt"></i>
            </div>
            <h5>Drop image here or click to upload</h5>
            <p class="form-note">(This is just a demo. Selected image is not actually uploaded.)</p>
            <input type="file" id="profile-image" class="d-none hidden" accept="image/*">
            <input name="imageico" class="hd-pro-img d-none hidden" type="text" />
        `;
        initImageUpload();
    }

    initImageUpload();
});
</script>
@endsection
