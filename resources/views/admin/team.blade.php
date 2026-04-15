@extends('layouts.app')

@section('title', 'إدارة فريق التمريض')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="text-success">👩‍⚕️ إدارة فريق التمريض المساعد</h2>
    <a href="{{ route('admin.index') }}" class="btn btn-secondary">🏠 الرئيسية</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow mb-5">
    <div class="card-header bg-success text-white">
        <h4 class="mb-0">➕ إضافة عضو جديد</h4>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.team.store') }}">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>المستخدم (اختياري)</label>
                    <select name="user_id" class="form-control">
                        <option value="">بدون حساب مستخدم</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>المسمى الوظيفي</label>
                    <input type="text" name="job_title" class="form-control" required placeholder="مثال: مساعد تمريض أول">
                </div>
                <div class="col-md-6 mb-3">
                    <label>تاريخ التعيين</label>
                    <input type="date" name="hire_date" class="form-control">
                </div>
                <div class="col-md-12 mb-3">
                    <label>نبذة عن العضو</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="الخبرات، المؤهلات..."></textarea>
                </div>
                <div class="col-md-12">
                    <button type="submit" name="add_team" class="btn btn-success">💾 حفظ</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card shadow">
    <div class="card-header bg-info text-white">
        <h4 class="mb-0">📋 أعضاء الفريق</h4>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>الاسم</th>
                    <th>المسمى</th>
                    <th>البريد</th>
                    <th>تاريخ التعيين</th>
                    <th>الوصف</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($team as $member)
                <tr>
                    <td>{{ $member->user->name ?? 'بدون حساب' }}</td>
                    <td>{{ $member->job_title }}</td>
                    <td>{{ $member->user->email ?? '—' }}</td>
                    <td>{{ $member->hire_date ?? '—' }}</td>
                    <td>{{ Str::limit($member->description, 50) }}</td>
                    <td>
                        <a href="{{ route('admin.team.delete', $member->id) }}" class="btn btn-danger btn-sm" onclick="return confirm('حذف العضو؟')">🗑️ حذف</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
