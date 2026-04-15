@extends('layouts.app')

@section('title', 'آراء العملاء')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="text-warning">💬 آراء العملاء</h2>
    <a href="{{ route('admin.index') }}" class="btn btn-secondary">🏠 الرئيسية</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow mb-5">
    <div class="card-header bg-warning text-white">
        <h4 class="mb-0">➕ إضافة رأي جديد</h4>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.testimonials.store') }}">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>المستخدم (اختياري)</label>
                    <select name="user_id" class="form-control">
                        <option value="">بدون مستخدم</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>المهنة</label>
                    <input type="text" name="profession" class="form-control" placeholder="مثال: مهندس، طبيب، ربة منزل" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>التقييم (1-5)</label>
                    <select name="rating" class="form-control" required>
                        <option value="5">⭐⭐⭐⭐⭐ ممتاز</option>
                        <option value="4">⭐⭐⭐⭐ جيد جداً</option>
                        <option value="3">⭐⭐⭐ جيد</option>
                        <option value="2">⭐⭐ مقبول</option>
                        <option value="1">⭐ ضعيف</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="d-block">موافقة على النشر</label>
                    <input type="checkbox" name="is_approved" value="1"> نعم، وافق على النشر
                </div>
                <div class="col-md-12 mb-3">
                    <label>التعليق</label>
                    <textarea name="comment" class="form-control" rows="3" placeholder="اكتب رأيك في الخدمات..." required></textarea>
                </div>
                <div class="col-md-12">
                    <button type="submit" name="add_testimonial" class="btn btn-warning">💾 حفظ الرأي</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card shadow">
    <div class="card-header bg-dark text-white">
        <h4 class="mb-0">📋 قائمة الآراء</h4>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>الاسم</th>
                    <th>المهنة</th>
                    <th>التعليق</th>
                    <th>التقييم</th>
                    <th>الحالة</th>
                    <th>التاريخ</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($testimonials as $testimonial)
                <tr>
                    <td>{{ $testimonial->user->name ?? 'زائر' }}</td>
                    <td>{{ $testimonial->profession }}</td>
                    <td>{{ Str::limit($testimonial->comment, 60) }}</td>
                    <td>{{ str_repeat('⭐', $testimonial->rating) }}</td>
                    <td>{{ $testimonial->is_approved ? '✅ منشور' : '⏳ قيد المراجعة' }}</td>
                    <td>{{ $testimonial->created_at }}</td>
                    <td>
                        <a href="{{ route('admin.testimonials.toggle', $testimonial->id) }}" class="btn btn-sm btn-info">🔄 تغيير الحالة</a>
                        <a href="{{ route('admin.testimonials.delete', $testimonial->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('حذف؟')">🗑️</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
