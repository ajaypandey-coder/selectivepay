@extends('layouts.app')
@section('page_title', __('Dashboard'))

@section('breadcrumb')

       <!-- Page-header start -->
       <div class="page-header">
         <div class="page-block">
             <div class="row align-items-center">
                 <div class="col-md-8">
                     <div class="page-header-title">
                        <h5 class="m-b-10">Dashboard</h5>
                         <p class="m-b-0">&nbsp;</p>
                     </div>
                 </div>
                 <div class="col-md-4">
                     <ul class="breadcrumb-title">
                         <li class="breadcrumb-item">
                             <a href="{{ route('dashboard') }}"> <i class="fa fa-home"></i> </a>
                         </li>
                         <li class="breadcrumb-item"><a href="#!">Dashboard</a>
                         </li>
                     </ul>
                 </div>
             </div>
         </div>
     </div>
     <!-- Page-header end -->
@endsection
@section('content')
<div class="col-xl-4 col-md-6 mb-4">
        <div class="abn-custom-card">
            <div class="abn-card-header">
                <div class="title">Paid Invoices</div>
                <div class="badge">
                    <a href="">View List</a>
                </div>
            </div>
            <div class="stats-wrapper">
                <div class="stat-card today-card">
                    <div class="label">Today</div>
                    <div class="value">00</div>
                </div>
                <div class="stat-card week-card">
                    <div class="label">This Week</div>
                    <div class="value">00</div>
                </div>
                <div class="stat-card total-card">
                    <div class="label">Total</div>
                    <div class="value">00</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6 mb-4">
        <div class="abn-custom-card">
            <div class="abn-card-header">
                <div class="title">Pending Invoices</div>
                <div class="badge">
                    <a href="">View List</a>
                </div>
            </div>
            <div class="stats-wrapper">
                <div class="stat-card today-card">
                    <div class="label">Today</div>
                    <div class="value">00</div>
                </div>
                <div class="stat-card week-card">
                    <div class="label">This Week</div>
                    <div class="value">00</div>
                </div>
                <div class="stat-card total-card">
                    <div class="label">Total</div>
                    <div class="value">01</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6 mb-4">
        <div class="abn-custom-card">
            <div class="abn-card-header">
                <div class="title">Overdue Invoices</div>
                <div class="badge">
                    <a href="">View List</a>
                </div>
            </div>
            <div class="stats-wrapper">
                <div class="stat-card today-card">
                    <div class="label">Today</div>
                    <div class="value">00</div>
                </div>
                <div class="stat-card week-card">
                    <div class="label">This Week</div>
                    <div class="value">00</div>
                </div>
                <div class="stat-card total-card">
                    <div class="label">Total</div>
                    <div class="value">000</div>
                </div>
            </div>
        </div>
    </div>
@endsection
