@extends('layouts.app')

@section('title', 'الرئيسية - نظام الحجوزات الطبية')

@section('content')
<div class="text-center mb-5">
    <h1 class="display-4 fw-bold text-primary">🏥 نظام إدارة الحجوزات الطبية</h1>
    <p class="lead">إدارة الحجوزات، فريق التمريض، وآراء العملاء</p>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card dashboard-card h-100 shadow-sm">
            <div class="card-body text-center">
                <i class="fas fa-calendar-check fa-3x text-primary mb-3"></i>
                <h3>الحجوزات</h3>
                <p>إدارة مواعيد المرضى، منع التعارض، وحساب الوقت تلقائياً</p>
                <a href="{{ route('admin.bookings') }}" class="btn btn-primary">إدارة الحجوزات <i class="fas fa-arrow-left"></i></a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card dashboard-card h-100 shadow-sm">
            <div class="card-body text-center">
                <i class="fas fa-user-nurse fa-3x text-success mb-3"></i>
                <h3>فريق التمريض</h3>
                <p>إضافة وتعديل وحذف أعضاء فريق التمريض المساعد</p>
                <a href="{{ route('admin.team') }}" class="btn btn-success">إدارة الفريق <i class="fas fa-arrow-left"></i></a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card dashboard-card h-100 shadow-sm">
            <div class="card-body text-center">
                <i class="fas fa-comment-dots fa-3x text-warning mb-3"></i>
                <h3>آراء العملاء</h3>
                <p>عرض وإدارة تعليقات المرضى عن الخدمات</p>
                <a href="{{ route('admin.testimonials') }}" class="btn btn-warning">إدارة الآراء <i class="fas fa-arrow-left"></i></a>
            </div>
        </div>
    </div>
</div>
@endsection
