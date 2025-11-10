@extends('layouts/app')
@section('css')
    {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"> --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4e73df;
            --secondary-color: #6c757d;
            --success-color: #1cc88a;
            --light-bg: #f8f9fc;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-control {
            padding: 12px 15px;
            border-radius: 0px;
            border: 1px solid #d1d3e2;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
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
        
        .text-danger {
            font-size: 14px;
            margin-top: 5px;
        }
        
        .form-note {
            font-size: 13px;
            color: var(--secondary-color);
            margin-top: 5px;
        }
    </style>
@endsection
@section('content')
    <!-- Single pro tab review Start-->
        <div class="single-pro-review-area mt-t-30 mg-b-15">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="product-payment-inner-st">
                            <ul id="myTabedu1" class="tab-review-design">
                                <li class="active">
                                    <a href="#description">Form create user account</a> 
                                    <div class="stats-icon pull-right">
                                        <img class="educate-icon" width="35" height="35" src="{{url('assets/icon/users.png')}}" alt="icon room">
                                    </div>
                                </li>
                                {{-- <li><a href="#reviews"> Account Information</a></li>
                                <li><a href="#INFORMATION">Social Information</a></li> --}}
                            </ul>
                            <div id="myTabContent" class="tab-content custom-product-edit">
                                <div class="product-tab-list tab-pane fade active in" id="description">
                                    <div class="row">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <div class="review-content-section">
                                                <div id="dropzone1" class="pro-ad">
                                                    <form action="/upload" class="dropzone dropzone-custom needsclick add-professors" id="demo1-upload">
                                                        <div class="row">
                                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                                <div class="form-group">
                                                                    <input name="name" id="name" type="text" class="form-control" placeholder="Full Name">
                                                                </div>
                                                                <div class="form-group">
                                                                    <input name="dob" id="dob" type="date" class="form-control" placeholder="Date of Birth">
                                                                </div>
                                                                <div class="form-group">
                                                                    <select name="gender" class="form-control">
																		<option value="none" selected="" disabled="">Select Gender</option>
																		<option value="0">Male</option>
																		<option value="1">Female</option>
																	</select>
                                                                </div>
                                                                
                                                                <div class="form-group">
                                                                    <select name="role" class="form-control">
																		<option value="none" selected="" disabled="">Select Role</option>
																		<option value="1">Student</option>
																		<option value="2">Guest</option>
																		<option value="3">Maintenance</option>
																		<option value="4">Admin</option>
																	</select>
                                                                </div>
                                                                <div class="form-group">
                                                                    <input name="department" type="text" class="form-control" placeholder="Department">
                                                                </div>
                                                                <div class="form-group">
                                                                    <input type="text" class="form-control" name="email" placeholder="Email">
                                                                </div>
                                                                <div class="form-group">
                                                                    <input name="phoneno" type="number" class="form-control" placeholder="Phone">
                                                                </div>
                                                                <div class="form-group">
                                                                    <input name="password" type="password" class="form-control" placeholder="Password">
                                                                </div>
                                                                <div class="form-group">
                                                                    <input name="confarmpassword" type="password" class="form-control" placeholder="Confirm Password">
                                                                </div>
                                                                <div class="form-group res-mg-t-15">
                                                                    <textarea name="description" placeholder="Description"></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                                <div class="form-group">
                                                                    <div class="image-upload-container" id="image-upload">
                                                                        <div class="upload-icon">
                                                                            <i class="fas fa-cloud-upload-alt"></i>
                                                                        </div>
                                                                        <h5>Drop image here or click to upload</h5>
                                                                        <p class="form-note">(This is just a demo. Selected image is not actually uploaded.)</p>
                                                                        <input type="file" id="profile-image" class="d-none hidden" accept="image/*">
                                                                        <input name="imageico" class="hd-pro-img d-none hidden" type="text" />
                                                                    </div>
                                                                </div>
                                                                
                                                                <div class="form-group">
                                                                    <input name="address" type="text" class="form-control" placeholder="Address">
                                                                </div>
                                                                <div class="form-group">
                                                                    <select name="country" class="form-control">
																			<option value="none" selected="" disabled="">Select country</option>
																			<option value="0">India</option>
																			<option value="1">Pakistan</option>
																			<option value="2">Amerika</option>
																			<option value="3">China</option>
																			<option value="4">Dubai</option>
																			<option value="5">Nepal</option>
																		</select>
                                                                </div>
                                                                <div class="form-group">
                                                                    <select name="state" class="form-control">
																			<option value="none" selected="" disabled="">Select state</option>
																			<option value="0">Gujarat</option>
																			<option value="1">Maharastra</option>
																			<option value="2">Rajastan</option>
																			<option value="3">Maharastra</option>
																			<option value="4">Rajastan</option>
																			<option value="5">Gujarat</option>
																		</select>
                                                                </div>
                                                                <div class="form-group">
                                                                    <select name="city" class="form-control">
																			<option value="none" selected="" disabled="">Select city</option>
																			<option value="0">Surat</option>
																			<option value="1">Baroda</option>
																			<option value="2">Navsari</option>
																			<option value="3">Baroda</option>
																			<option value="4">Surat</option>
																		</select>
                                                                </div>
                                                                <div class="form-group">
                                                                    <input name="website" type="text" class="form-control" placeholder="Website URL">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-lg-12">
                                                                <div class="payment-adress">
                                                                    <button type="submit" class="btn btn-primary waves-effect waves-light">Submit</button>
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
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection 
@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Image upload functionality
            const imageUploadContainer = document.getElementById('image-upload');
            const profileImageInput = document.getElementById('profile-image');

            imageUploadContainer.addEventListener('click', function() {
                profileImageInput.click();
            });

            profileImageInput.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    const reader = new FileReader();

                    reader.onload = function(e) {
                        // Create an image element to display the selected photo
                        imageUploadContainer.innerHTML = `
                            <div style="max-width: 250px; max-height: 250px; margin: 0 auto;">
                                <img src="${e.target.result}" alt="Profile Image" style="width: 100%; height: auto; border-radius: 6px; object-fit: cover;">
                            </div>
                            <p class="form-note mt-2">${profileImageInput.files[0].name}</p>
                            <button type="button" class="btn btn-sm btn-outline-secondary mt-2" id="change-image">Change Image</button>
                        `;

                        // Add event listener for the "Change Image" button
                        document.getElementById('change-image').addEventListener('click', function(e) {
                            e.stopPropagation();
                            resetImageUpload();
                        });
                    };

                    reader.readAsDataURL(this.files[0]);
                }
            });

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
                document.getElementById('profile-image').value = '';
            }
        });
    </script>
@endsection
