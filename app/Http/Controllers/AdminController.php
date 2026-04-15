<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Team;
use App\Models\Testimonial;
use App\Models\Doctor;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminController extends Controller
{
    // الصفحة الرئيسية
    public function index()
    {
        return view('admin.index');
    }

    // ==================== الحجوزات ====================
    public function bookings()
    {
        $bookings = Booking::with(['user', 'doctor', 'service'])->orderBy('booking_date', 'desc')->get();
        $users = User::all();
        $doctors = Doctor::all();
        $services = Service::all();

        return view('admin.bookings', compact('bookings', 'users', 'doctors', 'services'));
    }

    public function storeBooking(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'doctor_id' => 'required',
            'service_id' => 'required',
            'booking_date' => 'required',
            'status' => 'required'
        ]);

        $service = Service::find($request->service_id);
        $final_price = $service->price;
        $duration = $service->duration;

        // حساب end_time
       $end_time = Carbon::parse($request->booking_date)
    ->addMinutes($duration)
    ->format('Y-m-d H:i:s');

        // التحقق من عدم تضارب المواعيد
      $start_time = Carbon::parse($request->booking_date);
$end_time = Carbon::parse($request->booking_date)->addMinutes($duration);

$exists = Booking::where('doctor_id', $request->doctor_id)
    ->where(function ($q) use ($start_time, $end_time) {
        $q->whereBetween('booking_date', [$start_time, $end_time])
          ->orWhereBetween('end_time', [$start_time, $end_time])
          ->orWhere(function ($q2) use ($start_time, $end_time) {
              $q2->where('booking_date', '<=', $start_time)
                 ->where('end_time', '>=', $end_time);
          });
    })
    ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'هذا الوقت محجوز بالفعل لهذا الدكتور!');
        }

        Booking::create([
            'user_id' => $request->user_id,
            'doctor_id' => $request->doctor_id,
            'service_id' => $request->service_id,
            'booking_date' => $request->booking_date,
            'end_time' => $end_time,
            'final_price' => $final_price,
            'status' => $request->status
        ]);

        return redirect()->route('admin.bookings')->with('success', 'تم إضافة الحجز بنجاح');
    }

    public function deleteBooking($id)
    {
        Booking::findOrFail($id)->delete();
        return redirect()->route('admin.bookings')->with('success', 'تم حذف الحجز بنجاح');
    }

    // ==================== فريق التمريض ====================
    public function team()
    {
        $team = Team::with('user')->get();
        $users = User::all();
        return view('admin.team', compact('team', 'users'));
    }

    public function storeTeam(Request $request)
    {
        $request->validate([
            'job_title' => 'required'
        ]);

        Team::create([
            'user_id' => $request->user_id ?: null,
            'job_title' => $request->job_title,
            'description' => $request->description,
            'hire_date' => $request->hire_date
        ]);

        return redirect()->route('admin.team')->with('success', 'تم إضافة العضو بنجاح');
    }

    public function deleteTeam($id)
    {
        Team::findOrFail($id)->delete();
        return redirect()->route('admin.team')->with('success', 'تم حذف العضو بنجاح');
    }

    // ==================== آراء العملاء ====================
    public function testimonials()
    {
        $testimonials = Testimonial::with('user')->orderBy('created_at', 'desc')->get();
        $users = User::all();
        return view('admin.testimonials', compact('testimonials', 'users'));
    }

    public function storeTestimonial(Request $request)
    {
        $request->validate([
            'profession' => 'required',
            'comment' => 'required',
            'rating' => 'required'
        ]);

        Testimonial::create([
            'user_id' => $request->user_id ?: null,
            'profession' => $request->profession,
            'comment' => $request->comment,
            'rating' => $request->rating,
            'is_approved' => $request->has('is_approved')
        ]);

        return redirect()->route('admin.testimonials')->with('success', 'تم إضافة الرأي بنجاح');
    }

    public function toggleTestimonial($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        $testimonial->is_approved = !$testimonial->is_approved;
        $testimonial->save();

        return redirect()->route('admin.testimonials')->with('success', 'تم تغيير حالة الرأي');
    }

    public function deleteTestimonial($id)
    {
        Testimonial::findOrFail($id)->delete();
        return redirect()->route('admin.testimonials')->with('success', 'تم حذف الرأي بنجاح');
    }
}
