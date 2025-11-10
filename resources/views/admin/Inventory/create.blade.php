@extends('layouts.app')
@section('css')
{{-- /* Breadcrumb Styling */ --}}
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

    /* Breadcrumb Styling */

    .breadcome-list {
        padding-top: 20px;
        padding-bottom: 20px;
        background: #fff;
        padding-left: 20px;
        padding-right: 20px;
        margin-bottom: 15px;
        margin-top: 20px;
    }

    /* Inventory Card Styling */
    .courses-area {
        padding: 0px 0;
        margin: 0px;
    }

    .courses-inner {
        background: #fff;
        border-radius: 0px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 0%;
        display: flex;
        flex-direction: column;
        padding: 0px;
        /* margin: 15px 0; */
    }

    .courses-title {
        text-align: center;
        padding: 15px 15px 15px;
    }

    .courses-title img {
        /* width: 60px;
        height: 60px; */
        object-fit: contain;
        margin-bottom: 12px;
        margin-top: 0px
    }

    .courses-title h2 {
        font-size: 1.25rem;
        font-weight: 700;
        color: #2c3e50;
        margin: 0;
    }

    .courses-alaltic {
        display: flex;
        justify-content: space-around;
        padding: 12px 10px;
        background-color: #f8f9fa;
        border-bottom: 1px solid #eee;
        font-size: 0.875rem;
    }

    .courses-alaltic .cr-ic-r {
        display: flex;
        align-items: center;
        gap: 6px;
        color: #495057;
    }

    .courses-alaltic .course-icon i {
        color: #4361ee;
        font-size: 1rem;
    }

    .course-des {
        padding: 3px;
        flex-grow: 1;
    }

    .course-des p {
        margin: 3px 0;
        font-size: 0.9rem;
        color: #555;
    }

    .course-des p i {
        color: #6c757d;
        margin-right: 6px;
        width: 16px;
        text-align: center;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .courses-alaltic {
            flex-direction: column;
            align-items: center;
            gap: 6px;
        }

        .course-des p {
            font-size: 0.85rem;
        }
    }
