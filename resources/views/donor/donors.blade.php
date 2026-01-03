@extends('layouts.app') {{-- غيّرها حسب اللّياوت المستخدم داخل مجلد donor --}}

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/pages/donor-dashboard.css') }}">
@endpush

@section('title', 'قائمة المتبرعين')

@section('content')

<div class="container py-4">

    <h2 class="mb-4">قائمة المتبرعين</h2>

    @if ($donations->count() == 0)
        <div class="alert alert-info text-center">
            لا يوجد متبرعين حتى الآن.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>اسم المتبرع</th>
                        <th>المشروع</th>
                        <th>المبلغ</th>
                        <th>الحالة</th>
                        <th>التاريخ</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($donations as $index => $donation)
                        <tr>
                            <td>{{ $donations->firstItem() + $index }}</td>

                            <td>
                                {{ $donation->donor_name 
                                    ?? optional($donation->user)->name 
                                    ?? 'متبرع مجهول' }}
                            </td>

                            <td>{{ optional($donation->project)->name ?? '-' }}</td>

                            <td>
                                {{ number_format($donation->amount, 2) }}
                                {{ $donation->currency ?? '' }}
                            </td>

                            <td>
                                @switch($donation->status)
                                    @case('paid')
                                        <span class="badge bg-success">مدفوع</span>
                                        @break

                                    @case('pending')
                                        <span class="badge bg-warning text-dark">قيد التنفيذ</span>
                                        @break

                                    @case('failed')
                                        <span class="badge bg-danger">فشل</span>
                                        @break

                                    @default
                                        <span class="badge bg-secondary">{{ $donation->status }}</span>
                                @endswitch
                            </td>

                            <td>{{ $donation->created_at->format('Y-m-d H:i') }}</td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-3">
            {{ $donations->links() }}
        </div>
    @endif

</div>

@endsection