@extends('layouts.app')
@section('title', ' Inventory')
@section('css')
<style>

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
        margin: 15px 0;
    }

    .courses-inner:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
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

    /* Optional: Add a "Read More" button style if uncommented later */
    .product-buttons {
        padding: 0 15px 15px;
        text-align: center;
    }

    .button-default.cart-btn {
        background-color: #4361ee;
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 6px;
        font-size: 0.9rem;
        cursor: pointer;
        transition: background 0.2s;
    }

    .button-default.cart-btn:hover {
        background-color: #3a56d4;
    }
</style>
@endsection

@section('content')
    <div class="courses-area">
        <div class="container-fluid">
            <div class="row mg-t-0">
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
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <div class="courses-inner res-mg-b-30">
                        <div class="courses-title">
                            <a href="#"><img src="{{ asset('assets/icon/stock3.png') }}" alt=""></a>
                            <h2>STORAGE-1</h2>
                        </div>
                        <div class="courses-alaltic">
                            <span class="cr-ic-r"><span class="course-icon"><i class="fa fa-dollar"></i></span> 50000</span>
                            <span class="cr-ic-r"><span class="course-icon"><i class="fa fa-hearts"></i></span>S-In 5000</span>
                            <span class="cr-ic-r"><span class="course-icon"><i class="fa fa-dollars"></i></span>S-Out 5</span>
                        </div>
                        <div class="course-des">
                            <p><span><i class="fa fa-clock"></i></span> <b>Categories:</b> 6 Months</p>
                            <p><span><i class="fa fa-clock"></i></span> <b>Space:</b> Full</p>
                            <p><span><i class="fa fa-clock"></i></span> <b>Status:</b> Active</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <div class="courses-inner res-mg-b-30">
                        <div class="courses-title">
                            <a href="#"><img src="{{ asset('assets/icon/stock3.png') }}" alt=""></a>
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
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <div class="courses-inner res-mg-b-30">
                        <div class="courses-title">
                            <a href="#"><img src="{{ asset('assets/icon/stock3.png') }}" alt=""></a>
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
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <div class="courses-inner res-mg-b-30">
                        <div class="courses-title">
                            <a href="#"><img src="{{ asset('assets/icon/stock3.png') }}" alt=""></a>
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
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <div class="courses-inner res-mg-b-30">
                        <div class="courses-title">
                            <a href="#"><img src="{{ asset('assets/icon/stock3.png') }}" alt=""></a>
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
                            <p><span><i class="fa fa-clock"></i></span> <b>Status:</b> Inactive</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <div class="courses-inner res-mg-b-30">
                        <div class="courses-title">
                            <a href="#"><img src="{{ asset('assets/icon/stock3.png') }}" alt=""></a>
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
                            <p><span><i class="fa fa-clock"></i></span> <b>Status:</b> Inactive</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                    <div class="courses-inner res-mg-b-30">
                        <div class="courses-title">
                            <a href="#"><img src="{{ asset('assets/icon/stock3.png') }}" alt=""></a>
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
                        {{-- <div class="product-buttons">
                            <button type="button" class="button-default cart-btn">Read More</button>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