</style>
@endsection
@section('content')
<!-- Single pro tab review Start-->
    <div class="single-pro-review-area mt-t-30 mg-b-15">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <div class="courses-inner res-mg-b-30">
                        <div class="courses-title">
                            <a href="{{route('inventory.create')}}"><img src="{{ asset('assets/icon/stock3.png') }}" alt=""></a>
                            <h2>STORAGE-1</h2>
                        </div>
                        <div class="courses-alaltic">
                            <span class="cr-ic-r"><span class="course-icon"><i class="fa fa-dollar"></i></span> 50000</span>
                            <span class="cr-ic-r"><span class="course-icon"><i class="fa fa-hearts"></i></span>S-In 5000</span>
                            <span class="cr-ic-r"><span class="course-icon"><i class="fa fa-dollars"></i></span>S-Out 5</span>
                        </div>
                        <div class="course-des">
                            <p><span><i class="fa fa-clock"></i></span> <b>Categories:</b> 6 Months</p>
                            <p><span><i class="fa fa-clock"></i></span> <b>Space:</b> Available</p>
                            <p><span><i class="fa fa-clock"></i></span> <b>Status:</b> Active</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-9 col-md-8 col-sm-8 col-xs-12">
                    <div class="product-payment-inner-st res-mg-t-30 analysis-progrebar-ctn">
                        <ul id="myTabedu1" class="tab-review-design">
                            <li ><a href="#description">Activity</a></li>
                            <li class="active"><a href="#stock-in">Product ( S-In )</a></li>
                            <li class=""><a href="#stock-out">Product ( S-Out )</a></li>
                            <li class=""><a href="#lost-damage">Lost or Damaged</a></li>
                            <li><a href="#INFORMATION">Add New Product</a></li>
                        </ul>
                        <div id="myTabContent" class="tab-content custom-product-edit">
                            <div class="product-tab-list tab-pane fade" id="description">
                                <div class="row">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <div class="review-content-section">
                                            <div class="chat-discussion" style="height: auto">
                                                <div class="chat-message">
                                                    <div class="profile-hdtc">
                                                            <img class="message-avatar" src="{{asset('assets/img/contact/1.jpg')}}" alt="">
                                                    </div>
                                                    <div class="message">
                                                        <a class="message-author" href="#"> Michael Smith </a>
                                                        <span class="message-date"> Mon Jan 26 2015 - 18:39:23 </span>
                                                        <span class="message-content">Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat.
                                                        </span>
                                                        <div class="m-t-md mg-t-10">
                                                            <a class="btn btn-xs btn-default"><i class="fa fa-thumbs-up"></i> Like </a>
                                                            <a class="btn btn-xs btn-success"><i class="fa fa-heart"></i> Love</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="chat-message">
                                                    <div class="profile-hdtc">
                                                            <img class="message-avatar" src="{{asset('assets/img/contact/2.jpg')}}" alt="">
                                                    </div>
                                                    <div class="message">
                                                        <a class="message-author" href="#"> Karl Jordan </a>
                                                        <span class="message-date">  Fri Jan 25 2015 - 11:12:36 </span>
                                                        <span class="message-content">
                                                                Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for 'lorem ipsum' will uncover.
                                                                </span>
                                                        <div class="m-t-md mg-t-10">
                                                            <a class="btn btn-xs btn-default"><i class="fa fa-thumbs-up"></i> Like </a>
                                                            <a class="btn btn-xs btn-default"><i class="fa fa-heart"></i> Love</a>
                                                            <a class="btn btn-xs btn-primary"><i class="fa fa-pencil"></i> Message</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="chat-message">
                                                    <div class="profile-hdtc">
                                                            <img class="message-avatar" src="{{asset('assets/img/contact/3.jpg')}}" alt="">
                                                    </div>
                                                    <div class="message">
                                                        <a class="message-author" href="#"> Michael Smith </a>
                                                        <span class="message-date">  Fri Jan 25 2015 - 11:12:36 </span>
                                                        <span class="message-content">
                                                                There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration.
                                                                </span>
                                                    </div>
                                                </div>
                                                <div class="chat-message">
                                                    <div class="profile-hdtc">
                                                            <img class="message-avatar" src="{{asset('assets/img/contact/4.jpg')}}" alt="">
                                                    </div>
                                                    <div class="message">
                                                        <a class="message-author" href="#"> Alice Jordan </a>
                                                        <span class="message-date">  Fri Jan 25 2015 - 11:12:36 </span>
                                                        <span class="message-content">
                                                                All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet.
                                                                    It uses a dictionary of over 200 Latin words.
                                                                </span>
                                                        <div class="m-t-md mg-t-10">
                                                            <a class="btn btn-xs btn-default"><i class="fa fa-thumbs-up"></i> Like </a>
                                                            <a class="btn btn-xs btn-warning"><i class="fa fa-eye"></i> Nudge</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="chat-message">
                                                    <div class="profile-hdtc">
                                                            <img class="message-avatar" src="{{asset('assets/img/contact/1.jpg')}}" alt="">
                                                    </div>
                                                    <div class="message">
                                                        <a class="message-author" href="#"> Mark Smith </a>
                                                        <span class="message-date">  Fri Jan 25 2015 - 11:12:36 </span>
                                                        <span class="message-content">
                                                                All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet.
                                                                    It uses a dictionary of over 200 Latin words.
                                                                </span>
                                                        <div class="m-t-md mg-t-10">
                                                            <a class="btn btn-xs btn-default"><i class="fa fa-thumbs-up"></i> Like </a>
                                                            <a class="btn btn-xs btn-success"><i class="fa fa-heart"></i> Love</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="chat-message">
                                                    <div class="profile-hdtc">
                                                            <img class="message-avatar" src="{{asset('assets/img/contact/2.jpg')}}" alt="">
                                                    </div>
                                                    <div class="message">
                                                        <a class="message-author" href="#"> Karl Jordan </a>
                                                        <span class="message-date">  Fri Jan 25 2015 - 11:12:36 </span>
                                                        <span class="message-content">
                                                                Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for 'lorem ipsum' will uncover.
                                                                </span>
                                                        <div class="m-t-md mg-t-10">
                                                            <a class="btn btn-xs btn-default"><i class="fa fa-thumbs-up"></i> Like </a>
                                                            <a class="btn btn-xs btn-default"><i class="fa fa-heart"></i> Love</a>
                                                            <a class="btn btn-xs btn-primary"><i class="fa fa-pencil"></i> Message</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="chat-message">
                                                    <div class="profile-hdtc">
                                                            <img class="message-avatar" src="{{asset('assets/img/contact/3.jpg')}}" alt="">
                                                    </div>
                                                    <div class="message">
                                                        <a class="message-author" href="#"> Michael Smith </a>
                                                        <span class="message-date">  Fri Jan 25 2015 - 11:12:36 </span>
                                                        <span class="message-content">
                                                                There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration.
                                                                </span>
                                                    </div>
                                                </div>
                                                <div class="chat-message">
                                                    <div class="profile-hdtc">
                                                            <img class="message-avatar" src="{{asset('assets/img/contact/4.jpg')}}" alt="">
                                                    </div>
                                                    <div class="message">
                                                        <a class="message-author" href="#"> Alice Jordan </a>
                                                        <span class="message-date">  Fri Jan 25 2015 - 11:12:36 </span>
                                                        <span class="message-content">
                                                                All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet.
                                                                    It uses a dictionary of over 200 Latin words.
                                                                </span>
                                                        <div class="m-t-md mg-t-10">
                                                            <a class="btn btn-xs btn-default"><i class="fa fa-thumbs-up"></i> Like </a>
                                                            <a class="btn btn-xs btn-default"><i class="fa fa-heart"></i> Love</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="product-tab-list tab-pane fade active in" id="stock-in">
                                <div class="row">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <div class="product-status-wrap">
                                            <h4>Products List</h4>
                                            {{-- <div class="add-product">
                                                <a href="{{ url('users/create') }}">Add User</a>
                                            </div> --}}
                                            <div class="asset-inner">
                                                <table>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Image</th>
                                                        <th>Name of Asset</th>
                                                        <th>Categories</th>
                                                        <th>Available</th>
                                                        <th>Total Price</th>
                                                        <th>Setting</th>
                                                    </tr>
                                                    <tr>
                                                        <td>1</td>
                                                        <td><img src="{{ asset('assets/img/product/book-1.jpg') }}" alt="" /></td>
                                                        <td>Web Development Book dgfd dfdh</td>
                                                        <td>Book</td>
                                                        <td>30</td>
                                                        <td><span>$</span>1500</td>
                                                        <td>
                                                            {{-- <button data-toggle="tooltip" title="View" class="pd-setting-ed"><i class="fa fa-eye" aria-hidden="true"></i></button> --}}
                                                            <button data-toggle="tooltip" title="Edit" class="pd-setting-ed"><a href="{{ route('users.edit', 1) }}"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a></button>
                                                            <button data-toggle="tooltip" title="Trash" class="pd-setting-ed"><i class="fa fa-trash-o" aria-hidden="true"></i></button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>2</td>
                                                        <td><img src="{{ asset('assets/img/product/book-2.jpg') }}" alt="" /></td>
                                                        <td>Quality Bol pen</td>
                                                        <td>QB</td>
                                                        <td>30</td>
                                                        <td>$1700</td>
                                                        <td>
                                                            {{-- <button data-toggle="tooltip" title="View" class="pd-setting-ed"><i class="fa fa-eye" aria-hidden="true"></i></button> --}}
                                                            <button data-toggle="tooltip" title="Edit" class="pd-setting-ed"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></button>
                                                            <button data-toggle="tooltip" title="Trash" class="pd-setting-ed"><i class="fa fa-trash-o" aria-hidden="true"></i></button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>3</td>
                                                        <td><img src="{{ asset('assets/img/product/book-3.jpg') }}" alt="" /></td>
                                                        <td>Box of pendrive</td>
                                                        <td>Box</td>
                                                        <td>30</td>
                                                        <td>$1500</td>
                                                        <td>
                                                            {{-- <button data-toggle="tooltip" title="View" class="pd-setting-ed"><i class="fa fa-eye" aria-hidden="true"></i></button> --}}
                                                            <button data-toggle="tooltip" title="Edit" class="pd-setting-ed"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></button>
                                                            <button data-toggle="tooltip" title="Trash" class="pd-setting-ed"><i class="fa fa-trash-o" aria-hidden="true"></i></button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>4</td>
                                                        <td><img src="{{ asset('assets/img/product/book-4.jpg') }}" alt="" /></td>
                                                        <td>Quality Bol pen</td>
                                                        <td>QB</td>
                                                        <td>20</td>
                                                        <td><span>$</span>1200</td>
                                                        <td>
                                                            {{-- <button data-toggle="tooltip" title="View" class="pd-setting-ed"><i class="fa fa-eye" aria-hidden="true"></i></button> --}}
                                                            <button data-toggle="tooltip" title="Edit" class="pd-setting-ed"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></button>
                                                            <button data-toggle="tooltip" title="Trash" class="pd-setting-ed"><i class="fa fa-trash-o" aria-hidden="true"></i></button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>5</td>
                                                        <td><img src="{{ asset('assets/img/product/book-1.jpg') }}" alt="" /></td>
                                                        <td>Web Development Book</td>
                                                        <td>Book</td>
                                                        <td>10</td>
                                                        <td><span>$</span>1800</td>
                                                        <td>
                                                            {{-- <button data-toggle="tooltip" title="View" class="pd-setting-ed"><i class="fa fa-eye" aria-hidden="true"></i></button> --}}
                                                            <button data-toggle="tooltip" title="Edit" class="pd-setting-ed"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></button>
                                                            <button data-toggle="tooltip" title="Trash" class="pd-setting-ed"><i class="fa fa-trash-o" aria-hidden="true"></i></button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>6</td>
                                                        <td><img src="{{asset('assets/img/product/book-2.jpg')}}" alt="" /></td>
                                                        <td>Quality Bol pen</td>
                                                        <td>Book</td>
                                                        <td>29</td>
                                                        <td>$1000</td>
                                                        <td>
                                                            {{-- <button data-toggle="tooltip" title="View" class="pd-setting-ed"><i class="fa fa-eye" aria-hidden="true"></i></button> --}}
                                                            <button data-toggle="tooltip" title="Edit" class="pd-setting-ed"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></button>
                                                            <button data-toggle="tooltip" title="Trash" class="pd-setting-ed"><i class="fa fa-trash-o" aria-hidden="true"></i></button>
                                                        </td>
                                                    </tr>
                                                    
                                                </table>
                                            </div>
                                            <div class="custom-pagination">
                                                <ul class="pagination">
                                                    <li class="page-item"><a class="page-link" href="#">Previous</a></li>
                                                    <li class="page-item"><a class="page-link" href="#">1</a></li>
                                                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                                                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                                                    <li class="page-item"><a class="page-link" href="#">Next</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="product-tab-list tab-pane fade active in" id="stock-out">
                                <div class="row">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <div class="product-status-wrap">
                                            <h4>Products List</h4>
                                            {{-- <div class="add-product">
                                                <a href="{{ url('users/create') }}">Add User</a>
                                            </div> --}}
                                            <div class="asset-inner">
                                                <table>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Image</th>
                                                        <th>Name of Asset</th>
                                                        <th>Categories</th>
                                                        <th>Available</th>
                                                        <th>Total Price</th>
                                                        <th>Setting</th>
                                                    </tr>
                                                    <tr>
                                                        <td>1</td>
                                                        <td><img src="{{ asset('assets/img/product/book-1.jpg') }}" alt="" /></td>
                                                        <td>Web Development Book dgfd dfdh</td>
                                                        <td>Book</td>
                                                        <td>0</td>
                                                        <td><span>$</span>0</td>
                                                        <td>
                                                            {{-- <button data-toggle="tooltip" title="View" class="pd-setting-ed"><i class="fa fa-eye" aria-hidden="true"></i></button> --}}
                                                            <button data-toggle="tooltip" title="Edit" class="pd-setting-ed"><a href="{{ route('users.edit', 1) }}"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a></button>
                                                            <button data-toggle="tooltip" title="Trash" class="pd-setting-ed"><i class="fa fa-trash-o" aria-hidden="true"></i></button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>2</td>
                                                        <td><img src="{{ asset('assets/img/product/book-2.jpg') }}" alt="" /></td>
                                                        <td>Quality Bol pen</td>
                                                        <td>QB</td>
                                                        <td>0</td>
                                                        <td>$0</td>
                                                        <td>
                                                            {{-- <button data-toggle="tooltip" title="View" class="pd-setting-ed"><i class="fa fa-eye" aria-hidden="true"></i></button> --}}
                                                            <button data-toggle="tooltip" title="Edit" class="pd-setting-ed"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></button>
                                                            <button data-toggle="tooltip" title="Trash" class="pd-setting-ed"><i class="fa fa-trash-o" aria-hidden="true"></i></button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>3</td>
                                                        <td><img src="{{ asset('assets/img/product/book-3.jpg') }}" alt="" /></td>
                                                        <td>Box of pendrive</td>
                                                        <td>Box</td>
                                                        <td>0</td>
                                                        <td>$0</td>
                                                        <td>
                                                            {{-- <button data-toggle="tooltip" title="View" class="pd-setting-ed"><i class="fa fa-eye" aria-hidden="true"></i></button> --}}
                                                            <button data-toggle="tooltip" title="Edit" class="pd-setting-ed"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></button>
                                                            <button data-toggle="tooltip" title="Trash" class="pd-setting-ed"><i class="fa fa-trash-o" aria-hidden="true"></i></button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>4</td>
                                                        <td><img src="{{ asset('assets/img/product/book-4.jpg') }}" alt="" /></td>
                                                        <td>Quality Bol pen</td>
                                                        <td>QB</td>
                                                        <td>0</td>
                                                        <td><span>$</span>0</td>
                                                        <td>
                                                            {{-- <button data-toggle="tooltip" title="View" class="pd-setting-ed"><i class="fa fa-eye" aria-hidden="true"></i></button> --}}
                                                            <button data-toggle="tooltip" title="Edit" class="pd-setting-ed"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></button>
                                                            <button data-toggle="tooltip" title="Trash" class="pd-setting-ed"><i class="fa fa-trash-o" aria-hidden="true"></i></button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>5</td>
                                                        <td><img src="{{ asset('assets/img/product/book-1.jpg') }}" alt="" /></td>
                                                        <td>Web Development Book</td>
                                                        <td>Book</td>
                                                        <td>0</td>
                                                        <td><span>$</span>0</td>
                                                        <td>
                                                            {{-- <button data-toggle="tooltip" title="View" class="pd-setting-ed"><i class="fa fa-eye" aria-hidden="true"></i></button> --}}
                                                            <button data-toggle="tooltip" title="Edit" class="pd-setting-ed"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></button>
                                                            <button data-toggle="tooltip" title="Trash" class="pd-setting-ed"><i class="fa fa-trash-o" aria-hidden="true"></i></button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>6</td>
                                                        <td><img src="{{asset('assets/img/product/book-2.jpg')}}" alt="" /></td>
                                                        <td>Quality Bol pen</td>
                                                        <td>Book</td>
                                                        <td>0</td>
                                                        <td>$0</td>
                                                        <td>
                                                            {{-- <button data-toggle="tooltip" title="View" class="pd-setting-ed"><i class="fa fa-eye" aria-hidden="true"></i></button> --}}
                                                            <button data-toggle="tooltip" title="Edit" class="pd-setting-ed"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></button>
                                                            <button data-toggle="tooltip" title="Trash" class="pd-setting-ed"><i class="fa fa-trash-o" aria-hidden="true"></i></button>
                                                        </td>
                                                    </tr>
                                                    
                                                </table>
                                            </div>
                                            <div class="custom-pagination">
                                                <ul class="pagination">
                                                    <li class="page-item"><a class="page-link" href="#">Previous</a></li>
                                                    <li class="page-item"><a class="page-link" href="#">1</a></li>
                                                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                                                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                                                    <li class="page-item"><a class="page-link" href="#">Next</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="product-tab-list tab-pane fade active in" id="lost-damage">
                                <div class="row">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <div class="product-status-wrap">
                                            <h4>Products List</h4>
                                            {{-- <div class="add-product">
                                                <a href="{{ url('users/create') }}">Add User</a>
                                            </div> --}}
                                            <div class="asset-inner">
                                                <table>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Image</th>
                                                        <th>Name of Asset</th>
                                                        <th>Categories</th>
                                                        <th>Available</th>
                                                        <th>Total Price</th>
                                                        <th>Setting</th>
                                                    </tr>
                                                    <tr>
                                                        <td>1</td>
                                                        <td><img src="{{ asset('assets/img/product/book-1.jpg') }}" alt="" /></td>
                                                        <td>Web Development Book dgfd dfdh</td>
                                                        <td>Book</td>
                                                        <td>1</td>
                                                        <td><span>$</span>20</td>
                                                        <td>
                                                            {{-- <button data-toggle="tooltip" title="View" class="pd-setting-ed"><i class="fa fa-eye" aria-hidden="true"></i></button> --}}
                                                            <button data-toggle="tooltip" title="Edit" class="pd-setting-ed"><a href="{{ route('users.edit', 1) }}"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a></button>
                                                            <button data-toggle="tooltip" title="Trash" class="pd-setting-ed"><i class="fa fa-trash-o" aria-hidden="true"></i></button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>2</td>
                                                        <td><img src="{{ asset('assets/img/product/book-2.jpg') }}" alt="" /></td>
                                                        <td>Quality Bol pen</td>
                                                        <td>QB</td>
                                                        <td>2</td>
                                                        <td>$10</td>
                                                        <td>
                                                            {{-- <button data-toggle="tooltip" title="View" class="pd-setting-ed"><i class="fa fa-eye" aria-hidden="true"></i></button> --}}
                                                            <button data-toggle="tooltip" title="Edit" class="pd-setting-ed"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></button>
                                                            <button data-toggle="tooltip" title="Trash" class="pd-setting-ed"><i class="fa fa-trash-o" aria-hidden="true"></i></button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>3</td>
                                                        <td><img src="{{ asset('assets/img/product/book-3.jpg') }}" alt="" /></td>
                                                        <td>Box of pendrive</td>
                                                        <td>Box</td>
                                                        <td>2</td>
                                                        <td>$0.99</td>
                                                        <td>
                                                            {{-- <button data-toggle="tooltip" title="View" class="pd-setting-ed"><i class="fa fa-eye" aria-hidden="true"></i></button> --}}
                                                            <button data-toggle="tooltip" title="Edit" class="pd-setting-ed"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></button>
                                                            <button data-toggle="tooltip" title="Trash" class="pd-setting-ed"><i class="fa fa-trash-o" aria-hidden="true"></i></button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>4</td>
                                                        <td><img src="{{ asset('assets/img/product/book-4.jpg') }}" alt="" /></td>
                                                        <td>Quality Bol pen</td>
                                                        <td>QB</td>
                                                        <td>0</td>
                                                        <td><span>$</span>0</td>
                                                        <td>
                                                            {{-- <button data-toggle="tooltip" title="View" class="pd-setting-ed"><i class="fa fa-eye" aria-hidden="true"></i></button> --}}
                                                            <button data-toggle="tooltip" title="Edit" class="pd-setting-ed"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></button>
                                                            <button data-toggle="tooltip" title="Trash" class="pd-setting-ed"><i class="fa fa-trash-o" aria-hidden="true"></i></button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>5</td>
                                                        <td><img src="{{ asset('assets/img/product/book-1.jpg') }}" alt="" /></td>
                                                        <td>Web Development Book</td>
                                                        <td>Book</td>
                                                        <td>0</td>
                                                        <td><span>$</span>0</td>
                                                        <td>
                                                            {{-- <button data-toggle="tooltip" title="View" class="pd-setting-ed"><i class="fa fa-eye" aria-hidden="true"></i></button> --}}
                                                            <button data-toggle="tooltip" title="Edit" class="pd-setting-ed"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></button>
                                                            <button data-toggle="tooltip" title="Trash" class="pd-setting-ed"><i class="fa fa-trash-o" aria-hidden="true"></i></button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>6</td>
                                                        <td><img src="{{asset('assets/img/product/book-2.jpg')}}" alt="" /></td>
                                                        <td>Quality Bol pen</td>
                                                        <td>Book</td>
                                                        <td>0</td>
                                                        <td>$0</td>
                                                        <td>
                                                            {{-- <button data-toggle="tooltip" title="View" class="pd-setting-ed"><i class="fa fa-eye" aria-hidden="true"></i></button> --}}
                                                            <button data-toggle="tooltip" title="Edit" class="pd-setting-ed"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></button>
                                                            <button data-toggle="tooltip" title="Trash" class="pd-setting-ed"><i class="fa fa-trash-o" aria-hidden="true"></i></button>
                                                        </td>
                                                    </tr>
                                                    
                                                </table>
                                            </div>
                                            <div class="custom-pagination">
                                                <ul class="pagination">
                                                    <li class="page-item"><a class="page-link" href="#">Previous</a></li>
                                                    <li class="page-item"><a class="page-link" href="#">1</a></li>
                                                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                                                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                                                    <li class="page-item"><a class="page-link" href="#">Next</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="product-tab-list tab-pane fade" id="INFORMATION">
                                <div class="row">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <div class="review-content-section">
                                            <form action="#">
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <input type="text" name="item_name" class="form-control" placeholder="Item name">
                                                        </div>
                                                        <div class="form-group">
                                                            <select class="form-control">
                                                                <option>Select Category</option>
                                                                <option>Book</option>
                                                                <option>Food</option>
                                                                <option>Electronic</option>
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <input type="number" name="price" class="form-control" placeholder="Price" disabled>
                                                        </div>
                                                        <div class="form-group">
                                                            <input type="number" name="stock_in" class="form-control" placeholder="Stock-In" disabled>
                                                        </div>
                                                        <div class="form-group">
                                                            <input type="text" class="form-control" placeholder="Status" disabled>
                                                        </div>
                                                        <div class="form-group">
                                                            <input type="text" name="item_code" class="form-control" placeholder="Item Code" disabled>
                                                        </div>
                                                        {{--  --}}
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group sm-res-mg-15 tbpf-res-mg-15">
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
                                                        <div class="form-group res-mg-t-15">
                                                            <textarea class="form-control" name="description" placeholder="Description"></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-lg-12">
                                                        <div class="courses-title mg-t-15">
                                                            <button type="submit" class="btn btn-primary waves-effect waves-light mg-b-15">Submit</button> &nbsp;
                                                            <button type="submit" class="btn btn-default mg-b-15">Cancel</button>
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