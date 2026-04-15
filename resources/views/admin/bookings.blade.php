@extends('layouts.app')

@section('title', 'إدارة الحجوزات')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="text-primary">📅 إدارة الحجوزات</h2>
    <a href="{{ route('admin.index') }}" class="btn btn-secondary">🏠 الرئيسية</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<!-- نموذج إضافة حجز جديد -->
<div class="card shadow mb-5">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">➕ حجز جديد</h4>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.bookings.store') }}">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>المريض</label>
                    <select name="user_id" class="form-control" required>
                        <option value="">اختر المريض</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>الطبيب</label>
                    <select name="doctor_id" class="form-control" required>
                        <option value="">اختر الطبيب</option>
                        @foreach($doctors as $doctor)
                            <option value="{{ $doctor->id }}">{{ $doctor->full_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>الخدمة</label>
                    <select name="service_id" id="service_id" class="form-control" required>
                        <option value="">اختر الخدمة</option>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}" data-price="{{ $service->price }}" data-duration="{{ $service->duration }}">
                                {{ $service->service_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>تاريخ ووقت الموعد</label>
                    <input type="datetime-local" name="booking_date" id="booking_date" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>الحالة</label>
                    <select name="status" class="form-control">
                        <option value="pending">قيد الانتظار</option>
                        <option value="confirmed">مؤكد</option>
                        <option value="cancelled">ملغي</option>
                        <option value="completed">مكتمل</option>
                    </select>
                </div>
                <div class="col-md-12">
                    <button type="submit" name="add_booking" class="btn btn-primary">💾 حفظ الحجز</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- جدول عرض الحجوزات -->
<div class="card shadow">
    <div class="card-header bg-success text-white">
        <h4 class="mb-0">📋 قائمة الحجوزات</h4>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>المريض</th>
                    <th>الطبيب</th>
                    <th>الخدمة</th>
                    <th>تاريخ الموعد</th>
                    <th>وقت الانتهاء</th>
                    <th>السعر</th>
                    <th>الحالة</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $booking)
                <tr>
                    <td>{{ $booking->user->name }}</td>
                    <td>{{ $booking->doctor->full_name }}</td>
                    <td>{{ $booking->service->service_name }}</td>
                    <td>{{ $booking->booking_date }}</td>
                    <td>{{ $booking->end_time }}</td>
                    <td>{{ $booking->final_price }} د.ل</td>
                    <td>
                        <span class="badge bg-{{ $booking->status == 'confirmed' ? 'success' : ($booking->status == 'cancelled' ? 'danger' : 'warning') }}">
                            {{ $booking->status }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.bookings.delete', $booking->id) }}" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكدة من الحذف؟')">🗑️ حذف</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // AJAX لجلب سعر ومدة الخدمة (اختياري)
    $(document).ready(function() {
        // يمكنك إضافة AJAX هنا إذا أردت
    });
</script>
@endpush
